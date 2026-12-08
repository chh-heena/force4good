<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RewardsEnquiry extends Model
{
    protected $fillable = [
        'name',
        'job_title',
        'company',
        'email',
        'phone',
        'status',
    ];
}
