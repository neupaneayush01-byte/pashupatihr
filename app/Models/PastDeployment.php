<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PastDeployment extends Model
{
    protected $fillable = [
        'candidate_name',
        'passport_no',
        'country',
        'employer',
        'deployment_date',
        'position',
        'agent_name',
    ];

    protected function casts(): array
    {
        return [
            'deployment_date' => 'date',
        ];
    }
}
