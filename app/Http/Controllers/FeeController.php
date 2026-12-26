<?php

namespace App\Http\Controllers;

use App\Models\Fee;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isStudent()) {
            $student = $user->student()->with('schoolClass')->first();
            $fees = $student
                ? $student->fees()->with('payments')->latest('due_date')->get()
                : collect();

            $totalBilled = (float) $fees->sum(fn (Fee $f) => $f->net_amount);
            $totalPaid = (float) $fees->sum('amount_paid');
            $totalBalance = max(0, $totalBilled - $totalPaid);

            return view('fees.student', compact('student', 'fees', 'totalBilled', 'totalPaid', 'totalBalance'));
        }

        $query = Fee::with(['student.user', 'student.schoolClass', 'payments']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('student.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('student', fn ($sq) => $sq->where('roll_number', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('school_class_id')) {
            $query->whereHas('student', fn ($sq) => $sq->where('school_class_id', $request->school_class_id));
        }

        $fees = $query->latest('due_date')->paginate(15)->withQueryString();

        $totalBilled = (float) Fee::selectRaw('COALESCE(SUM(amount - discount), 0) as total')->value('total');
        $totalCollected = (float) FeePayment::sum('amount');
        $totalPending = max(0, $totalBilled - $totalCollected);
        $overdueCount = Fee::where('status', 'overdue')->count();

        $classes = SchoolClass::orderBy('name')->orderBy('section')->get();
        $students = Student::with(['user', 'schoolClass'])->where('status', 'active')->orderBy('roll_number')->get();
        $structures = FeeStructure::with('schoolClass')->orderBy('title')->get();

        return view('fees.index', compact(
            'fees',
            'totalBilled',
            'totalCollected',
            'totalPending',
            'overdueCount',
            'classes',
            'students',
            'structures'
        ));
    }

    public function storeInvoice(Request $request)
    {
        $validated = $request->validate([
            'target' => ['required', 'in:student,class'],
            'student_id' => ['required_if:target,student', 'nullable', 'exists:students,id'],
            'school_class_id' => ['required_if:target,class', 'nullable', 'exists:school_classes,id'],
            'fee_structure_id' => ['nullable', 'exists:fee_structures,id'],
            'title' => ['required', 'string', 'max:200'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'due_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $targets = $validated['target'] === 'class'
            ? Student::where('school_class_id', $validated['school_class_id'])->where('status', 'active')->get()
            : Student::where('id', $validated['student_id'])->get();

        if ($targets->isEmpty()) {
            return back()->with('error', 'No active students found for the selected target.');
        }

        $created = 0;
        DB::transaction(function () use ($targets, $validated, &$created) {
            foreach ($targets as $student) {
                $seq = (Fee::max('id') ?? 0) + 1;
                $discount = min((float) ($validated['discount'] ?? 0), (float) $validated['amount']);

                $fee = Fee::create([
                    'invoice_number' => 'INV-' . date('Y') . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
                    'student_id' => $student->id,
                    'fee_structure_id' => $validated['fee_structure_id'] ?? null,
                    'title' => $validated['title'],
                    'amount' => $validated['amount'],
                    'discount' => $discount,
                    'amount_paid' => 0,
                    'due_date' => $validated['due_date'],
                    'status' => 'unpaid',
                    'remarks' => $validated['remarks'] ?? null,
                ]);
                $fee->recalculateStatus();
                $created++;
            }
        });

        return redirect()->route('fees.index')->with('success', "Generated {$created} fee invoice(s).");
    }

    public function show(Request $request, Fee $fee)
    {
        $user = $request->user();
        if ($user->isStudent() && $user->student?->id !== $fee->student_id) {
            abort(403, 'You can only view your own fee invoices.');
        }

        $fee->load(['student.user', 'student.schoolClass', 'payments.recorder', 'feeStructure']);

        return view('fees.show', compact('fee'));
    }

    public function recordPayment(Request $request, Fee $fee)
    {
        $balance = $fee->balance;

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:' . max(0.01, $balance)],
            'payment_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:cash,card,bank_transfer,online'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payment = DB::transaction(function () use ($fee, $validated, $request) {
            $seq = (FeePayment::max('id') ?? 0) + 1;
            $payment = FeePayment::create([
                'fee_id' => $fee->id,
                'receipt_number' => 'RCP-' . date('Y') . '-' . str_pad((string) $seq, 4, '0', STR_PAD_LEFT),
                'amount' => $validated['amount'],
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'],
                'reference_no' => $validated['reference_no'] ?? null,
                'recorded_by' => $request->user()->id,
                'notes' => $validated['notes'] ?? null,
            ]);

            $fee->recalculateStatus();

            return $payment;
        });

        return redirect()->route('fees.show', $fee)->with('success', "Payment recorded! Receipt: {$payment->receipt_number}");
    }

    public function receipt(Request $request, FeePayment $payment)
    {
        $payment->load(['fee.student.user', 'fee.student.schoolClass', 'recorder']);

        $user = $request->user();
        if ($user->isStudent() && $user->student?->id !== $payment->fee->student_id) {
            abort(403, 'You can only view your own receipts.');
        }

        return view('fees.receipt', compact('payment'));
    }

    public function destroy(Fee $fee)
    {
        $fee->delete();

        return redirect()->route('fees.index')->with('success', 'Invoice deleted successfully.');
    }

    public function structures()
    {
        $structures = FeeStructure::with('schoolClass')->withCount('fees')->orderBy('title')->get();
        $classes = SchoolClass::orderBy('name')->orderBy('section')->get();

        return view('fees.structures', compact('structures', 'classes'));
    }

    public function storeStructure(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'school_class_id' => ['nullable', 'exists:school_classes,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'frequency' => ['required', 'in:monthly,quarterly,semester,one_time'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        FeeStructure::create($validated);

        return redirect()->route('fees.structures')->with('success', 'Fee structure created.');
    }

    public function destroyStructure(FeeStructure $feeStructure)
    {
        $feeStructure->delete();

        return redirect()->route('fees.structures')->with('success', 'Fee structure deleted.');
    }

    public function export(Request $request)
    {
        $query = Fee::with(['student.user', 'student.schoolClass']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $fees = $query->latest('due_date')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="fees_' . date('Y-m-d') . '.csv"',
        ];

        return response()->stream(function () use ($fees) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Invoice No', 'Roll No', 'Student', 'Class', 'Title', 'Amount', 'Discount', 'Net', 'Paid', 'Balance', 'Due Date', 'Status']);
            foreach ($fees as $f) {
                fputcsv($out, [
                    $f->invoice_number,
                    $f->student?->roll_number,
                    $f->student?->user?->name,
                    $f->student?->schoolClass?->full_name,
                    $f->title,
                    $f->amount,
                    $f->discount,
                    $f->net_amount,
                    $f->amount_paid,
                    $f->balance,
                    $f->due_date->toDateString(),
                    ucfirst($f->status),
                ]);
            }
            fclose($out);
        }, 200, $headers);
    }
}
