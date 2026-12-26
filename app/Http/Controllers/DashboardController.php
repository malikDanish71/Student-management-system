<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $announcements = Announcement::with('author')
            ->when(! $user->isAdmin(), fn ($q) => $q->whereIn('target_role', ['all', $user->role]))
            ->latest('published_at')
            ->take(4)
            ->get();

        if ($user->isAdmin()) {
            $totalStudents = Student::count();
            $activeStudents = Student::where('status', 'active')->count();
            $totalTeachers = Teacher::count();
            $totalClasses = SchoolClass::count();
            $totalSubjects = Subject::count();

            $today = Carbon::today()->toDateString();
            $todayStats = Attendance::where('attendance_date', $today)
                ->selectRaw("status, count(*) as total")
                ->groupBy('status')
                ->pluck('total', 'status');

            $latestAttendanceDate = Attendance::max('attendance_date') ?? $today;
            $latestStats = Attendance::where('attendance_date', $latestAttendanceDate)
                ->selectRaw("status, count(*) as total")
                ->groupBy('status')
                ->pluck('total', 'status');
            $latestTotal = max(1, $latestStats->sum());
            $attendanceRate = round((($latestStats->get('present', 0) + $latestStats->get('late', 0)) / $latestTotal) * 100, 1);

            $totalBilled = (float) Fee::selectRaw('COALESCE(SUM(amount - discount), 0) as total')->value('total');
            $totalCollected = (float) FeePayment::sum('amount');
            $totalPending = max(0, $totalBilled - $totalCollected);
            $overdueCount = Fee::where('status', 'overdue')->count();

            // Last 7 attendance dates for chart
            $attendanceTrend = Attendance::selectRaw("attendance_date, SUM(CASE WHEN status IN ('present','late') THEN 1 ELSE 0 END) as present_count, COUNT(*) as total_count")
                ->groupBy('attendance_date')
                ->orderByDesc('attendance_date')
                ->take(7)
                ->get()
                ->reverse()
                ->values();

            $classDistribution = SchoolClass::withCount('students')->orderBy('name')->orderBy('section')->get();
            $recentPayments = FeePayment::with(['fee.student.user'])->latest('payment_date')->take(5)->get();
            $recentStudents = Student::with(['user', 'schoolClass'])->latest()->take(5)->get();
            $upcomingExams = Exam::orderBy('start_date')->take(3)->get();

            return view('dashboards.admin', compact(
                'totalStudents',
                'activeStudents',
                'totalTeachers',
                'totalClasses',
                'totalSubjects',
                'latestAttendanceDate',
                'latestStats',
                'attendanceRate',
                'totalBilled',
                'totalCollected',
                'totalPending',
                'overdueCount',
                'attendanceTrend',
                'classDistribution',
                'recentPayments',
                'recentStudents',
                'upcomingExams',
                'announcements'
            ));
        }

        if ($user->isTeacher()) {
            $myClasses = SchoolClass::withCount('students')
                ->where('teacher_id', $user->id)
                ->orWhereHas('subjects', fn ($q) => $q->where('teacher_id', $user->id))
                ->orderBy('name')
                ->orderBy('section')
                ->get();

            $mySubjects = Subject::with('schoolClass')
                ->where('teacher_id', $user->id)
                ->orderBy('name')
                ->get();

            $classIds = $myClasses->pluck('id');
            $studentCount = Student::whereIn('school_class_id', $classIds)->count();

            $latestDate = Attendance::whereIn('school_class_id', $classIds)->max('attendance_date');
            $latestPresent = 0;
            $latestTotal = 0;
            if ($latestDate) {
                $latestStats = Attendance::whereIn('school_class_id', $classIds)
                    ->where('attendance_date', $latestDate)
                    ->selectRaw('status, count(*) as total')
                    ->groupBy('status')
                    ->pluck('total', 'status');
                $latestPresent = $latestStats->get('present', 0) + $latestStats->get('late', 0);
                $latestTotal = $latestStats->sum();
            }

            $marksCount = Mark::where('entered_by', $user->id)->count();
            $exams = Exam::latest('start_date')->take(4)->get();
            $recentAttendance = Attendance::with(['student.user', 'schoolClass'])
                ->whereIn('school_class_id', $classIds)
                ->latest('attendance_date')
                ->take(8)
                ->get();

            return view('dashboards.teacher', compact(
                'myClasses',
                'mySubjects',
                'studentCount',
                'latestDate',
                'latestPresent',
                'latestTotal',
                'marksCount',
                'exams',
                'recentAttendance',
                'announcements'
            ));
        }

        // Student Dashboard
        $student = $user->student()->with(['schoolClass.teacher', 'schoolClass.subjects.teacher'])->first();
        if (! $student) {
            return view('dashboards.student', ['student' => null, 'announcements' => $announcements]);
        }

        $attendanceSummary = $student->attendances()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $totalDays = $attendanceSummary->sum();
        $attendanceRate = $totalDays > 0
            ? round((($attendanceSummary->get('present', 0) + $attendanceSummary->get('late', 0)) / $totalDays) * 100, 1)
            : 0;

        $recentMarks = $student->marks()->with(['subject', 'exam'])->latest()->take(6)->get();
        $allMarks = $student->marks()->get();
        $avgScore = $allMarks->count() > 0
            ? round($allMarks->avg(fn (Mark $m) => (float) $m->max_marks > 0 ? ((float) $m->marks_obtained / (float) $m->max_marks) * 100 : 0), 1)
            : 0;

        $gpa = $allMarks->count() > 0
            ? round($allMarks->avg(fn (Mark $m) => Mark::gradePoint($m->grade ?? 'F')), 2)
            : 0;

        $fees = $student->fees()->latest('due_date')->get();
        $pendingFee = (float) $fees->sum(fn (Fee $f) => $f->balance);
        $paidFee = (float) $fees->sum('amount_paid');

        $recentAttendance = $student->attendances()->latest('attendance_date')->take(7)->get();
        $publishedExams = Exam::where('status', 'published')->latest('start_date')->get();

        return view('dashboards.student', compact(
            'student',
            'attendanceSummary',
            'totalDays',
            'attendanceRate',
            'recentMarks',
            'avgScore',
            'gpa',
            'fees',
            'pendingFee',
            'paidFee',
            'recentAttendance',
            'publishedExams',
            'announcements'
        ));
    }
}
