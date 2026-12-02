<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaithClass extends Model
{
    protected $table = 'faith_classes';

    protected $fillable = ['class_name', 'tradition', 'teacher_name', 'taught_on', 'text_name', 'guest_ok', 'plan'];

    protected $casts = ['taught_on' => 'date', 'guest_ok' => 'boolean'];
}
