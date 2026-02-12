<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Student;
use App\Models\PaymentDetail;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin()
    {
        $activeYear = AcademicYear::getActive();
        
        $stats = [
            'total_students' => Student::count(),
            'today_transactions' => Transaction::whereDate('created_at', today())->count(),
            'today_income' => Transaction::whereDate('created_at', today())->sum('amount'),
            'month_income' => Transaction::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
        ];

        $recentTransactions = Transaction::with(['student', 'paymentType'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentTransactions', 'activeYear'));
    }

    public function pimpinan()
    {
        $activeYear = AcademicYear::getActive();
        
        $stats = [
            'total_students' => Student::count(),
            'month_income' => Transaction::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
            'year_income' => Transaction::whereYear('created_at', now()->year)->sum('amount'),
            'outstanding' => PaymentDetail::where('status', 'belum_lunas')
                ->where('academic_year_id', $activeYear?->id)
                ->sum(DB::raw('amount_due - amount_paid')),
        ];
            // Support MySQL & PostgreSQL (MONTH vs EXTRACT)
        $driver = DB::connection()->getDriverName();

        $monthExpression = $driver === 'pgsql'
            ? 'EXTRACT(MONTH FROM created_at)'
            : 'MONTH(created_at)';

        $monthlyIncome = Transaction::select(
            DB::raw("$monthExpression as month"),
            DB::raw('SUM(amount) as total')
        )
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw($monthExpression))
            ->orderBy('month')
            ->get();

        return view('pimpinan.dashboard', compact('stats', 'monthlyIncome', 'activeYear'));
    }

    public function siswa()
    {
        $user = auth()->user();
        $student = $user->student;
        
        if (!$student) {
            return redirect()->route('login')->with('error', 'Data siswa tidak ditemukan.');
        }

        $activeYear = AcademicYear::getActive();
        
        $paymentDetails = PaymentDetail::where('student_id', $student->id)
            ->where('academic_year_id', $activeYear?->id)
            ->with('paymentType')
            ->orderBy('month')
            ->get();

        $recentTransactions = Transaction::where('student_id', $student->id)
            ->with('paymentType')
            ->latest()
            ->limit(10)
            ->get();

        return view('siswa.dashboard', compact('student', 'paymentDetails', 'recentTransactions', 'activeYear'));
    }

    public function payments()
    {
        $user = auth()->user();
        $student = $user->student;
        
        if (!$student) {
            return redirect()->route('login')->with('error', 'Data siswa tidak ditemukan.');
        }

        $activeYear = AcademicYear::getActive();
        
        $paymentDetails = PaymentDetail::where('student_id', $student->id)
            ->where('academic_year_id', $activeYear?->id)
            ->with('paymentType')
            ->orderBy('payment_type_id')
            ->orderBy('month')
            ->get();

        return view('siswa.payments', compact('student', 'paymentDetails', 'activeYear'));
    }
}
