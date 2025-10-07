<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'fname',
        'lname',
        'phoneno',
        'address',
        'email',
        'about',
        'school_name',
        'school_board',
        'school_year',
        'school_marks',
        'college_name',
        'college_board',
        'college_stream',
        'college_year',
        'college_marks',
        'grad_university',
        'grad_degree',
        'grad_stream',
        'grad_year',
        'grad_marks',
        'company',
        'role',
        'duration',
        'description',
        'skills',
        'certificate_name',
        'certificate_org',
        'certificate_year',
        'certificate_url',
    ];

    // Cast JSON fields to arrays automatically
    protected $casts = [
        'company' => 'array',
        'role' => 'array',
        'duration' => 'array',
        'description' => 'array',
        'skills' => 'array',
        'certificate_name' => 'array',
        'certificate_org' => 'array',
        'certificate_year' => 'array',
        'certificate_url' => 'array',
    ];

    // Relationship: Resume belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
