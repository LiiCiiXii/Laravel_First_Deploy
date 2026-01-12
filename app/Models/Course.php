<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    //
    use HasFactory;

    // Add this line to specify the table name
    protected $table = 'course';

    protected $fillable = [
        'name',
        'created_at',
        'updated_at',
    ];

}
