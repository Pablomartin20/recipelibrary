<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class IngredientRecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ingredient_recipe')->insert([
            // Receta 1: Arroz con pollo
            ['recipe_id' => 1, 'ingredient_id' => 50], // Pollo
            ['recipe_id' => 1, 'ingredient_id' => 24], // Papa
            ['recipe_id' => 1, 'ingredient_id' => 25], // Zanahoria
            ['recipe_id' => 1, 'ingredient_id' => 35], // Arroz
            ['recipe_id' => 1, 'ingredient_id' => 64], // Sal
            ['recipe_id' => 1, 'ingredient_id' => 70], // Pimentón

            // Receta 2: Sorrentinos de jamón y queso con salsa blanca
            ['recipe_id' => 2, 'ingredient_id' => 36], // Harina de trigo
            ['recipe_id' => 2, 'ingredient_id' => 60], // Agua
            ['recipe_id' => 2, 'ingredient_id' => 22], // Cebolla
            ['recipe_id' => 2, 'ingredient_id' => 7],  // Queso mozzarella
            ['recipe_id' => 2, 'ingredient_id' => 52], // Cerdo
            ['recipe_id' => 2, 'ingredient_id' => 55], // Huevo
            ['recipe_id' => 2, 'ingredient_id' => 1],  // Aceite de oliva

            // Receta 3: Pizza de mozzarella
            ['recipe_id' => 3, 'ingredient_id' => 22], // Cebolla
            ['recipe_id' => 3, 'ingredient_id' => 37], // Masa de pizza
            ['recipe_id' => 3, 'ingredient_id' => 7],  // Queso mozzarella
            ['recipe_id' => 3, 'ingredient_id' => 21], // Tomate
            ['recipe_id' => 3, 'ingredient_id' => 66], // Orégano

            // Receta 4: Empanadas de humita
            ['recipe_id' => 4, 'ingredient_id' => 22], // Cebolla
            ['recipe_id' => 4, 'ingredient_id' => 9],  // Crema de leche
            ['recipe_id' => 4, 'ingredient_id' => 36], // Harina de trigo
            ['recipe_id' => 4, 'ingredient_id' => 64], // Sal
            ['recipe_id' => 4, 'ingredient_id' => 65], // Pimienta
            ['recipe_id' => 4, 'ingredient_id' => 55], // Huevo
            ['recipe_id' => 4, 'ingredient_id' => 7],  // Queso mozzarella
            ['recipe_id' => 4, 'ingredient_id' => 6],  // Leche

            // Receta 5: Ensalada César
            ['recipe_id' => 5, 'ingredient_id' => 21], // Tomate
            ['recipe_id' => 5, 'ingredient_id' => 20], // Lechuga
            ['recipe_id' => 5, 'ingredient_id' => 1],  // Aceite de oliva
            ['recipe_id' => 5, 'ingredient_id' => 29], // Manzana
            ['recipe_id' => 5, 'ingredient_id' => 11], // Queso parmesano
            ['recipe_id' => 5, 'ingredient_id' => 39], // Pan

            // Receta 6: Bombas de papa con arroz
            ['recipe_id' => 6, 'ingredient_id' => 24], // Papa
            ['recipe_id' => 6, 'ingredient_id' => 35], // Arroz
            ['recipe_id' => 6, 'ingredient_id' => 51], // Carne de res
            ['recipe_id' => 6, 'ingredient_id' => 64], // Sal
            ['recipe_id' => 6, 'ingredient_id' => 67], // Comino
            ['recipe_id' => 6, 'ingredient_id' => 7],  // Queso mozzarella

            // Receta 7: Hamburguesas de pollo
            ['recipe_id' => 7, 'ingredient_id' => 50], // Pollo
            ['recipe_id' => 7, 'ingredient_id' => 39], // Pan
            ['recipe_id' => 7, 'ingredient_id' => 7],  // Queso mozzarella
            ['recipe_id' => 7, 'ingredient_id' => 64], // Sal
            ['recipe_id' => 7, 'ingredient_id' => 4],  // Aceite de girasol

            // Receta 8: Canelones con salsa bolognesa
            ['recipe_id' => 8, 'ingredient_id' => 36], // Harina de trigo
            ['recipe_id' => 8, 'ingredient_id' => 7],  // Queso mozzarella
            ['recipe_id' => 8, 'ingredient_id' => 21], // Tomate
            ['recipe_id' => 8, 'ingredient_id' => 60], // Agua
            ['recipe_id' => 8, 'ingredient_id' => 64], // Sal
            ['recipe_id' => 8, 'ingredient_id' => 25], // Zanahoria
            ['recipe_id' => 8, 'ingredient_id' => 22], // Cebolla
            ['recipe_id' => 8, 'ingredient_id' => 51], // Carne de res
            ['recipe_id' => 8, 'ingredient_id' => 56], // Vino tinto

            // Receta 9: Burritos de pollo, verduras y queso
            ['recipe_id' => 9, 'ingredient_id' => 50], // Pollo
            ['recipe_id' => 9, 'ingredient_id' => 7],  // Queso mozzarella
            ['recipe_id' => 9, 'ingredient_id' => 38], // Tortilla de harina
            ['recipe_id' => 9, 'ingredient_id' => 20], // Lechuga
            ['recipe_id' => 9, 'ingredient_id' => 21], // Tomate
            ['recipe_id' => 9, 'ingredient_id' => 25], // Zanahoria

            // Receta 10: Sushi de salmón
            ['recipe_id' => 10, 'ingredient_id' => 42], // Salmón
            ['recipe_id' => 10, 'ingredient_id' => 35], // Arroz
            ['recipe_id' => 10, 'ingredient_id' => 1],  // Aceite de oliva

            // Receta 11: Milanesas de carne con puré de papa
            ['recipe_id' => 11, 'ingredient_id' => 1], // Aceite de oliva
            ['recipe_id' => 11, 'ingredient_id' => 2],  // Manteca
            ['recipe_id' => 11, 'ingredient_id' => 24], // Papa
            ['recipe_id' => 11, 'ingredient_id' => 51], // Carne de res

            // Receta 12: Tarta de espinaca y queso
            ['recipe_id' => 12, 'ingredient_id' => 28], // Espinaca
            ['recipe_id' => 12, 'ingredient_id' => 7],  // Queso mozzarella
            ['recipe_id' => 12, 'ingredient_id' => 36], // Harina de trigo
            ['recipe_id' => 12, 'ingredient_id' => 5],  // Grasa vacuna
            ['recipe_id' => 12, 'ingredient_id' => 60], // Agua

            // Receta 13: Paella de mariscos
            ['recipe_id' => 13, 'ingredient_id' => 35], // Arroz
            ['recipe_id' => 13, 'ingredient_id' => 46], // Camarón
            ['recipe_id' => 13, 'ingredient_id' => 47], // Mejillones
            ['recipe_id' => 13, 'ingredient_id' => 48], // Calamares
            ['recipe_id' => 13, 'ingredient_id' => 60], // Agua
            ['recipe_id' => 13, 'ingredient_id' => 21], // Tomate
            ['recipe_id' => 13, 'ingredient_id' => 22], // Cebolla
            ['recipe_id' => 13, 'ingredient_id' => 70], // Pimentón

            // Receta 14: Ensalada de lentejas
            ['recipe_id' => 14, 'ingredient_id' => 14], // Lentejas
            ['recipe_id' => 14, 'ingredient_id' => 21], // Tomate
            ['recipe_id' => 14, 'ingredient_id' => 22], // Cebolla
            ['recipe_id' => 14, 'ingredient_id' => 23], // Pimiento
            ['recipe_id' => 14, 'ingredient_id' => 31], // Limón

            // Receta 15: Cazuela de pollo con verduras
            ['recipe_id' => 15, 'ingredient_id' => 50], // Pollo
            ['recipe_id' => 15, 'ingredient_id' => 25], // Zanahoria
            ['recipe_id' => 15, 'ingredient_id' => 24], // Papa
            ['recipe_id' => 15, 'ingredient_id' => 22], // Cebolla
            ['recipe_id' => 15, 'ingredient_id' => 32], // Zapallo
            ['recipe_id' => 15, 'ingredient_id' => 60], // Agua

            // Receta 16: Pizza de champiñones y queso parmesano
            ['recipe_id' => 16, 'ingredient_id' => 17], // Champiñones
            ['recipe_id' => 16, 'ingredient_id' => 11],  // Queso parmesano
            ['recipe_id' => 16, 'ingredient_id' => 37], // Masa de pizza
            ['recipe_id' => 16, 'ingredient_id' => 22], // Cebolla
            ['recipe_id' => 16, 'ingredient_id' => 66], // Orégano

            // Receta 17: Pollo al curry con arroz
            ['recipe_id' => 17, 'ingredient_id' => 50], // Pollo
            ['recipe_id' => 17, 'ingredient_id' => 35], // Arroz
            ['recipe_id' => 17, 'ingredient_id' => 9],  // Crema de leche
            ['recipe_id' => 17, 'ingredient_id' => 71], // Curry en polvo

            // Receta 18: Sopa de verduras
            ['recipe_id' => 18, 'ingredient_id' => 26], // Brócoli
            ['recipe_id' => 18, 'ingredient_id' => 25], // Zanahoria
            ['recipe_id' => 18, 'ingredient_id' => 27], // Zapallo
            ['recipe_id' => 18, 'ingredient_id' => 24], // Papa
            ['recipe_id' => 18, 'ingredient_id' => 60], // Agua

            // Receta 19: Ensalada de frutas
            ['recipe_id' => 19, 'ingredient_id' => 29], // Manzana
            ['recipe_id' => 19, 'ingredient_id' => 31], // Limón
            ['recipe_id' => 19, 'ingredient_id' => 32], // Pera
            ['recipe_id' => 19, 'ingredient_id' => 30], // Banana
            ['recipe_id' => 19, 'ingredient_id' => 33], // Frutilla
            ['recipe_id' => 19, 'ingredient_id' => 34], // Naranja
            ['recipe_id' => 19, 'ingredient_id' => 61], // Jugo de naranja

            // Receta 20: Brownies de chocolate con nueces
            ['recipe_id' => 20, 'ingredient_id' => 72], // Chocolate
            ['recipe_id' => 20, 'ingredient_id' => 73], // Nuez
            ['recipe_id' => 20, 'ingredient_id' => 36], // Harina de trigo
            ['recipe_id' => 20, 'ingredient_id' => 2],  // Manteca
            ['recipe_id' => 20, 'ingredient_id' => 55],  // Huevo
        ]);
    }
}
