<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'roll_number',
        'admission_number',
        'school_class_id',
        'date_of_birth',
        'gender',
        'blood_group',
        'guardian_name',
        'guardian_phone',
        'guardian_email',
        'admission_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'admission_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }

    public function fees(): HasMany
    {
        return $this->hasMany(Fee::class);
    }

    public function attendancePercentage(): float
    {
        $total = $this->attendances()->count();
        if ($total === 0) {
            return 0.0;
        }
        $present = $this->attendances()->whereIn('status', ['present', 'late'])->count();

        return round(($present / $total) * 100, 1);
    }

    public function feeBalance(): float
    {
        $fees = $this->fees()->get();

        return (float) $fees->sum(fn (Fee $fee) => max(0, (float) $fee->amount - (float) $fee->discount - (float) $fee->amount_paid));
    }
}
