<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_subject_id',
        'day',
        'start_time',
        'end_time',
        'room',
    ];

    public function classSubject()
    {
        return $this->belongsTo(ClassSubject::class);
    }
}