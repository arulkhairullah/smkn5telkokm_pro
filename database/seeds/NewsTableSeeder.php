<?php

use Illuminate\Database\Seeder;
use App\Imports\Admin\NewsImport;

class NewsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Excel::import(new NewsImport, storage_path('app/public/files/smkn5telkombandaaceh_daftar_berita.xlsx'));
    }
}
