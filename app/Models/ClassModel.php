<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ClassModel extends Model { 
    protected $connection = 'mongodb';
    protected $collection = 'classes';
    protected $fillable = ['courseId','lecturerId','name','semester','year'];
}