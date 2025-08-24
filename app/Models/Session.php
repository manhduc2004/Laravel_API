<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Session extends Model {
    protected $connection = 'mongodb';
    protected $collection = 'sessions';
    protected $fillable = ['classId','startTime','endTime','status'];
}