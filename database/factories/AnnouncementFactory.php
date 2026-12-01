<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Announcement;
use Faker\Generator as Faker;

$factory->define(Announcement::class, function (Faker $faker) {
    return [
        'author_id' => $faker->numberBetween(1, 2),
        'role_id' => $faker->numberBetween(1, 2),
        'begin' => $faker->date,
        'end' => $faker->date,
        'title' => $faker->sentence,
        'content' => $faker->paragraphs(10, true),
        'publish' => false,
        'created_at' => $faker->dateTimeBetween("2017-01-01 02:00:49", "2019-02-01 02:00:49", null)
    ];
});
