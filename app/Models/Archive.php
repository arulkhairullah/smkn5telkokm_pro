<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    protected $fillable = [
        'parent_id',
        'archivehas_id',
        'archivehas_type',
        'year',
        'date'
    ];

    /**
     * archivehas functionality
     * poly morphic relationship
     *
     * @return archive object
     */
    public function archivehas()
    {
        return $this->morphTo();
    }

    /**
     * children functionality
     * has many self table relationship
     *
     * @return archive object
     */
    public function children()
	{
		return $this->hasMany(Archive::class, 'parent_id');
    }

    /**
     * parent functionality
     * belongs to self table relationship
     *
     * @return archive object
     */
	public function parent()
	{
		return $this->belongsTo(Archive::class, 'parent_id');
    }

    /**
     * getParent functionality
     * finding the child
     *
     * @return archive object
     */
	public static function getParent()
	{
		return self::where('parent_id', 0)->get();
    }
}
