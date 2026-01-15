<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Question extends Model
{
    protected $fillable = [
        'test_id',
        'question_text',
        'options',
        'correct_answer',
        'order'
    ];

    protected $casts = [
        'options' => 'array'
    ];

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    protected function options(): Attribute
    {
        return Attribute::make(
            get: fn($value) => collect(json_decode($value, true))
                ->pluck('value')
                ->toArray(),
            set: fn($value) => json_encode($value),
        );
    }
}
