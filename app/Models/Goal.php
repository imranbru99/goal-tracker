<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    protected $table = 'goals';

    protected $fillable = ['goal', 'percent', 'review_on', 'obstacle'];

    protected $casts = ['review_on' => 'date'];
}
