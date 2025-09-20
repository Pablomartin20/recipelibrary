<?php

namespace Database\Seeders;

use App\Models\IngredientType;
use Illuminate\Database\Seeder;

class IngredientTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        IngredientType::create([
            'name' => 'Aceites y grasas'
        ]);

        IngredientType::create([
            'name' => 'Lácteos'
        ]);

        IngredientType::create([
            'name' => 'Legumbres'
        ]);

        IngredientType::create([
            'name' => 'Setas y hongos'
        ]);

        IngredientType::create([
            'name' => 'Verduras'
        ]);

        IngredientType::create([
            'name' => 'Frutas'
        ]);

        IngredientType::create([
            'name' => 'Cereales, harinas y masas'
        ]);

        IngredientType::create([
            'name' => 'Pescado'
        ]);

        IngredientType::create([
            'name' => 'Marisco'
        ]);

        IngredientType::create([
            'name' => 'Carnes y proteínas'
        ]);

        IngredientType::create([
            'name' => 'Bebidas alcohólicas'
        ]);

        IngredientType::create([
            'name' => 'Bebidas no alcohólicas'
        ]);

        IngredientType::create([
            'name' => 'Especias'
        ]);

        IngredientType::create([
            'name' => 'Dulces'
        ]);

        IngredientType::create([
            'name' => 'Frutos secos'
        ]);
    }
}
