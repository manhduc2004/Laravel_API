<?php

namespace App\Models;

use MongoDB\Laravel\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $connection = 'mongodb';
    protected $collection = 'users';
    protected $fillable = [
        'name', 'email', 'password', 'code', 'role',
    ];
    protected $hidden = ['password'];

    public function faceDescriptors()
    {
        return $this->hasMany(FaceDescriptor::class, 'userId');
    }

    public function attendances()
    {
        return $this->hasMany(AttendanceLog::class, 'studentId');
    }
}
