<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model implements \Czim\Paperclip\Contracts\AttachableInterface
{
    use \Czim\Paperclip\Model\PaperclipTrait;

    protected $fillable = [
        'photo', 
        'photohas_id', 
        'photohas_type', 
        'photo_title', 
        'photo_file_name', 
        'photo_file_size', 
        'photo_content_type'
    ];

    /**
     * photohas functionality
     * poly morphic relationship
     *
     * @return photo object
     */
    public function photohas()
    {
        return $this->morphTo();
    }

    public function __construct(array $attributes = array())
	{
		$this->hasAttachedFile('photo', [
			'styles' => [
				'large' => '823x545>',
				'medium' => '300x225#',
				'small' => '48x48#'
			],
			'url' => '/assets/:attachment/:id/:style/:filename'
		]);

		parent::__construct($attributes);
	}

	/**
     * getPath functionaliy
	 * return path of photo
     * 
     * @return string
	 */
	public function getPath($style)
	{
		return $this->photo->url($style);
	}
}
