<?php

namespace Database\Seeders;

use App\Models\Recipe;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Recipe::create([
            'title' => 'Arroz con pollo',
            'description' => 'Delicioso arroz con pollo.',
            'user_id' => 1
        ]);

        Recipe::create([
            'title' => 'Sorrentinos con salsa blanca',
            'description' => 'Una de las mejores pastas rellenas.',
            'user_id' => 2
        ]);

        Recipe::create([
            'title' => 'Pizza de mozzarella',
            'description' => 'Fácil y rápida.',
            'user_id' => 3
        ]);

        Recipe::create([
            'title' => 'Empanadas de humita',
            'description' => 'Muy rica variante del clásico platillo.',
            'user_id' => 4
        ]);

        Recipe::create([
            'title' => 'Ensalada César',
            'description' => 'Fresca y fácil de preparar.',
            'user_id' => 5
        ]);

        Recipe::create([
            'title' => 'Bombas de papa con arroz',
            'description' => 'Enésimo plato que se puede hacer con papas.',
            'user_id' => 6
        ]);

        Recipe::create([
            'title' => 'Hamburguesas de pollo',
            'description' => 'Para compartir con amigos.',
            'user_id' => 7
        ]);

        Recipe::create([
            'title' => 'Canelones con salsa bolognesa',
            'description' => 'Estupenda pasta rellena.',
            'user_id' => 5
        ]);

        Recipe::create([
            'title' => 'Burritos de pollo y queso',
            'description' => 'Exquisitos y frescos.',
            'user_id' => 6
        ]);

        Recipe::create([
            'title' => 'Sushi de salmón',
            'description' => 'Clásico japonés.',
            'user_id' => 7
        ]);

        Recipe::create([
            'title' => 'Milanesas de carne con puré de papa',
            'description' => 'Un clásico argentino acompañado de puré cremoso.',
            'user_id' => 2
        ]);

        Recipe::create([
            'title' => 'Tarta de espinaca y queso',
            'description' => 'Ideal para una comida ligera y nutritiva.',
            'user_id' => 3
        ]);

        Recipe::create([
            'title' => 'Paella de mariscos',
            'description' => 'Arroz con camarones, mejillones y calamares.',
            'user_id' => 4
        ]);

        Recipe::create([
            'title' => 'Ensalada de lentejas',
            'description' => 'Refrescante mezcla de lentejas con tomate, cebolla y pimiento.',
            'user_id' => 1
        ]);

        Recipe::create([
            'title' => 'Cazuela de pollo con verduras',
            'description' => 'Pollo guisado con zanahoria, papa y zapallo.',
            'user_id' => 6
        ]);

        Recipe::create([
            'title' => 'Pizza de champiñones y queso parmesano',
            'description' => 'Perfecta combinación de hongos y queso.',
            'user_id' => 7
        ]);

        Recipe::create([
            'title' => 'Pollo al curry con arroz',
            'description' => 'Un plato especiado con pollo, arroz y leche de coco.',
            'user_id' => 5
        ]);

        Recipe::create([
            'title' => 'Sopa de verduras',
            'description' => 'Caldo con brócoli, zanahoria, zapallo y papa.',
            'user_id' => 2
        ]);

        Recipe::create([
            'title' => 'Ensalada de frutas',
            'description' => 'Refrescante combinación de manzana, banana, frutilla y naranja.',
            'user_id' => 4
        ]);

        Recipe::create([
            'title' => 'Brownies de chocolate con nueces',
            'description' => 'Un postre irresistible y húmedo.',
            'user_id' => 3
        ]);
    }
}
