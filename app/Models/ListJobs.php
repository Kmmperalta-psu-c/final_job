<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListJobs extends Model
{
    protected $table = 'job_listing'; // Specify the table name if it doesn't follow Laravel's naming convention

    // Define fillable attributes for mass assignment
    protected $fillable = [
        'id',
        'title',
        'description',
        'company',
        'location',
        'salary',
        // Add other relevant fields as needed
    ];
}