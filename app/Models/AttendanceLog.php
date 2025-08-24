<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class AttendanceLog extends Model {
    protected $connection = 'mongodb';
    protected $collection = 'attendance_logs';
    protected $fillable = [
        'sessionId','studentId','checkedAt','status','matchScore'
    ];
}