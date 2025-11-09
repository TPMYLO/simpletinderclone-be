<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserInteraction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'target_person_id',
        'action'
    ];

    /**
     * Get the user who performed the interaction
     */
    public function user()
    {
        return $this->belongsTo(Person::class, 'user_id');
    }

    /**
     * Get the target person of the interaction
     */
    public function targetPerson()
    {
        return $this->belongsTo(Person::class, 'target_person_id');
    }
}
