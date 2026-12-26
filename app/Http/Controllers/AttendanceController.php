<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isStudent()) {
            $student = $user->student()->with('schoolClass')->first();
            $attendances = $student
                ? $student->attendances()->with('marker')->latest('attendance_date')->paginate(20)
                : collect();

            $summary = $student
                ? $student->attendances()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status')
                : collect();

            return view('attendance.student', compact('student', 'attendances', 'summary'));
        }

        $classes = $user->isAdmin()
            ? SchoolClass::orderBy('name')->orderBy('section')->get()
            : SchoolClass::where('teacher_id', $user->id)
                ->orWhereHas('subjects', fn ($q) => $q->where('teacher_id', $user->id))
                ->orderBy('name')->orderBy('section')->get();

        $selectedClassId = $request->input('school_class_id', $classes->first()?->id);
        $selectedDate = $request->input('date', Carbon::today()->toDateString());

        $students = collect();
        $existing = collect();
        $selectedClass = null;

        if ($selectedClassId) {
            $selectedClass = SchoolClass::find($selectedClassId);
            if ($selectedClass) {
                $students = Student::with('user')
                    ->where('school_class_id', $selectedClass->id)
                    ->where('status', 'active')
                    ->orderBy('roll_number')
                    ->get();

                $existing = Attendance::where('school_class_id', $selectedClass->id)
                    ->whereDate('attendance_date', $selectedDate)
                    ->get()
                    ->keyBy('student_id');
            }
        }

        return view('attendance.index', compact(
            'classes',
            'selectedClass',
            'selectedClassId',
            'selectedDate',
            'students',
            'existing'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'attendance_date' => ['required', 'date'],
            'attendance' => ['required', 'array'],
            'attendance.*.status' => ['required', 'in:present,absent,late,excused'],
            'attendance.*.remarks' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated['attendance'] as $studentId => $entry) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'school_class_id' => $validated['school_class_id'],
                    'attendance_date' => $validated['attendance_date'],
                ],
                [
                    'status' => $entry['status'],
                    'remarks' => $entry['remarks'] ?? null,
                    'marked_by' => $request->user()->id,
                ]
            );
        }

        return redirect()
            ->route('attendance.index', ['school_class_id' => $validated['school_class_id'], 'date' => $validated['attendance_date']])
            ->with('success', 'Attendance saved for ' . Carbon::parse($validated['attendance_date'])->format('M d, Y') . '.');
    }

    public function report(Request $request)
    {
        $user = $request->user();
        $classes = $user->isAdmin()
            ? SchoolClass::orderBy('name')->orderBy('section')->get()
            : SchoolClass::where('teacher_id', $user->id)
                ->orWhereHas('subjects', fn ($q) => $q->where('teacher_id', $user->id))
                ->orderBy('name')->orderBy('section')->get();

        $selectedClassId = $request->input('school_class_id', $classes->first()?->id);
        $selectedMonth = $request->input('month', Carbon::today()->format('Y-m'));

        $start = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $students = collect();
        $matrix = [];
        $dates = [];

        if ($selectedClassId) {
            $students = Student::with('user')
                ->where('school_class_id', $selectedClassId)
                ->orderBy('roll_number')
                ->get();

            $records = Attendance::where('school_class_id', $selectedClassId)
                ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
                ->orderBy('attendance_date')
                ->get();

            $dates = $records->pluck('attendance_date')
                ->map(fn ($d) => $d->toDateString())
                ->unique()
                ->sort()
                ->values();

            foreach ($records as $record) {
                $matrix[$record->student_id][$record->attendance_date->toDateString()] = $record->status;
            }
        }

        return view('attendance.report', compact(
            'classes',
            'selectedClassId',
            'selectedMonth',
            'students',
            'dates',
            'matrix'
        ));
    }

    public function export(Request $request)
    {
        $selectedClassId = $request->input('school_class_id');
        $selectedMonth = $request->input('month', Carbon::today()->format('Y-m'));
        $start = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $query = Attendance::with(['student.user', 'schoolClass'])
            ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('attendance_date');

        if ($selectedClassId) {
            $query->where('school_class_id', $selectedClassId);
        }

        $records = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="attendance_' . $selectedMonth . '.csv"',
        ];

        return response()->stream(function () use ($records) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Class', 'Roll No', 'Student', 'Status', 'Remarks']);
            foreach ($records as $r) {
                fputcsv($out, [
                    $r->attendance_date->toDateString(),
                    $r->schoolClass?->full_name,
                    $r->student?->roll_number,
                    $r->student?->user?->name,
                    ucfirst($r->status),
                    $r->remarks,
                ]);
            }
            fclose($out);
        }, 200, $headers);
    }
}
