<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    // bảng trung gian user_role liên kết user và role
    protected $fillable = [
        'user_id',
        'role_id'
    ];
}