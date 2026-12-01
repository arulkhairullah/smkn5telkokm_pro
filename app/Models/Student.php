<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'class_id',
        'competence_id',
        'nisn',
        'nis',
    ];

    /**
     * profile functionality
     * create polymorphic one profile relationship
     *
     * @return object
     */
    public function profile()
    {
        return $this->MorphOne(Profile::class, 'profilehas');
    }
}
