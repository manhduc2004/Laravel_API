<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class FaceDescriptor extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'face_descriptors';

    protected $fillable = ['userId', 'descriptor', 'algorithm', 'version'];

    public $timestamps = true;

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}