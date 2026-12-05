<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LeadershipMember extends Model
{
    protected $fillable = [
        'name',
        'designation',
        'location',
        'role_group',
        'message',
        'bio',
        'photo',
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

    public function photoUrl(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        if (file_exists(public_path('images/team/'.$this->photo))) {
            return asset('images/team/'.$this->photo);
        }

        if (file_exists(public_path('images/'.$this->photo))) {
            return asset('images/'.$this->photo);
        }

        return asset('storage/leadership/'.$this->photo);
    }
}
