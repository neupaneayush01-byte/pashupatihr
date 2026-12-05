<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficeRentDue extends Model
{
    public const NEPALI_MONTHS = [
        1 => 'Baishakh',
        2 => 'Jestha',
        3 => 'Ashadh',
        4 => 'Shrawan',
        5 => 'Bhadra',
        6 => 'Ashwin',
        7 => 'Kartik',
        8 => 'Mangsir',
        9 => 'Poush',
        10 => 'Magh',
        11 => 'Falgun',
        12 => 'Chaitra',
    ];

    protected $fillable = [
        'rent_month',
        'rent_year',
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

    public function monthName(): string
    {
        return self::NEPALI_MONTHS[$this->rent_month] ?? (string) $this->rent_month;
    }
}
