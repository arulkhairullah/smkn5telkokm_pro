<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'description'
    ];

    /**
     * users functionality
     * create has one user relationship
     *
     * @return object
     */
    public function user()
    {
        return $this->hasOne(User::class);
    }
}
