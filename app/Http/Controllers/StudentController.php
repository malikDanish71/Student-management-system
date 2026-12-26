<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Student::with(['user', 'schoolClass']);

        if ($user->isTeacher()) {
            $classIds = SchoolClass::where('teacher_id', $user->id)
                ->orWhereHas('subjects', fn ($q) => $q->where('teacher_id', $user->id))
                ->pluck('id');
            $query->whereIn('school_class_id', $classIds);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('roll_number', 'like', "%{$search}%")
                    ->orWhere('admission_number', 'like', "%{$search}%")
                    ->orWhere('guardian_name', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('school_class_id')) {
            $query->where('school_class_id', $request->school_class_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->orderBy('school_class_id')->orderBy('roll_number')->paginate(12)->withQueryString();
        $classes = SchoolClass::orderBy('name')->orderBy('section')->get();

        return view('students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = SchoolClass::orderBy('name')->orderBy('section')->get();

        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'roll_number' => ['required', 'string', 'max:50', 'unique:students,roll_number'],
            'admission_number' => ['required', 'string', 'max:50', 'unique:students,admission_number'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['required', 'in:male,female,other'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_phone' => ['nullable', 'string', 'max:30'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'admission_date' => ['nullable', 'date'],
            'status' => ['required', 'in:active,inactive,graduated'],
        ]);

        $avatarPath = $request->hasFile('avatar')
            ? $request->file('avatar')->store('avatars', 'public')
            : null;

        $student = DB::transaction(function () use ($validated, $avatarPath) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password'] ?: 'password'),
                'role' => 'student',
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'avatar' => $avatarPath,
                'is_active' => $validated['status'] === 'active',
            ]);

            return Student::create([
                'user_id' => $user->id,
                'roll_number' => strtoupper($validated['roll_number']),
                'admission_number' => strtoupper($validated['admission_number']),
                'school_class_id' => $validated['school_class_id'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'],
                'blood_group' => $validated['blood_group'] ?? null,
                'guardian_name' => $validated['guardian_name'] ?? null,
                'guardian_phone' => $validated['guardian_phone'] ?? null,
                'guardian_email' => $validated['guardian_email'] ?? null,
                'admission_date' => $validated['admission_date'] ?? now()->toDateString(),
                'status' => $validated['status'],
            ]);
        });

        return redirect()->route('students.show', $student)->with('success', 'Student registered successfully.');
    }

    public function show(Request $request, Student $student)
    {
        $user = $request->user();
        if ($user->isStudent() && $user->student?->id !== $student->id) {
            abort(403, 'You can only view your own profile.');
        }

        $student->load([
            'user',
            'schoolClass.teacher',
            'schoolClass.subjects',
            'attendances' => fn ($q) => $q->latest('attendance_date')->take(30),
            'marks.exam',
            'marks.subject',
            'fees.payments',
        ]);

        $attendanceCounts = $student->attendances()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $totalAtt = $attendanceCounts->sum();
        $attendancePct = $totalAtt > 0
            ? round((($attendanceCounts->get('present', 0) + $attendanceCounts->get('late', 0)) / $totalAtt) * 100, 1)
            : 0;

        $marksByExam = $student->marks->groupBy('exam_id');
        $exams = Exam::whereIn('id', $marksByExam->keys())->latest('start_date')->get();

        $totalBilled = (float) $student->fees->sum(fn ($f) => $f->net_amount);
        $totalPaid = (float) $student->fees->sum('amount_paid');
        $totalBalance = max(0, $totalBilled - $totalPaid);

        return view('students.show', compact(
            'student',
            'attendanceCounts',
            'totalAtt',
            'attendancePct',
            'marksByExam',
            'exams',
            'totalBilled',
            'totalPaid',
            'totalBalance'
        ));
    }

    public function edit(Student $student)
    {
        $student->load('user');
        $classes = SchoolClass::orderBy('name')->orderBy('section')->get();

        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'roll_number' => ['required', 'string', 'max:50', Rule::unique('students', 'roll_number')->ignore($student->id)],
            'admission_number' => ['required', 'string', 'max:50', Rule::unique('students', 'admission_number')->ignore($student->id)],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['required', 'in:male,female,other'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_phone' => ['nullable', 'string', 'max:30'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'admission_date' => ['nullable', 'date'],
            'status' => ['required', 'in:active,inactive,graduated'],
        ]);

        DB::transaction(function () use ($request, $student, $validated) {
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'is_active' => $validated['status'] === 'active',
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            if ($request->hasFile('avatar')) {
                if ($student->user->avatar) {
                    Storage::disk('public')->delete($student->user->avatar);
                }
                $userData['avatar'] = $request->file('avatar')->store('avatars', 'public');
            }

            $student->user->update($userData);

            $student->update([
                'roll_number' => strtoupper($validated['roll_number']),
                'admission_number' => strtoupper($validated['admission_number']),
                'school_class_id' => $validated['school_class_id'],
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'gender' => $validated['gender'],
                'blood_group' => $validated['blood_group'] ?? null,
                'guardian_name' => $validated['guardian_name'] ?? null,
                'guardian_phone' => $validated['guardian_phone'] ?? null,
                'guardian_email' => $validated['guardian_email'] ?? null,
                'admission_date' => $validated['admission_date'] ?? $student->admission_date,
                'status' => $validated['status'],
            ]);
        });

        return redirect()->route('students.show', $student)->with('success', 'Student profile updated successfully.');
    }

    public function destroy(Student $student)
    {
        if ($student->user->avatar) {
            Storage::disk('public')->delete($student->user->avatar);
        }
        $student->user->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    public function export(Request $request)
    {
        $query = Student::with(['user', 'schoolClass']);
        if ($request->filled('school_class_id')) {
            $query->where('school_class_id', $request->school_class_id);
        }
        $students = $query->orderBy('school_class_id')->orderBy('roll_number')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="students_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($students) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Roll Number', 'Admission No', 'Name', 'Email', 'Class', 'Gender', 'Phone', 'Guardian', 'Guardian Phone', 'Status']);
            foreach ($students as $s) {
                fputcsv($out, [
                    $s->roll_number,
                    $s->admission_number,
                    $s->user->name,
                    $s->user->email,
                    $s->schoolClass?->full_name,
                    ucfirst($s->gender),
                    $s->user->phone,
                    $s->guardian_name,
                    $s->guardian_phone,
                    ucfirst($s->status),
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
