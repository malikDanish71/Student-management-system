<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class MarkController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isStudent()) {
            $student = $user->student()->with('schoolClass')->first();
            $exams = Exam::where('status', 'published')->latest('start_date')->get();
            $selectedExamId = $request->input('exam_id', $exams->first()?->id);

            $marks = $student && $selectedExamId
                ? $student->marks()->with(['subject', 'exam'])->where('exam_id', $selectedExamId)->get()
                : collect();

            return view('marks.student', compact('student', 'exams', 'selectedExamId', 'marks'));
        }

        $exams = Exam::latest('start_date')->get();
        $classes = $user->isAdmin()
            ? SchoolClass::orderBy('name')->orderBy('section')->get()
            : SchoolClass::where('teacher_id', $user->id)
                ->orWhereHas('subjects', fn ($q) => $q->where('teacher_id', $user->id))
                ->orderBy('name')->orderBy('section')->get();

        $selectedExamId = $request->input('exam_id', $exams->first()?->id);
        $selectedClassId = $request->input('school_class_id', $classes->first()?->id);

        $subjects = $selectedClassId
            ? Subject::where('school_class_id', $selectedClassId)
                ->when($user->isTeacher(), fn ($q) => $q->where('teacher_id', $user->id))
                ->orderBy('name')->get()
            : collect();

        if ($subjects->isEmpty() && $selectedClassId) {
            $subjects = Subject::where('school_class_id', $selectedClassId)->orderBy('name')->get();
        }

        $selectedSubjectId = $request->input('subject_id', $subjects->first()?->id);

        $students = collect();
        $existingMarks = collect();
        $selectedSubject = null;

        if ($selectedClassId && $selectedSubjectId && $selectedExamId) {
            $selectedSubject = Subject::find($selectedSubjectId);
            $students = Student::with('user')
                ->where('school_class_id', $selectedClassId)
                ->where('status', 'active')
                ->orderBy('roll_number')
                ->get();

            $existingMarks = Mark::where('exam_id', $selectedExamId)
                ->where('school_class_id', $selectedClassId)
                ->where('subject_id', $selectedSubjectId)
                ->get()
                ->keyBy('student_id');
        }

        return view('marks.index', compact(
            'exams',
            'classes',
            'subjects',
            'selectedExamId',
            'selectedClassId',
            'selectedSubjectId',
            'selectedSubject',
            'students',
            'existingMarks'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_id' => ['required', 'exists:exams,id'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'marks' => ['required', 'array'],
            'marks.*.marks_obtained' => ['nullable', 'numeric', 'min:0'],
            'marks.*.remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $subject = Subject::findOrFail($validated['subject_id']);
        $maxMarks = (float) $subject->max_marks;

        $savedCount = 0;
        foreach ($validated['marks'] as $studentId => $entry) {
            if (! isset($entry['marks_obtained']) || $entry['marks_obtained'] === '' || $entry['marks_obtained'] === null) {
                continue;
            }
            $obtained = min($maxMarks, max(0, (float) $entry['marks_obtained']));
            Mark::updateOrCreate(
                [
                    'exam_id' => $validated['exam_id'],
                    'student_id' => $studentId,
                    'subject_id' => $validated['subject_id'],
                ],
                [
                    'school_class_id' => $validated['school_class_id'],
                    'marks_obtained' => $obtained,
                    'max_marks' => $maxMarks,
                    'grade' => Mark::calculateGrade($obtained, $maxMarks),
                    'remarks' => $entry['remarks'] ?? null,
                    'entered_by' => $request->user()->id,
                ]
            );
            $savedCount++;
        }

        return redirect()
            ->route('marks.index', [
                'exam_id' => $validated['exam_id'],
                'school_class_id' => $validated['school_class_id'],
                'subject_id' => $validated['subject_id'],
            ])
            ->with('success', "Saved marks for {$savedCount} student(s).");
    }

    public function results(Request $request)
    {
        $exams = Exam::latest('start_date')->get();
        $classes = SchoolClass::orderBy('name')->orderBy('section')->get();

        $selectedExamId = $request->input('exam_id', $exams->first()?->id);
        $selectedClassId = $request->input('school_class_id', $classes->first()?->id);

        $rows = collect();
        $subjects = collect();
        $selectedExam = null;
        $selectedClass = null;

        if ($selectedExamId && $selectedClassId) {
            $selectedExam = Exam::find($selectedExamId);
            $selectedClass = SchoolClass::find($selectedClassId);
            $subjects = Subject::where('school_class_id', $selectedClassId)->orderBy('name')->get();
            $students = Student::with('user')
                ->where('school_class_id', $selectedClassId)
                ->orderBy('roll_number')
                ->get();

            $allMarks = Mark::where('exam_id', $selectedExamId)
                ->where('school_class_id', $selectedClassId)
                ->get()
                ->groupBy('student_id');

            $rows = $students->map(function (Student $student) use ($allMarks, $subjects) {
                $studentMarks = ($allMarks->get($student->id) ?? collect())->keyBy('subject_id');
                $obtained = (float) $studentMarks->sum('marks_obtained');
                $max = (float) $studentMarks->sum('max_marks');
                $percentage = $max > 0 ? round(($obtained / $max) * 100, 1) : 0;
                $grade = $max > 0 ? Mark::calculateGrade($obtained, $max) : 'N/A';
                $gpa = $studentMarks->count() > 0
                    ? round($studentMarks->avg(fn (Mark $m) => Mark::gradePoint($m->grade ?? 'F')), 2)
                    : 0;
                $passed = $studentMarks->count() > 0 && $studentMarks->every(fn (Mark $m) => $m->grade !== 'F');

                return (object) [
                    'student' => $student,
                    'marks' => $studentMarks,
                    'obtained' => $obtained,
                    'max' => $max,
                    'percentage' => $percentage,
                    'grade' => $grade,
                    'gpa' => $gpa,
                    'passed' => $passed,
                ];
            })->sortByDesc('percentage')->values();
        }

        return view('marks.results', compact(
            'exams',
            'classes',
            'selectedExamId',
            'selectedClassId',
            'selectedExam',
            'selectedClass',
            'subjects',
            'rows'
        ));
    }

    public function reportCard(Request $request, Student $student, Exam $exam)
    {
        $user = $request->user();
        if ($user->isStudent() && $user->student?->id !== $student->id) {
            abort(403, 'You can only view your own report card.');
        }

        $student->load(['user', 'schoolClass.teacher']);
        $marks = Mark::with('subject')
            ->where('student_id', $student->id)
            ->where('exam_id', $exam->id)
            ->get();

        $totalObtained = (float) $marks->sum('marks_obtained');
        $totalMax = (float) $marks->sum('max_marks');
        $percentage = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 1) : 0;
        $overallGrade = $totalMax > 0 ? Mark::calculateGrade($totalObtained, $totalMax) : 'N/A';
        $gpa = $marks->count() > 0
            ? round($marks->avg(fn (Mark $m) => Mark::gradePoint($m->grade ?? 'F')), 2)
            : 0;
        $passed = $marks->count() > 0 && $marks->every(fn (Mark $m) => $m->grade !== 'F');
        $attendancePct = $student->attendancePercentage();

        return view('marks.report-card', compact(
            'student',
            'exam',
            'marks',
            'totalObtained',
            'totalMax',
            'percentage',
            'overallGrade',
            'gpa',
            'passed',
            'attendancePct'
        ));
    }

    public function export(Request $request)
    {
        $examId = $request->input('exam_id');
        $classId = $request->input('school_class_id');

        $query = Mark::with(['student.user', 'exam', 'subject', 'schoolClass'])->orderBy('student_id');
        if ($examId) {
            $query->where('exam_id', $examId);
        }
        if ($classId) {
            $query->where('school_class_id', $classId);
        }

        $marks = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="marks_' . date('Y-m-d') . '.csv"',
        ];

        return response()->stream(function () use ($marks) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Exam', 'Class', 'Roll No', 'Student', 'Subject', 'Obtained', 'Max', 'Grade', 'Remarks']);
            foreach ($marks as $m) {
                fputcsv($out, [
                    $m->exam?->name,
                    $m->schoolClass?->full_name,
                    $m->student?->roll_number,
                    $m->student?->user?->name,
                    $m->subject?->name,
                    $m->marks_obtained,
                    $m->max_marks,
                    $m->grade,
                    $m->remarks,
                ]);
            }
            fclose($out);
        }, 200, $headers);
    }
}
