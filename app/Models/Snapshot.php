<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Snapshot extends Model
{
    protected $fillable = [
        'headcount',
        'average_age',
        'gender_diversity_ratio',
        'absenteeism_rate',
        'average_tenure',
        'hr_employee_ratio',
        'snapshot_date',
    ];
}
