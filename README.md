# Olasync SMS — Student Management System (Laravel 12)

A complete semester-ready **Student Management System** built with **Laravel 12**, **Blade**, **Tailwind CSS v4**, and **SQLite** (MySQL-ready).

## Features
- **Authentication & Role-Based Access Control** (`admin`, `teacher`, `student`) with student self-registration and profile/password management.
- **Role-Specific Dashboards**
  - **Admin Dashboard:** KPI summary cards, 7-day attendance trend chart, fee collection progress, class capacity distribution, recent payments, exam schedule, and announcements.
  - **Teacher Dashboard:** Assigned classes & subjects, quick actions for attendance/marks/results, recent logs, and announcements.
  - **Student Dashboard:** Attendance rate, average score, cumulative GPA, pending fees, recent marks, printable report cards, and notices.
- **Student Registration & Profiles:** Full CRUD, avatar upload, guardian details, academic history, attendance summary heatmap, fee invoices, and CSV export.
- **Teachers, Classes & Subjects:** Manage faculty profiles, class sections/capacities, and subject assignments.
- **Attendance Management:** Bulk daily attendance sheet (`Present` / `Absent` / `Late` / `Excused` + "Mark All" helpers), monthly matrix report, student attendance history, and CSV export.
- **Marks, Exams & Results:** Create/publish exams, bulk marks entry with automatic letter grades (`A+`–`F`) and GPA (`4.0` scale), class merit/ranking sheet, CSV export, and **printable Report Card / Transcript**.
- **Fee Management:** Reusable fee structures, single or class-wide bulk invoice generation, discounts, partial & full payment recording, automatic status updates (`unpaid`/`partial`/`paid`/`overdue`), CSV export, and **printable Payment Receipts**.
- **Announcements:** Campus notices targeted to `all`, `teacher`, or `student`.

## Demo Credentials
| Role | Email | Password |
|------|-------|----------|
| **Admin** | `admin@olasync.edu` | `password` |
| **Teacher** | `teacher@olasync.edu` | `password` |
| **Student** | `student@olasync.edu` | `password` |

## Quick Start
```bash
# 1. Start the built-in Laravel server (using XAMPP PHP 8.2 with SQLite enabled)
C:\xampp\php\php.exe artisan serve

# 2. Open in browser
http://127.0.0.1:8000
```

## Switching to MySQL (Optional)
Update `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=olasync_sms
DB_USERNAME=root
DB_PASSWORD=
```
Then run:
```bash
php artisan migrate:fresh --seed
```
