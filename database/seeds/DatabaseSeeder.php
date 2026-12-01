<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // factory('App\Models\News', 432)->create()->each(function($news) {
        //     $faker  = \Faker\Factory::create();
        //     $tags   = $faker->randomElements(['guru', 'pelajaran', 'siswa'], 2);
        //     $news->tag( $tags );
        // });

        factory('App\Models\Announcement', 432)->create();

        $this->call(RolesTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(NewsTableSeeder::class);
    }
}
