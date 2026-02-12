<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'payment_type_id',
        'academic_year_id',
        'month',
        'status',
        'amount_paid',
        'amount_due',
        'due_date',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'amount_due' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function paymentType()
    {
        return $this->belongsTo(PaymentType::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function isLunas(): bool
    {
        return $this->status === 'lunas';
    }

    public function isBelumLunas(): bool
    {
        return $this->status === 'belum_lunas';
    }
}
