<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    public function user() {
    return $this->belongsTo(User::class);
}

public function quiz() {
    return $this->belongsTo(Quiz::class);
}

protected $fillable=[
    'user_id',
    'quiz_id',
    'score',
    'answers',
    'quiz_attempt_id',
];

public function question()
{
    return $this->belongsTo(\App\Models\Question::class);
}

public function option()
{
    return $this->belongsTo(\App\Models\Option::class);
}

}
