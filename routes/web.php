<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [AuthController::class, 'profile'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');

    // Students (Admin + Teacher view; Admin create/edit/delete; Student can view own profile via show)
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/students-export', [StudentController::class, 'export'])->name('students.export');
    });

    Route::middleware('role:admin')->group(function () {
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

        Route::resource('teachers', TeacherController::class)->except(['show']);

        Route::get('/classes', [SchoolClassController::class, 'index'])->name('classes.index');
        Route::post('/classes', [SchoolClassController::class, 'store'])->name('classes.store');
        Route::get('/classes/{schoolClass}', [SchoolClassController::class, 'show'])->name('classes.show');
        Route::put('/classes/{schoolClass}', [SchoolClassController::class, 'update'])->name('classes.update');
        Route::delete('/classes/{schoolClass}', [SchoolClassController::class, 'destroy'])->name('classes.destroy');

        Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
        Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
        Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
        Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

        Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');
        Route::post('/exams', [ExamController::class, 'store'])->name('exams.store');
        Route::put('/exams/{exam}', [ExamController::class, 'update'])->name('exams.update');
        Route::delete('/exams/{exam}', [ExamController::class, 'destroy'])->name('exams.destroy');

        Route::post('/fees', [FeeController::class, 'storeInvoice'])->name('fees.store');
        Route::post('/fees/{fee}/payments', [FeeController::class, 'recordPayment'])->name('fees.payments.store');
        Route::delete('/fees/{fee}', [FeeController::class, 'destroy'])->name('fees.destroy');
        Route::get('/fee-structures', [FeeController::class, 'structures'])->name('fees.structures');
        Route::post('/fee-structures', [FeeController::class, 'storeStructure'])->name('fees.structures.store');
        Route::delete('/fee-structures/{feeStructure}', [FeeController::class, 'destroyStructure'])->name('fees.structures.destroy');
        Route::get('/fees-export', [FeeController::class, 'export'])->name('fees.export');

        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    });

    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');

    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::middleware('role:admin,teacher')->group(function () {
        Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('/attendance/report', [AttendanceController::class, 'report'])->name('attendance.report');
        Route::get('/attendance/export', [AttendanceController::class, 'export'])->name('attendance.export');
    });

    // Marks & Results
    Route::get('/marks', [MarkController::class, 'index'])->name('marks.index');
    Route::get('/students/{student}/exams/{exam}/report-card', [MarkController::class, 'reportCard'])->name('marks.report-card');
    Route::middleware('role:admin,teacher')->group(function () {
        Route::post('/marks', [MarkController::class, 'store'])->name('marks.store');
        Route::get('/results', [MarkController::class, 'results'])->name('marks.results');
        Route::get('/marks/export', [MarkController::class, 'export'])->name('marks.export');
    });

    // Fees (student sees own, admin manages all)
    Route::get('/fees', [FeeController::class, 'index'])->name('fees.index');
    Route::get('/fees/{fee}', [FeeController::class, 'show'])->name('fees.show');
    Route::get('/fee-payments/{payment}/receipt', [FeeController::class, 'receipt'])->name('fees.receipt');
});
