<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class FavoriteRecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('favorite_recipes')->insert([
            // Usuario 1
            ['user_id' => 1, 'recipe_id' => 4],
            ['user_id' => 1, 'recipe_id' => 7],
            ['user_id' => 1, 'recipe_id' => 2],

            // Usuario 2
            ['user_id' => 2, 'recipe_id' => 1],
            ['user_id' => 2, 'recipe_id' => 5],

            // Usuario 3
            ['user_id' => 3, 'recipe_id' => 9],
            ['user_id' => 3, 'recipe_id' => 3],

            // Usuario 4
            ['user_id' => 4, 'recipe_id' => 8],
            ['user_id' => 4, 'recipe_id' => 2],

            // Usuario 5
            ['user_id' => 5, 'recipe_id' => 10],
            ['user_id' => 5, 'recipe_id' => 6],

            // Usuario 6
            ['user_id' => 6, 'recipe_id' => 1],
            ['user_id' => 6, 'recipe_id' => 5],
            ['user_id' => 6, 'recipe_id' => 9],

            // Usuario 7
            ['user_id' => 7, 'recipe_id' => 3],

            // Usuario 9
            ['user_id' => 9, 'recipe_id' => 1],
            ['user_id' => 9, 'recipe_id' => 3],
            ['user_id' => 9, 'recipe_id' => 5],

            // Usuario 12
            ['user_id' => 12, 'recipe_id' => 1],
            ['user_id' => 12, 'recipe_id' => 3],
            ['user_id' => 12, 'recipe_id' => 5],
            ['user_id' => 12, 'recipe_id' => 6],
            ['user_id' => 12, 'recipe_id' => 7],
            ['user_id' => 12, 'recipe_id' => 9],
        ]);
    }
}
