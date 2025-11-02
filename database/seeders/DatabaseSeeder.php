<?php

namespace Database\Seeders;

use App\Models\Blogpost;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        // Maak 5 tags aan met specifieke namen
        $tags = Tag::factory()->createMany([
            ['name' => 'Wandelen'],
            ['name' => 'Fietsen'],
            ['name' => 'Regenpakken'],
            ['name' => 'Regenbroeken'],
            ['name' => 'Regenjassen'],
        ]);

        // Maak 20 blogposts aan
        $blogposts = Blogpost::factory(20)->create();

        // Koppel elke blogpost aan 2 tags
        foreach ($blogposts as $index => $blogpost) {
            // Kies 2 verschillende tags willekeurig
            $randomTags = $tags->random(rand(2, 5));

            // Koppel deze tags aan de blogpost
            $blogpost->tags()->attach($randomTags->pluck('id'));
        }
    }
}
