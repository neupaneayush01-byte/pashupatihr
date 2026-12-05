<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class DocumentItem extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'file_path',
        'file_type',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function fileUrl(): string
    {
        if (file_exists(public_path('files/documents/'.$this->file_path))) {
            return asset('files/documents/'.$this->file_path);
        }

        return asset('storage/documents/'.$this->file_path);
    }

    public function isImage(): bool
    {
        return in_array(strtolower((string) $this->file_type), ['jpg', 'jpeg', 'png', 'webp'], true);
    }
}
