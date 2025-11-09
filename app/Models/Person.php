<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    use HasFactory;

    protected $table = 'people';

    protected $fillable = [
        'name',
        'age',
        'pictures',
        'location',
        'likes_count'
    ];

    protected $casts = [
        'pictures' => 'array', // Automatically cast JSON to array
        'age' => 'integer',
        'likes_count' => 'integer',
    ];

    /**
     * Get interactions where this person is the user
     */
    public function interactions()
    {
        return $this->hasMany(UserInteraction::class, 'user_id');
    }

    /**
     * Get interactions where this person is the target
     */
    public function receivedInteractions()
    {
        return $this->hasMany(UserInteraction::class, 'target_person_id');
    }

    /**
     * Get people that this person liked
     */
    public function likedPeople()
    {
        return $this->belongsToMany(Person::class, 'user_interactions', 'user_id', 'target_person_id')
            ->wherePivot('action', 'like');
    }

    /**
     * Get people that liked this person
     */
    public function likedBy()
    {
        return $this->belongsToMany(Person::class, 'user_interactions', 'target_person_id', 'user_id')
            ->wherePivot('action', 'like');
    }
}
