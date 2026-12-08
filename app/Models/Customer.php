<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'address',
        'post_office',
        'city',
        'zip_code',
        'country',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}