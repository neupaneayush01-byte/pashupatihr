<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffPayrollDue extends Model
{
    protected $fillable = [
        'staff_id',
        'salary_month',
        'salary_year',
        'due_amount',
        'paid_amount',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'due_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function remainingAmount(): float
    {
        if ($this->status === 'paid') {
            return 0.0;
        }

        return max(0.0, (float) $this->due_amount - (float) ($this->paid_amount ?? 0));
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function monthName(): string
    {
        return OfficeRentDue::NEPALI_MONTHS[$this->salary_month] ?? (string) $this->salary_month;
    }
}
