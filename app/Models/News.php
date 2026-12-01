<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Conner\Tagging\Taggable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Arr;
use Nicolaslopezj\Searchable\SearchableTrait;
use Illuminate\Support\Str;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use CyrildeWit\EloquentViewable\Contracts\Viewable;
use SEO;
use \Conner\Tagging\Model\Tag;

class News extends Model implements Viewable
{
    use Sluggable;
    use Taggable;
    use SearchableTrait;
    use InteractsWithViews;

    protected $fillable = [
        'author_id',
        'corrector_id',
        'title',
        'content',
        'publish',
        'slug',
        'created_at'
    ];

    /**
     * Return the sluggable configuration array for this model.
     *
     * @return array
     */
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    /**
     * Searchable rules.
     *
     * @var array
     */
    protected $searchable = [
        /**
         * Columns and their priority in search results.
         * Columns with higher values are more important.
         * Columns with equal values have equal importance.
         *
         * @var array
         */
        'columns' => [
            'news.title' => 10,
        ]
    ];

    /**
     * Function for archive relationship
     *
     * @return archive object
     */
    public function archive()
    {
        return $this->MorphOne(Archive::class, 'archivehas');
    }

    /**
     *
     * Definition author relationship
     * @return profile object
     */
    public function author()
    {
        return $this->belongsTo(Profile::class, 'author_id');
    }

    /**
     * corrector functionality
     * Definition corrector relationship
     *
     * @return profile object
     */
    public function corrector()
    {
        return $this->belongsTo(Profile::class, 'corrector_id');
    }

    /**
     * photo functionality
     * Definition for popymorphic relationship
     *
     * @return photo object
     */
    public function photo()
    {
        return $this->MorphOne(Photo::class, 'photohas');
    }

    /**
     * Function for popymorphic relationship
     *
     */
    public function short()
    {
        return $this->MorphOne(Short::class, 'shorthas');
    }

    /**
     * Boot function
     *
     */
    public static function boot()
    {
        parent::boot();

        self::created(function($model)
        {
           self::createNewsArchive($model);
        });
    }

    /**
     * Function for create archive after news created
     *
     * @param news object
     * @return void
     */
    private static function createNewsArchive($model)
    {
        //Get the year format
        $year   = $model->created_at->format('Y');
        //Get the month format
        $month  = $model->created_at->format('m');
        //Create the date format
        $date   = $model->created_at->format('Y-m').'-01';

        //Finding year in the archive
        $yearArchive = Archive::where('year', $year)->where('archivehas_type', 'News')->get();

        if ( $yearArchive->isEmpty() )
        {
            //Create year archive
            $newYearArchive = Archive::create( [ 'archivehas_id' => 0, 'archivehas_type' => 'News', 'year' => $year ] );
        }
        else
        {
            //Get year archive
            $newYearArchive = $yearArchive->first();
        }

        //Finding year month in the archive
        $yearMontharchive = Archive::whereYear('date', $year)->whereMonth('date', $month)->where('archivehas_type', 'News')->get();

        if ( $yearMontharchive->isEmpty() ) {
            //Create year month archive
            $newYearMonthArchive    = Archive::create( [ 'archivehas_id' => 0, 'archivehas_type' => 'News', 'parent_id' => $newYearArchive->id, 'date' => $date ] );
        }
        else
        {
            //Get the year month archive
            $newYearMonthArchive = $yearMontharchive->first();
        }

        $currentArchive = new Archive( [ 'parent_id' => $newYearMonthArchive->id, 'date' => $date ] );
        $model->archive()->save($currentArchive);
    }

    /**
     * authorName functionality
     * Get auhtor name
     *
     * @return text
     */
    public function authorName()
    {
        return $this->author->full_name;
    }

    /**
     * correctorName functionality
     * Get corrector name
     *
     * @return text
     */
    public function correctorName()
    {
        return ($this->corrector == null) ? '-' : $this->corrector->full_name;
    }

    /**
     * createdDate functionality
     * Indonesian formated date
     * format d/m/Y
     *
     * @return date
     */
    public function createdDate()
    {
        return \Carbon\Carbon::parse($this->created_at)->format('d/m/Y');
    }

    /**
     * labelColor functionality
     * Get label color
     *
     * @return text
     */
    public function labelColor()
    {
        return ( $this->publish == 1 ) ? "success" : "danger";
    }

    /**
     * publishStatus functionaltiy
     * Get publish status
     *
     * @return text
     */
    public function publishStatus()
    {
        return ( $this->publish == 0 ) ? "Belum" : "Sudah";
    }

    /**
     * isPublished functionality
     * Checking publish value
     *
     * @return boolean
     */
    public function isPublished()
    {
        return ($this->publish == 1) ? true : false;
    }

    /**
     * publishNow
     * Publish the news with current user login
     *
     * @param checkbox value
     * @return corrector name
     */
    public static function publishNow($params)
    {
        $params     = $params->all();
        $checkbox   = $params['checked'];
        $publish    = ($checkbox == 'true') ? 1 : 0;
        $news       = self::findOrfail($params['id']);
        $news->update(['publish' => $publish, 'corrector_id' => Auth::user()->profile->id]);

        return $news->publishStatus();
    }

    /**
     * existTags functionality
     * find existing taggable
     *
     * @return array
     */
    public static function existTags()
    {
        return self::existingTags()->pluck('name');
    }

