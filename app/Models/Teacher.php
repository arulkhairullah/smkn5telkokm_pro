<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'nip',
        'employment_status'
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
