<?php

namespace App\Models;

use Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use SEO;

class Announcement extends Model
{

    use Sluggable;

    protected $fillable = ['author_id', 'corrector_id', 'role_id', 'begin', 'end', 'title', 'content', 'publish', 'slug'];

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
     *
     * Definition author relationship
     * @return profile object
     */
    public function author()
    {
        return $this->belongsTo(Profile::class, 'author_id');
    }

    /**
     *
     * Definition corrector relationship
     * @return profile object
     */
    public function corrector()
    {
        return $this->belongsTo(Profile::class, 'corrector_id');
    }

    /**
     * Function for popymorphic model
     *
     * @return photo object
     */
    public function photo()
    {
        return $this->MorphOne(Photo::class, 'photohas');
    }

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
     * Function for has many model
     *
     * @return object
     */
    public function links()
    {
        return $this->hasMany(Link::class);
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
           self::createAnnouncementArchive($model);
        });
    }

    /**
     * Function for create archive after announcement created
     *
     * @param news object
     * @return void
     */
    private static function createAnnouncementArchive($model)
    {
        //Get the year format
        $year   = $model->created_at->format('Y');
        //Get the month format
        $month  = $model->created_at->format('m');
        //Create the date format
        $date   = $model->created_at->format('Y-m').'-01';

        //Finding year in the archive
        $yearArchive = Archive::where('year', $year)->where('archivehas_type', 'Announcement')->get();

        if ( $yearArchive->isEmpty() )
        {
            //Create year archive
            $newYearArchive = Archive::create( [ 'archivehas_id' => 0, 'archivehas_type' => 'Announcement', 'year' => $year ] );
        }
        else
        {
            //Get year archive
            $newYearArchive = $yearArchive->first();
        }

        //Finding year month in the archive
        $yearMontharchive = Archive::whereYear('date', $year)->whereMonth('date', $month)->where('archivehas_type', 'Announcement')->get();

        if ( $yearMontharchive->isEmpty() ) {
            //Create year month archive
            $newYearMonthArchive    = Archive::create( [ 'archivehas_id' => 0, 'archivehas_type' => 'Announcement', 'parent_id' => $newYearArchive->id, 'date' => $date ] );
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
     *
     * Get auhtor name
     * @return fullname
     */
    public function authorName()
    {
        return $this->author->full_name;
    }

    /**
     *
     * Get corrector name
     * @return fullname
     */
    public function correctorName()
    {
        return ($this->corrector == null) ? '-' : $this->corrector->full_name;
    }

    /**
     *
     * Get begin date
     * @return date format
     */
    public function beginDate()
    {
        return Carbon::parse($this->begin)->format('d/m/Y');
    }

    /**
     *
     * Get end date
     *
     * @return date format
     */
    public function endDate()
    {
        return Carbon::parse($this->end)->format('d/m/Y');
    }

    /**
     *
     * Get day number
     *
     * @return date format
     */
    public function dayNumber()
    {
        return Carbon::parse($this->created_at)->format('d');
    }

    /**
     *
     * Get month name
     *
     * @return date format
     */
    public function monthName()
    {
        return Carbon::parse($this->created_at)->format('M');
    }

    /**
     *
     * add function (create)
     *
     * @param params htpp request
     * @return announcement object
     */
    public static function add($params)
    {
        $date           = self::dateFormat($params);
        $params         = array_merge($params, [ 'author_id' => Auth::user()->profile->id, 'begin' => $date[0], 'end' => $date[1] ]);
        //check existing photo
        $hasUpload      = array_has($params, 'photo');
        //check existing link
        $hasLink        = array_has($params, 'link');

        $stage          = Stage::whereStatus('active')->first();
        $params        += ['stage_id' => $stage->id];

        $announcement   = self::create($params);

        //creating short URL
        $short = new Short([
            'url' => route('publish.pengumuman.kegiatan.show', $announcement->slug),
            'code' => str_random(5)
        ]);
        $announcement->short()->save($short);

        if($hasUpload)
        {
            $photo = new Photo($params);
            $announcement->photo()->save($photo);
        }

        if($hasLink)
        {
            $links = $params['link'];

            foreach ($links as $key => $link) {
                $announcement->links()->create($link);
            }

        }

        return $announcement;
    }

    /**
     *
     * edit function (update)
     *
     * @param params htpp request
     * @return true/false
     */
    public function edit($params)
    {
        $date   = self::dateFormat($params);
        $params = array_merge($params, [ 'author_id' => Auth::user()->profile->id, 'begin' => $date[0], 'end' => $date[1] ]);

        $this->update($params);

        //check existing photo
        $hasUpload	    = array_has($params, 'photo');
        //check existing link
        $hasLink        = array_has($params, 'link');

        $hasPhoto	    = $this->photo;

        if ($hasPhoto && $hasUpload)
        {
			$announcement = $this->updateAnnouncementWithPhoto($params);
        }
        elseif ($hasUpload)
        {
			$announcement = $this->updateAnnouncementWithNewPhoto($params);
        }

        if($hasLink)
        {
            $links = $params['link'];
            $this->links()->delete();

            $this->links()->createMany($links);
        }

        return $this;
    }

    /**
     * Update announcement with old photo
     *
     * @param http request
     * @return announcement object
     */
    public function updateAnnouncementWithPhoto($params)
    {
        $this->photo->delete();

        $photo = new Photo($params);

		return $this->photo()->save($photo);
    }

    /**
     * Update announcement with new photo
     *
     * @param http request
     * @return announcement object
     */
    public function updateAnnouncementWithNewPhoto($params)
    {
        $photo = new Photo($params);

		return $this->photo()->save($photo);
    }

    /**
     *
     * create date db format
     *
     * @param params htpp request
     * @return array date
     */
    public static function dateFormat($params)
    {
        $begin  = Carbon::createFromFormat('d/m/Y', $params['begin'])->format('Y/m/d');
        $end    = Carbon::createFromFormat('d/m/Y', $params['end'])->format('Y/m/d');

        return [$begin, $end];
    }

    /**
     * Publish the announcement with current user login
     *
     * @param checkbox value
     * @return corrector name
     */
    public static function publishNow($params)
    {
        $checkbox       = $params['checked'];
        $publish        = ($checkbox == 'true') ? 1 : 0;
        $announcement   = self::findOrfail($params['id']);
        $announcement->update(['publish' => $publish, 'corrector_id' => Auth::user()->profile->id]);

        return $announcement->publishStatus();
    }

    /**
     * Set the year and month tu session
     *
     * @return [month, year]
     */
    public static function getYearMonth()
    {
        if( blank(Session::get('yearMonthAnnouncement')) )
        {
            $month  = Carbon::now()->month;
            $year   = Carbon::now()->year;
        }
        else
        {
            $yearMonth = Session::get('yearMonthAnnouncement');
            $month  = $yearMonth['month'];
            $year   = $yearMonth['year'];
        }

        return array($month, $year);
    }

    /**
     * Find the announcement with year, month filtered
     *
     * @param http request
     * @return announcement object
     */
    public static function findArchive($params){
        $curentMonth    = $params['month'];
        $curentYear     = $params['year'];
        Session::put('yearMonthAnnouncement', array('year' => $curentYear, 'month' => $curentMonth) );

        return self::whereYear('created_at', '=', $curentYear)
                    ->whereMonth('created_at', '=', $curentMonth)
                    ->orderBy('created_at', 'DESC')->get();
    }

    /**
     * Get photo path
     *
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
                    $path = "/images/web/blog/no_image_small.jpg";
                    break;
                case 'medium':
                    $path = "/images/web/blog/no_image_medium.jpg";
                    break;
                case 'large':
                    $path = "/images/web/blog/no_image_large.jpg";
                    break;
                default:
                    $path = "/images/web/blog/no_image_medium.jpg";
                    break;
            }
		}

		return $path;
    }

    /**
     * Get 3 record with current announcement order
     *
     * @return announcement object
     */
    public static function findLatest()
    {
        $curentYear     = Carbon::now()->year;

        return self::whereYear('created_at', '=', $curentYear)
                    ->orderBy('created_at', 'DESC')
                    ->limit(2)
                    ->get();
    }

    /**
     * Get abbreviate day name
     *
     * @return day name
     */
    public function abbreviateDayName()
    {
        return $this->created_at->format('d');
    }

    /**
     * Get abbreviate month name
     *
     * @return day month
     */
    public function abbreviateMonthName()
    {
        return $this->created_at->format('M');
    }

    /**
     * Get truncate content
     *
     * @return content
     */
    public function truncateContent(){
        return str_limit(strip_tags($this->content), 180, ' ...');
    }

    /**
     * Find all announcement for public
     *
     * @return announcement object
     */
    public static function findPublic()
    {
        $curentYear = Carbon::now()->year;

        return self::whereYear('created_at', '=', $curentYear)->where('publish', '=', 1)->orderBy('id', 'DESC')->paginate(5);
    }

    /**
     * Find all announcement for Home
     *
     * @return announcement object
     */
    public static function findHome()
    {
        $curentYear = Carbon::now()->year;

        return self::whereYear('created_at', '=', $curentYear)->where('publish', '=', 1)->orderBy('id', 'ASC')->limit(5)->get();
    }

    /**
     * Find announcement with slug param
     *
     * @param slug
     * @return announcement object
     */
    public static function findSlug($slug)
    {
        $annount = self::where([ ['slug', '=', $slug], ['publish', '=', 1] ])->first();

        if ($annount)
        {
            return $annount;
        }
        else
        {
            abort(404);
        }
    }

    /**
     * Find archive for announcement
     *
     * @return archive object
     */
    public static function findYearArchive()
    {
        $archive = Archive::where('parent_id', null)->where('archivehas_type', 'Announcement')->orderBy('year', 'DESC')->get();

        return $archive;
    }

    /**
     * Find public archive for announcements
     *
     * @return announcements object
     */
    public static function findPublicArchive($year)
    {
        return self::whereYear('created_at', $year)->where('publish', '=', 1)->orderBy('created_at', 'DESC')->paginate(5);
    }

    /**
     * Checking publish value
     *
     * @return publish value
     */
    public function isPublished()
    {
        return ($this->publish == 1) ? true : false;
    }

    /**
     * Get publish status
     *
     * @return publish status
     */
    public function publishStatus()
    {
        if ( $this->publish == 0 )
        {
            $status = "Belum";
        } else
        {
            $status = "Sudah";
        }

        return $status;
    }

    /**
     * Get label color
     *
     * @return label color
     */
    public function labelColor()
    {
        if ( $this->publish == 1 )
        {
            $status = "success";
        } else
        {
            $status = "danger";
        }

        return $status;
    }

    /**
     * Geting photo title
     *
     * @return photo title
     */
    public function photoTitle()
    {
        return ($this->photo) ? $this->photo->photo_title : "";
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

    /**
     * viewHumanNumber functionaliy
     * get human number
     *
     * @return number
     */
    public function viewHumanNumber(){

        $num = $this->getViews();

        if($num>1000) {

              $x = round($num);
              $x_number_format = number_format($x);
              $x_array = explode(',', $x_number_format);
              $x_parts = array('k', 'm', 'b', 't');
              $x_count_parts = count($x_array) - 1;
              $x_display = $x;
              $x_display = $x_array[0] . ((int) $x_array[1][0] !== 0 ? '.' . $x_array[1][0] : '');
              $x_display .= $x_parts[$x_count_parts - 1];

              return $x_display;

        }

        return $num;
    }

    /**
     * viewNumberFormat functionaliy
     * get indonesian number format
     *
     * @return number
     */
    public function viewNumberFormat(){
        return number_format($this->getViews(), 0, ',', '.');
    }
}
