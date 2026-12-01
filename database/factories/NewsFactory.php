<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\News;
use Faker\Generator as Faker;

$factory->define(News::class, function (Faker $faker) {
    return [
        'author_id' => $faker->numberBetween(1, 2),
        'corrector_id' => $faker->numberBetween(1, 2),
        'title' => $faker->sentence,
        'content' => $faker->paragraphs(10, true),
        'created_at' => $faker->dateTimeBetween("2017-01-01 02:00:49", "2019-02-01 02:00:49", null)
    ];
});
