<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'duration',
        'description',
        'is_active',
    ];

    public function sessions()
    {
        return $this->hasMany(TestSession::class);
    }
    
    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }
}
