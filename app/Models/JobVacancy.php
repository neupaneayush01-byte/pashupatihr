<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobVacancy extends Model
{
    public const STATUSES = ['draft', 'published', 'closed'];

    protected $fillable = [
        'title',
        'slug',
        'country',
        'category',
        'company_name',
        'salary',
        'currency',
        'positions_count',
        'contract_period',
        'facilities',
        'requirements',
        'description',
        'image',
        'status',
        'expires_at',
        'is_featured',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'date',
            'is_featured' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(function (Builder $q): void {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()->toDateString());
            });
    }

    public function imageUrl(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'http') || str_starts_with($this->image, '/')) {
            return $this->image;
        }

        return asset('storage/vacancies/'.$this->image);
    }
}
