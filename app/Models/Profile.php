<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'profilehas',
        'full_name',
        'gender',
        'phone_number',
        'nik',
        'email',
        'avatar_file_name',
        'avatar_file_size',
        'avatar_content_type',
        'avatar_updated_at',
    ];

    /**
     * user functionality
     * create has one user relationship
     *
     * @return object
     */
    public function user()
    {
        return $this->hasOne(User::class);
    }
}
