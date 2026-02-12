<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Transaction;
use App\Models\PaymentDetail;
use App\Models\AcademicYear;
use App\Models\PaymentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $activeYear = AcademicYear::getActive();
        
        $stats = [
            'total_students' => Student::count(),
            'total_transactions' => Transaction::count(),
            'total_income' => Transaction::sum('amount'),
            'total_outstanding' => PaymentDetail::where('status', 'belum_lunas')
                ->where('academic_year_id', $activeYear?->id)
                ->sum(DB::raw('amount_due - amount_paid')),
        ];

        return view('reports.index', compact('stats', 'activeYear'));
    }

    public function studentCard(string $id)
    {
        $student = Student::findOrFail($id);
        $activeYear = AcademicYear::getActive();
        
        if (!$activeYear) {
            return redirect()->route('reports.index')
                ->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $paymentDetails = PaymentDetail::where('student_id', $student->id)
            ->where('academic_year_id', $activeYear->id)
            ->with('paymentType')
            ->orderBy('payment_type_id')
            ->orderBy('month')
            ->get();

        $groupedPayments = $paymentDetails->groupBy('payment_type_id');

        return view('reports.student-card', compact('student', 'paymentDetails', 'groupedPayments', 'activeYear'));
    }

    public function outstanding(Request $request)
    {
        $activeYear = AcademicYear::getActive();
        
        if (!$activeYear) {
            return redirect()->route('reports.index')
                ->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $query = PaymentDetail::where('status', 'belum_lunas')
            ->where('academic_year_id', $activeYear->id)
            ->with(['student.class', 'paymentType']);

        if ($request->has('month')) {
            $query->where('month', $request->month);
        }

        if ($request->has('payment_type_id')) {
            $query->where('payment_type_id', $request->payment_type_id);
        }

        if ($request->has('class_id')) {
            $query->whereHas('student', function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        $outstandingPayments = $query->get();
        $classes = SchoolClass::all();
        $paymentTypes = PaymentType::where('is_active', true)->get();

        return view('reports.outstanding', compact('outstandingPayments', 'classes', 'paymentTypes', 'activeYear'));
    }

    public function income(Request $request)
    {
        $activeYear = AcademicYear::getActive();
        
        $query = Transaction::query();

        if ($request->has('date_from')) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }

        if ($request->has('payment_type_id')) {
            $query->where('payment_type_id', $request->payment_type_id);
        }

        $transactions = $query->with(['student', 'paymentType'])->latest()->get();

        $stats = [
            'total_income' => $transactions->sum('amount'),
            'total_transactions' => $transactions->count(),
            'by_payment_type' => $transactions->groupBy('payment_type_id')->map(function($group) {
                return [
                    'name' => $group->first()->paymentType->name,
                    'total' => $group->sum('amount'),
                    'count' => $group->count()
                ];
            }),
        ];

        $paymentTypes = PaymentType::where('is_active', true)->get();

        return view('reports.income', compact('transactions', 'stats', 'paymentTypes', 'activeYear'));
    }

    public function classSummary(string $id)
    {
        $class = SchoolClass::findOrFail($id);
        $activeYear = AcademicYear::getActive();
        
        if (!$activeYear) {
            return redirect()->route('reports.index')
                ->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $students = $class->students()->with(['paymentDetails' => function($query) use ($activeYear) {
            $query->where('academic_year_id', $activeYear->id);
        }])->get();

        $summary = [];
        foreach ($students as $student) {
            $lunas = $student->paymentDetails->where('status', 'lunas')->count();
            $belumLunas = $student->paymentDetails->where('status', 'belum_lunas')->count();
            $cicilan = $student->paymentDetails->where('status', 'cicilan')->count();
            $total = $student->paymentDetails->count();

            $summary[] = [
                'student' => $student,
                'lunas' => $lunas,
                'belum_lunas' => $belumLunas,
                'cicilan' => $cicilan,
                'total' => $total,
                'percentage' => $total > 0 ? round(($lunas / $total) * 100, 2) : 0,
            ];
        }

        return view('reports.class-summary', compact('class', 'summary', 'activeYear'));
    }
}
