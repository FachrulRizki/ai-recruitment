<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TestSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'test_id',
        'user_id',
        'candidate_name',
        'started_at',
        'finished_at',
        'status',
        'token',
    ];

    protected static function booted()
    {
        static::creating(function ($session) {
            $session->token = (string) Str::uuid();
        });
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function test()
    {
        return $this->belongsTo(Test::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPublicUrlAttribute(): string
    {
        return url('/exam/' . $this->token);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
