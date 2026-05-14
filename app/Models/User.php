<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'surname',
        'birthday_at',
        'sex',
    ];

    protected $casts = [
        'birthday_at' => 'date',
    ];
}