    /**
     * Create new record
     *
     * @param http request
     * @return news object
     */
    public static function add($params)
    {
        $params     = $params->all();
        $params     = array_merge($params, ['author_id' => Auth::user()->profile->id]);

        //check existing photo
		$hasUpload  = Arr::has($params, 'photo');

        $photo      = new Photo($params);
        $news       = self::create($params);

        //creating short URL
        $short = new Short([
            'url' => route('site.news.show', $news->slug),
            'code' => Str::random(5)
        ]);
        $news->short()->save($short);

        if($hasUpload)
        {
            $news->photo()->save($photo);
        }

        //add tag
        $news->addTag($params);

        return $news;
    }

    /**
     * addTag functionality
     * adding new tag
     *
     * @param http request
     * @return void
     */
    public function addTag($params)
    {
        $this->tag(explode(',', $params['tags']));
    }

    /**
     * syncTag functionality
     * sync tangging
     *
     * @param http request
     * @return void
     */
    public function syncTag($params)
    {
        $this->retag(explode(',', $params['tags']));
    }

    /**
     * currentTag functionality
     * finding current tag name
     *
     * @return string
     */
    public function currentTag()
    {
        return rtrim(implode(',', $this->tagNames()), ',');
    }

   /**
     * edit functionality
     * Update news with photo
     *
     * @param http request
     * @return news object
     */
    public function edit($params)
    {
        $params = $params->all();
        $params = array_merge($params, ['author_id' => Auth::user()->profile->id]);

        //check existing photo
		$hasUpload	= Arr::has($params, 'photo');
        $hasPhoto	= $this->photo;

        if ($hasPhoto && $hasUpload)
        {
			$news = $this->updateNewsWithPhoto($params);
        }
        elseif ($hasUpload)
        {
			$news = $this->updateNewsWithNewPhoto($params);
        }
        else
        {
			$news = $this->updateNewsOnly($params);
        }

        //sync tangging
        $this->syncTag($params);

        return $news;
    }

    /**
     * updateNewsWithPhoto functionality
     * Update news with old photo
     *
     * @param http request
     * @return news object
     */
    public function updateNewsWithPhoto($params)
    {
        $this->photo()->delete();

        $photo = new Photo($params);
        $this->update($params);

		return $this->photo()->save($photo);
    }

    /**
     * updateNewsWithNewPhoto functionality
     * Update news with new photo
     *
     * @param http request
     * @return news object
     */
    public function updateNewsWithNewPhoto($params)
    {
        $photo = new Photo($params);
		$this->update($params);

		return $this->photo()->save($photo);
    }

    /**
     * updateNewsOnly functionality
     * Update news only without photo
     *
     * @param http request
     * @return news object
     */
    public function updateNewsOnly($params)
    {
        return $this->update($params);
    }

    /**
     * photoPath functionality
     * Get photo path
     * @param style
     * @return url photo path
     */
    public function photoPath($style)
    {
        if ($this->photo)
        {
			$path = $this->photo->getPath($style);
		} else {
            switch ($style)
            {
                case 'small':
                    $path = "/images/front/site/blog/no_image_small.jpg";
                    break;
                case 'medium':
                    $path = "/images/front/site/blog/no_image_medium.jpg";
                    break;
                case 'large':
                    $path = "/images/front/site/blog/no_image_large.jpg";
                    break;
                default:
                    $path = "/images/front/site/blog/no_image_medium.jpg";
                    break;
            }
        }

        return $path;
    }

    /**
     * photoTitle functionality
     * Geting photo title
     *
     * @return photo title
     */
    public function photoTitle()
    {
        return ($this->photo) ? $this->photo->photo_title : "";
    }

    public static function findThreeLatest()
    {
        return self::wherePublish(1)->orderBy('created_at', 'desc')->take(3)->get();
    }

    public function publishDate()
    {
        return Carbon::parse($this->created_at)->format('d/m/Y');
    }

    /**
     * Get truncate content
     *
     * @return content
     */
    public function truncateContent()
    {
        return Str::limit(strip_tags($this->content), 150, ' ...');
    }

    /**
     * Find announcement with slug param
     *
     * @param slug
     * @return announcement object
     */
    public static function findSlug($slug)
    {
        $news = self::where([ ['slug', '=', $slug], ['publish', '=', 1] ])->first();

        if ($news)
        {
            return $news;
        }
        else
        {
            abort(404);
        }
    }

    public function showTags()
    {
        return implode(", ", $this->tagNames());
    }

    public static function findByViews()
    {
        return self::orderByViews()->limit(3)->get();
    }

    /**
     * setSEO functionaliy
     * set SEO page
     *
     * @return void
     */
    public function setSEO()
    {
        SEO::setTitle( $this->title );
        SEO::setDescription( $this->truncateContent() );
        SEO::opengraph()->addProperty('type', 'articles');
    }

    public static function hasTaged()
    {
        return Tag::where([['count', '>', 0]])->get();
    }

    /**
     * Find archive for news
     *
     * @return archive object
     */
    public static function findYearArchive()
    {
        $archive = Archive::where('parent_id', null)->where('archivehas_type', 'News')->orderBy('year', 'DESC')->get();

        return $archive;
    }

    /**
     * Find public archive for announcements
     *
     * @return announcements object
     */
    public static function findArchiveByYear($year)
    {
        return self::whereYear('created_at', $year)->wherePublish(1)->orderBy('created_at', 'DESC')->paginate(5);
    }

    public static function findByTag($tag)
    {
        return self::wherePublish(1)->withAllTags([$tag])->paginate(5);
    }

    public static function findNewest()
    {
        return self::wherePublish(1)->orderBy('created_at', 'desc')->paginate(5);
    }

    public static function findNewestAdmin()
    {
        return self::orderBy('created_at', 'DESC')->paginate(15);
    }
}
