<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_picture',
        'first_name',
        'last_name',
        'username',
        'address',
        'email',
        'contact_no',
        'dob'
    ];

    protected $dates = ['dob'];
}