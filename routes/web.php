<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\PaymentTypeController;
use App\Http\Controllers\Admin\TransactionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
})->middleware('guest');


// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    
    Route::resource('students', StudentController::class);
    Route::resource('classes', SchoolClassController::class);
    Route::resource('academic-years', AcademicYearController::class);
    Route::resource('payment-types', PaymentTypeController::class);
    Route::resource('transactions', TransactionController::class);
    
    Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');
});

// Pimpinan Routes
Route::middleware(['auth', 'role:pimpinan'])->prefix('pimpinan')->name('pimpinan.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'pimpinan'])->name('dashboard');
});

// Siswa Routes
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'siswa'])->name('dashboard');
    Route::get('/payments', [DashboardController::class, 'payments'])->name('payments');
});

// Report Routes (accessible by admin and pimpinan)
Route::middleware(['auth', 'role:admin,pimpinan'])->prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/student/{student}', [ReportController::class, 'studentCard'])->name('student-card');
    Route::get('/outstanding', [ReportController::class, 'outstanding'])->name('outstanding');
    Route::get('/income', [ReportController::class, 'income'])->name('income');
    Route::get('/class/{class}', [ReportController::class, 'classSummary'])->name('class-summary');
});

// API Routes for transaction form
Route::middleware(['auth', 'role:admin'])->prefix('api')->group(function () {
    Route::get('/payment-detail', function (Request $request) {
        $paymentDetail = \App\Models\PaymentDetail::where('student_id', $request->student_id)
            ->where('payment_type_id', $request->payment_type_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('month', $request->month)
            ->first();
        
        if ($paymentDetail) {
            return response()->json([
                'exists' => true,
                'status' => $paymentDetail->status,
                'amount_due' => $paymentDetail->amount_due,
                'amount_paid' => $paymentDetail->amount_paid,
            ]);
        }
        
        return response()->json(['exists' => false]);
    });
});
