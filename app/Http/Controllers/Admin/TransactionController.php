<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Student;
use App\Models\PaymentType;
use App\Models\AcademicYear;
use App\Models\PaymentDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['student', 'paymentType', 'academicYear']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('transaction_number', 'like', "%{$search}%")
                  ->orWhereHas('student', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->has('date')) {
            $query->whereDate('payment_date', $request->date);
        }

        $transactions = $query->latest()->paginate(15);
        $todayTotal = Transaction::whereDate('created_at', today())->sum('amount');

        return view('admin.transactions.index', compact('transactions', 'todayTotal'));
    }

    public function create()
    {
        $students = Student::with('class')->orderBy('name')->get();
        $paymentTypes = PaymentType::where('is_active', true)->get();
        $activeYear = AcademicYear::getActive();

        if (!$activeYear) {
            return redirect()->route('admin.transactions.index')
                ->with('error', 'Tidak ada tahun ajaran aktif. Silakan set tahun ajaran terlebih dahulu.');
        }

        return view('admin.transactions.create', compact('students', 'paymentTypes', 'activeYear'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'payment_type_id' => 'required|exists:payment_types,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'amount' => 'required|numeric|min:0',
            'expected_amount' => 'required|numeric|min:0',
            'month' => 'nullable|string',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();

        $transaction = Transaction::create($validated);

        // Update payment detail
        if ($request->month) {
            $paymentDetail = PaymentDetail::firstOrNew([
                'student_id' => $request->student_id,
                'payment_type_id' => $request->payment_type_id,
                'academic_year_id' => $request->academic_year_id,
                'month' => $request->month,
            ]);

            $paymentDetail->amount_paid = ($paymentDetail->amount_paid ?? 0) + $request->amount;
            $paymentDetail->amount_due = $request->expected_amount;
            
            if ($paymentDetail->amount_paid >= $paymentDetail->amount_due) {
                $paymentDetail->status = 'lunas';
            } elseif ($paymentDetail->amount_paid > 0) {
                $paymentDetail->status = 'cicilan';
            } else {
                $paymentDetail->status = 'belum_lunas';
            }

            $paymentDetail->save();
        }

        return redirect()->route('admin.transactions.receipt', $transaction)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['student.class', 'paymentType', 'academicYear', 'creator']);
        return view('admin.transactions.show', compact('transaction'));
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load(['student', 'paymentType', 'academicYear', 'creator']);
        return view('admin.transactions.receipt', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $students = Student::with('class')->orderBy('name')->get();
        $paymentTypes = PaymentType::where('is_active', true)->get();
        $activeYear = AcademicYear::getActive();

        return view('admin.transactions.edit', compact('transaction', 'students', 'paymentTypes', 'activeYear'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'payment_type_id' => 'required|exists:payment_types,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'amount' => 'required|numeric|min:0',
            'expected_amount' => 'required|numeric|min:0',
            'month' => 'nullable|string',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $transaction->update($validated);

        // Update payment detail if month is provided
        if ($request->month) {
            $paymentDetail = PaymentDetail::firstOrNew([
                'student_id' => $request->student_id,
                'payment_type_id' => $request->payment_type_id,
                'academic_year_id' => $request->academic_year_id,
                'month' => $request->month,
            ]);

            // Recalculate amount_paid from all transactions for this payment detail
            $totalPaid = Transaction::where('student_id', $request->student_id)
                ->where('payment_type_id', $request->payment_type_id)
                ->where('academic_year_id', $request->academic_year_id)
                ->where('month', $request->month)
                ->sum('amount');

            $paymentDetail->amount_paid = $totalPaid;
            $paymentDetail->amount_due = $request->expected_amount;
            
            if ($paymentDetail->amount_paid >= $paymentDetail->amount_due) {
                $paymentDetail->status = 'lunas';
            } elseif ($paymentDetail->amount_paid > 0) {
                $paymentDetail->status = 'cicilan';
            } else {
                $paymentDetail->status = 'belum_lunas';
            }

            $paymentDetail->save();
        }

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}
