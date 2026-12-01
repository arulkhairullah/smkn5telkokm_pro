<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Short extends Model
{
    protected $fillable = [
        'shorthas_id',
        'shorthas_type',
        'url',
        'code',
    ];

    /**
     * Polymorphic joinning table
     */
    public function shorthas()
    {
        return $this->morphTo();
    }

    public static function findByCode($code)
    {
        $short = self::whereCode($code)->first();

        if ($short)
        {
            return $short;
        }
        else
        {
            abort(404);
        }

    }
}
