<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Admin
        $admin = User::create([
            'name' => 'Dr. Sarah Mitchell',
            'email' => 'admin@olasync.edu',
            'password' => $password,
            'role' => 'admin',
            'phone' => '+1 555-0100',
            'address' => '100 Academic Way, Campus Admin Block',
            'is_active' => true,
        ]);

        // 2. Teachers
        $teacherSpecs = [
            ['name' => 'Ayesha Khan', 'email' => 'teacher@olasync.edu', 'emp' => 'EMP-1001', 'qual' => 'M.Sc. Mathematics', 'spec' => 'Mathematics', 'salary' => 4200, 'phone' => '+1 555-0111'],
            ['name' => 'David Chen', 'email' => 'david.chen@olasync.edu', 'emp' => 'EMP-1002', 'qual' => 'M.Sc. Physics', 'spec' => 'Physics & Science', 'salary' => 4400, 'phone' => '+1 555-0112'],
            ['name' => 'Elena Rodriguez', 'email' => 'elena.r@olasync.edu', 'emp' => 'EMP-1003', 'qual' => 'M.A. English Literature', 'spec' => 'English', 'salary' => 3900, 'phone' => '+1 555-0113'],
            ['name' => 'Bilal Ahmed', 'email' => 'bilal.ahmed@olasync.edu', 'emp' => 'EMP-1004', 'qual' => 'M.S. Computer Science', 'spec' => 'Computer Science', 'salary' => 4800, 'phone' => '+1 555-0114'],
        ];

        $teacherUsers = [];
        foreach ($teacherSpecs as $idx => $spec) {
            $user = User::create([
                'name' => $spec['name'],
                'email' => $spec['email'],
                'password' => $password,
                'role' => 'teacher',
                'phone' => $spec['phone'],
                'address' => 'Faculty Residences, Block ' . chr(65 + $idx),
                'is_active' => true,
            ]);

            Teacher::create([
                'user_id' => $user->id,
                'employee_id' => $spec['emp'],
                'qualification' => $spec['qual'],
                'specialization' => $spec['spec'],
                'joining_date' => Carbon::now()->subMonths(18 + $idx * 6),
                'salary' => $spec['salary'],
                'status' => 'active',
            ]);

            $teacherUsers[] = $user;
        }

        // 3. Classes
        $classes = [
            SchoolClass::create(['name' => 'Grade 9', 'section' => 'A', 'academic_year' => '2026-2027', 'teacher_id' => $teacherUsers[0]->id, 'capacity' => 35]),
            SchoolClass::create(['name' => 'Grade 9', 'section' => 'B', 'academic_year' => '2026-2027', 'teacher_id' => $teacherUsers[1]->id, 'capacity' => 35]),
            SchoolClass::create(['name' => 'Grade 10', 'section' => 'A', 'academic_year' => '2026-2027', 'teacher_id' => $teacherUsers[2]->id, 'capacity' => 35]),
            SchoolClass::create(['name' => 'Grade 10', 'section' => 'B', 'academic_year' => '2026-2027', 'teacher_id' => $teacherUsers[3]->id, 'capacity' => 35]),
        ];

        // 4. Subjects
        $subjectTemplates = [
            ['name' => 'Mathematics', 'code_prefix' => 'MTH', 'teacher_idx' => 0],
            ['name' => 'Physics', 'code_prefix' => 'PHY', 'teacher_idx' => 1],
            ['name' => 'English', 'code_prefix' => 'ENG', 'teacher_idx' => 2],
            ['name' => 'Computer Science', 'code_prefix' => 'CSC', 'teacher_idx' => 3],
            ['name' => 'Chemistry', 'code_prefix' => 'CHM', 'teacher_idx' => 1],
        ];

        $classSubjects = [];
        foreach ($classes as $cIdx => $class) {
            $classSubjects[$class->id] = [];
            foreach ($subjectTemplates as $tpl) {
                $classSubjects[$class->id][] = Subject::create([
                    'name' => $tpl['name'],
                    'code' => $tpl['code_prefix'] . '-' . (90 + $cIdx * 10 + ($cIdx % 2)) . $class->section,
                    'school_class_id' => $class->id,
                    'teacher_id' => $teacherUsers[$tpl['teacher_idx']]->id,
                    'max_marks' => 100,
                    'passing_marks' => 40,
                ]);
            }
        }

        // 5. Students (24 students, 6 per class)
        $studentNames = [
            ['Ali Hassan', 'male', 'student@olasync.edu'],
            ['Fatima Noor', 'female', 'fatima.noor@olasync.edu'],
            ['Omar Farooq', 'male', 'omar.farooq@olasync.edu'],
            ['Zainab Malik', 'female', 'zainab.malik@olasync.edu'],
            ['Hamza Tariq', 'male', 'hamza.tariq@olasync.edu'],
            ['Hira Siddiqui', 'female', 'hira.siddiqui@olasync.edu'],
            ['Usman Raza', 'male', 'usman.raza@olasync.edu'],
            ['Amina Yousaf', 'female', 'amina.yousaf@olasync.edu'],
            ['Noah Williams', 'male', 'noah.w@olasync.edu'],
            ['Maya Patel', 'female', 'maya.patel@olasync.edu'],
            ['Lucas Brown', 'male', 'lucas.b@olasync.edu'],
            ['Sofia Garcia', 'female', 'sofia.g@olasync.edu'],
            ['Ethan Lee', 'male', 'ethan.l@olasync.edu'],
            ['Chloe Martin', 'female', 'chloe.m@olasync.edu'],
            ['Saad Iqbal', 'male', 'saad.iqbal@olasync.edu'],
            ['Mariam Aziz', 'female', 'mariam.aziz@olasync.edu'],
            ['Daniel Kim', 'male', 'daniel.k@olasync.edu'],
            ['Nadia Qureshi', 'female', 'nadia.q@olasync.edu'],
            ['Ryan Brooks', 'male', 'ryan.b@olasync.edu'],
            ['Sana Javed', 'female', 'sana.javed@olasync.edu'],
            ['Liam Carter', 'male', 'liam.c@olasync.edu'],
            ['Aisha Mahmood', 'female', 'aisha.m@olasync.edu'],
            ['Arjun Nair', 'male', 'arjun.n@olasync.edu'],
            ['Grace Wilson', 'female', 'grace.w@olasync.edu'],
        ];

        $bloodGroups = ['A+', 'B+', 'O+', 'AB+', 'A-', 'O-'];
        $students = [];
        foreach ($studentNames as $i => [$name, $gender, $email]) {
            $class = $classes[intdiv($i, 6)];
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => 'student',
                'phone' => '+1 555-' . str_pad((string) (2000 + $i), 4, '0', STR_PAD_LEFT),
                'address' => (10 + $i * 3) . ' Oak Street, Metro City',
                'is_active' => true,
            ]);

            $students[] = Student::create([
                'user_id' => $user->id,
                'roll_number' => sprintf('%d%s-%02d', $class->name === 'Grade 9' ? 9 : 10, $class->section, ($i % 6) + 1),
                'admission_number' => sprintf('ADM-2026-%03d', $i + 1),
                'school_class_id' => $class->id,
                'date_of_birth' => Carbon::now()->subYears($class->name === 'Grade 9' ? 14 : 15)->subDays($i * 19),
                'gender' => $gender,
                'blood_group' => $bloodGroups[$i % count($bloodGroups)],
                'guardian_name' => 'Parent of ' . explode(' ', $name)[0],
                'guardian_phone' => '+1 555-' . str_pad((string) (5000 + $i), 4, '0', STR_PAD_LEFT),
                'guardian_email' => 'guardian.' . ($i + 1) . '@example.com',
                'admission_date' => Carbon::now()->subMonths(8)->addDays($i * 2),
                'status' => 'active',
            ]);
        }

        // 6. Attendance (last 18 weekdays)
        $dates = [];
        $cursor = Carbon::today();
        while (count($dates) < 18) {
            if (! $cursor->isWeekend()) {
                $dates[] = $cursor->copy();
            }
            $cursor->subDay();
        }

        mt_srand(42);
        foreach ($dates as $dayIdx => $date) {
            foreach ($students as $sIdx => $student) {
                $roll = mt_rand(1, 100);
                // Make the first student (demo student) have strong realistic attendance
                if ($sIdx === 0) {
                    $status = $roll <= 85 ? 'present' : ($roll <= 95 ? 'late' : 'absent');
                } else {
                    $status = $roll <= 78 ? 'present' : ($roll <= 87 ? 'late' : ($roll <= 95 ? 'absent' : 'excused'));
                }

                Attendance::create([
                    'student_id' => $student->id,
                    'school_class_id' => $student->school_class_id,
                    'marked_by' => $teacherUsers[0]->id,
                    'attendance_date' => $date->toDateString(),
                    'status' => $status,
                    'remarks' => $status === 'late' ? 'Arrived 10 mins after bell' : ($status === 'excused' ? 'Medical note submitted' : null),
                ]);
            }
        }

        // 7. Exams & Marks
        $midterm = Exam::create([
            'name' => 'Mid-Term Examination',
            'academic_year' => '2026-2027',
            'start_date' => Carbon::today()->subDays(45),
            'end_date' => Carbon::today()->subDays(35),
            'status' => 'published',
            'description' => 'First semester mid-term assessment across all core subjects.',
        ]);

        $quiz = Exam::create([
            'name' => 'Monthly Assessment - Dec',
            'academic_year' => '2026-2027',
            'start_date' => Carbon::today()->subDays(12),
            'end_date' => Carbon::today()->subDays(8),
            'status' => 'published',
            'description' => 'December periodic test covering chapters 4 to 6.',
        ]);

        Exam::create([
            'name' => 'Final Semester Examination',
            'academic_year' => '2026-2027',
            'start_date' => Carbon::today()->addDays(25),
            'end_date' => Carbon::today()->addDays(35),
            'status' => 'upcoming',
            'description' => 'Comprehensive end-of-semester final examinations.',
        ]);

        foreach ([$midterm, $quiz] as $exam) {
            foreach ($students as $sIdx => $student) {
                $baseSkill = $sIdx === 0 ? 84 : mt_rand(54, 92);
                foreach ($classSubjects[$student->school_class_id] as $subject) {
                    $score = max(32, min(100, $baseSkill + mt_rand(-12, 10)));
                    $grade = Mark::calculateGrade($score, 100);
                    Mark::create([
                        'exam_id' => $exam->id,
                        'student_id' => $student->id,
                        'subject_id' => $subject->id,
                        'school_class_id' => $student->school_class_id,
                        'marks_obtained' => $score,
                        'max_marks' => 100,
                        'grade' => $grade,
                        'remarks' => $grade === 'F' ? 'Needs improvement' : ($score >= 85 ? 'Excellent performance' : 'Good effort'),
                        'entered_by' => $subject->teacher_id,
                    ]);
                }
            }
        }

        // 8. Fee Structures, Invoices & Payments
        $tuitionStructure = FeeStructure::create([
            'title' => 'Monthly Tuition Fee',
            'school_class_id' => null,
            'amount' => 350.00,
            'frequency' => 'monthly',
            'description' => 'Standard monthly academic tuition fee.',
        ]);

        $labStructure = FeeStructure::create([
            'title' => 'Science & Computer Lab Fee',
            'school_class_id' => null,
            'amount' => 120.00,
            'frequency' => 'semester',
            'description' => 'Semester lab consumables and equipment fee.',
        ]);

        FeeStructure::create([
            'title' => 'Annual Examination Fee',
            'school_class_id' => null,
            'amount' => 85.00,
            'frequency' => 'one_time',
            'description' => 'Covers exam papers, assessment, and transcript issuance.',
        ]);

        $invCounter = 1;
        $recCounter = 1;
        foreach ($students as $sIdx => $student) {
            // Last month tuition (mostly paid)
            $novFee = Fee::create([
                'invoice_number' => sprintf('INV-2026-%04d', $invCounter++),
                'student_id' => $student->id,
                'fee_structure_id' => $tuitionStructure->id,
                'title' => 'Tuition Fee - November 2026',
                'amount' => 350.00,
                'discount' => $sIdx % 5 === 0 ? 50.00 : 0.00,
                'amount_paid' => 0,
                'due_date' => Carbon::today()->subDays(25),
                'status' => 'unpaid',
            ]);

            if ($sIdx % 6 !== 4) {
                $payAmt = $novFee->net_amount;
                FeePayment::create([
                    'fee_id' => $novFee->id,
                    'receipt_number' => sprintf('RCP-2026-%04d', $recCounter++),
                    'amount' => $payAmt,
                    'payment_date' => Carbon::today()->subDays(mt_rand(20, 32)),
                    'payment_method' => ['cash', 'bank_transfer', 'card', 'online'][$sIdx % 4],
                    'reference_no' => 'TXN-' . strtoupper(substr(md5((string) $invCounter), 0, 8)),
                    'recorded_by' => $admin->id,
                    'notes' => 'Received in full.',
                ]);
            }
            $novFee->recalculateStatus();

            // Current month tuition (mixed paid / partial / unpaid)
            $decFee = Fee::create([
                'invoice_number' => sprintf('INV-2026-%04d', $invCounter++),
                'student_id' => $student->id,
                'fee_structure_id' => $tuitionStructure->id,
                'title' => 'Tuition Fee - December 2026',
                'amount' => 350.00,
                'discount' => 0.00,
                'amount_paid' => 0,
                'due_date' => Carbon::today()->addDays(10),
                'status' => 'unpaid',
            ]);

            if ($sIdx % 3 === 0) {
                FeePayment::create([
                    'fee_id' => $decFee->id,
                    'receipt_number' => sprintf('RCP-2026-%04d', $recCounter++),
                    'amount' => 350.00,
                    'payment_date' => Carbon::today()->subDays(mt_rand(1, 7)),
                    'payment_method' => 'online',
                    'reference_no' => 'ONL-' . strtoupper(substr(md5((string) $recCounter), 0, 8)),
                    'recorded_by' => $admin->id,
                ]);
            } elseif ($sIdx % 3 === 1) {
                FeePayment::create([
                    'fee_id' => $decFee->id,
                    'receipt_number' => sprintf('RCP-2026-%04d', $recCounter++),
                    'amount' => 200.00,
                    'payment_date' => Carbon::today()->subDays(mt_rand(1, 5)),
                    'payment_method' => 'cash',
                    'recorded_by' => $admin->id,
                    'notes' => 'Partial installment paid.',
                ]);
            }
            $decFee->recalculateStatus();

            // Lab fee for demo & first few students
            if ($sIdx < 10) {
                $labFee = Fee::create([
                    'invoice_number' => sprintf('INV-2026-%04d', $invCounter++),
                    'student_id' => $student->id,
                    'fee_structure_id' => $labStructure->id,
                    'title' => 'Science & Computer Lab Fee - Semester 1',
                    'amount' => 120.00,
                    'discount' => 0.00,
                    'amount_paid' => 0,
                    'due_date' => Carbon::today()->addDays(15),
                    'status' => 'unpaid',
                ]);
                if ($sIdx % 2 === 0) {
                    FeePayment::create([
                        'fee_id' => $labFee->id,
                        'receipt_number' => sprintf('RCP-2026-%04d', $recCounter++),
                        'amount' => 120.00,
                        'payment_date' => Carbon::today()->subDays(3),
                        'payment_method' => 'card',
                        'recorded_by' => $admin->id,
                    ]);
                }
                $labFee->recalculateStatus();
            }
        }

        // 9. Announcements
        Announcement::create([
            'title' => 'Final Semester Exam Schedule Published',
            'body' => 'Final semester examinations will commence in 25 days. Students are advised to clear all pending dues and collect their exam admit cards from the admin office.',
            'target_role' => 'all',
            'created_by' => $admin->id,
            'published_at' => Carbon::now()->subDays(1),
        ]);

        Announcement::create([
            'title' => 'Faculty Grading Deadline Reminder',
            'body' => 'All teachers are requested to verify and finalize monthly assessment marks by Friday 5:00 PM so transcripts can be locked.',
            'target_role' => 'teacher',
            'created_by' => $admin->id,
            'published_at' => Carbon::now()->subDays(2),
        ]);

        Announcement::create([
            'title' => 'Winter Science & Robotics Fair',
            'body' => 'Students interested in showcasing projects at the upcoming Winter Fair should register with their class teacher before the end of this week.',
            'target_role' => 'student',
            'created_by' => $admin->id,
            'published_at' => Carbon::now()->subDays(4),
        ]);
    }
}
