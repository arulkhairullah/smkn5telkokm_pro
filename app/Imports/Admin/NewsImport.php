<?php

namespace App\Imports\Admin;

use App\Models\News;
use App\Models\Short;
use App\Models\Photo;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Str;

class NewsImport implements ToModel
{
    private $number = 0;

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        if ($this->number != 0)
        {
            $this->createData($row);
        }
        else
        {
            $this->number = 1;
        }
    }

    public function createData($row)
    {
        $news = News::create([
            'author_id' => $row[1],
            'corrector_id' => $row[2],
            'title' => $row[3],
            'content' => $row[4],
            'publish' => 1,
            'created_at' => $row[5],
        ]);

        //creating short URL
        $short = new Short([
            'url' => route('site.news.show', $news->slug),
            'code' => Str::random(5)
        ]);
        $news->short()->save($short);

        //adding photo
        $file = new \Czim\FileHandling\Storage\File\SplFileInfoStorableFile();
        $file->setData(new \SplFileInfo(storage_path("app/public/files/newsphoto/".$row[7].".jpg")));
        $file->setMimeType('image/jpeg');

        $photo = New Photo();
        $photo->photohas_type   = 'App\Models\News';
        $photo->photohas_id     = $news->id;
        $photo->photo           = $file;
        $photo->save();

        echo "$row[7]";
        echo "\n";
        //adding tag
        $news->tag(explode(',', $row[6]));
    }
}
