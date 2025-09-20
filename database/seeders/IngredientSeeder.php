<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Aceites y grasas
        Ingredient::create(['name' => 'Aceite de oliva', 'ingredient_type_id' => 1]);
        Ingredient::create(['name' => 'Manteca', 'ingredient_type_id' => 1]);
        Ingredient::create(['name' => 'Margarina', 'ingredient_type_id' => 1]);
        Ingredient::create(['name' => 'Aceite de girasol', 'ingredient_type_id' => 1]);
        Ingredient::create(['name' => 'Grasa vacuna', 'ingredient_type_id' => 1]);

        // Lácteos
        Ingredient::create(['name' => 'Leche', 'ingredient_type_id' => 2]);
        Ingredient::create(['name' => 'Queso mozzarella', 'ingredient_type_id' => 2]);
        Ingredient::create(['name' => 'Manteca de leche', 'ingredient_type_id' => 2]);
        Ingredient::create(['name' => 'Crema de leche', 'ingredient_type_id' => 2]);
        Ingredient::create(['name' => 'Yogur natural', 'ingredient_type_id' => 2]);
        Ingredient::create(['name' => 'Queso parmesano', 'ingredient_type_id' => 2]);

        // Legumbres
        Ingredient::create(['name' => 'Porotos', 'ingredient_type_id' => 3]);
        Ingredient::create(['name' => 'Lentejas', 'ingredient_type_id' => 3]);
        Ingredient::create(['name' => 'Garbanzos', 'ingredient_type_id' => 3]);
        Ingredient::create(['name' => 'Arvejas', 'ingredient_type_id' => 3]);
        Ingredient::create(['name' => 'Habas', 'ingredient_type_id' => 3]);

        // Setas y hongos
        Ingredient::create(['name' => 'Champiñones', 'ingredient_type_id' => 4]);
        Ingredient::create(['name' => 'Hongos portobello', 'ingredient_type_id' => 4]);
        Ingredient::create(['name' => 'Shiitake', 'ingredient_type_id' => 4]);

        // Verduras
        Ingredient::create(['name' => 'Lechuga', 'ingredient_type_id' => 5]);
        Ingredient::create(['name' => 'Tomate', 'ingredient_type_id' => 5]);
        Ingredient::create(['name' => 'Cebolla', 'ingredient_type_id' => 5]);
        Ingredient::create(['name' => 'Pimiento', 'ingredient_type_id' => 5]);
        Ingredient::create(['name' => 'Papa', 'ingredient_type_id' => 5]);
        Ingredient::create(['name' => 'Zanahoria', 'ingredient_type_id' => 5]);
        Ingredient::create(['name' => 'Brócoli', 'ingredient_type_id' => 5]);
        Ingredient::create(['name' => 'Zapallo', 'ingredient_type_id' => 5]);
        Ingredient::create(['name' => 'Espinaca', 'ingredient_type_id' => 5]);

        // Frutas
        Ingredient::create(['name' => 'Manzana', 'ingredient_type_id' => 6]);
        Ingredient::create(['name' => 'Banana', 'ingredient_type_id' => 6]);
        Ingredient::create(['name' => 'Limón', 'ingredient_type_id' => 6]);
        Ingredient::create(['name' => 'Pera', 'ingredient_type_id' => 6]);
        Ingredient::create(['name' => 'Frutilla', 'ingredient_type_id' => 6]);
        Ingredient::create(['name' => 'Naranja', 'ingredient_type_id' => 6]);

        // Cereales, harinas y masas
        Ingredient::create(['name' => 'Arroz', 'ingredient_type_id' => 7]);
        Ingredient::create(['name' => 'Harina de trigo', 'ingredient_type_id' => 7]);
        Ingredient::create(['name' => 'Masa de pizza', 'ingredient_type_id' => 7]);
        Ingredient::create(['name' => 'Tortilla de harina', 'ingredient_type_id' => 7]);
        Ingredient::create(['name' => 'Pan', 'ingredient_type_id' => 7]);
        Ingredient::create(['name' => 'Fideos', 'ingredient_type_id' => 7]);
        Ingredient::create(['name' => 'Cuscús', 'ingredient_type_id' => 7]);

        // Pescado
        Ingredient::create(['name' => 'Salmón', 'ingredient_type_id' => 8]);
        Ingredient::create(['name' => 'Merluza', 'ingredient_type_id' => 8]);
        Ingredient::create(['name' => 'Atún', 'ingredient_type_id' => 8]);
        Ingredient::create(['name' => 'Trucha', 'ingredient_type_id' => 8]);

        // Marisco
        Ingredient::create(['name' => 'Camarón', 'ingredient_type_id' => 9]);
        Ingredient::create(['name' => 'Mejillones', 'ingredient_type_id' => 9]);
        Ingredient::create(['name' => 'Calamares', 'ingredient_type_id' => 9]);
        Ingredient::create(['name' => 'Langosta', 'ingredient_type_id' => 9]);

        // Carnes y proteínas
        Ingredient::create(['name' => 'Pollo', 'ingredient_type_id' => 10]);
        Ingredient::create(['name' => 'Carne de res', 'ingredient_type_id' => 10]);
        Ingredient::create(['name' => 'Cerdo', 'ingredient_type_id' => 10]);
        Ingredient::create(['name' => 'Cordero', 'ingredient_type_id' => 10]);
        Ingredient::create(['name' => 'Pato', 'ingredient_type_id' => 10]);
        Ingredient::create(['name' => 'Huevo', 'ingredient_type_id' => 10]);

        // Bebidas alcohólicas
        Ingredient::create(['name' => 'Vino tinto', 'ingredient_type_id' => 11]);
        Ingredient::create(['name' => 'Cerveza', 'ingredient_type_id' => 11]);
        Ingredient::create(['name' => 'Whisky', 'ingredient_type_id' => 11]);
        Ingredient::create(['name' => 'Ron', 'ingredient_type_id' => 11]);

        // Bebidas no alcohólicas
        Ingredient::create(['name' => 'Agua', 'ingredient_type_id' => 12]);
        Ingredient::create(['name' => 'Jugo de naranja', 'ingredient_type_id' => 12]);
        Ingredient::create(['name' => 'Café', 'ingredient_type_id' => 12]);
        Ingredient::create(['name' => 'Té', 'ingredient_type_id' => 12]);

        // Especias
        Ingredient::create(['name' => 'Sal', 'ingredient_type_id' => 13]);
        Ingredient::create(['name' => 'Pimienta', 'ingredient_type_id' => 13]);
        Ingredient::create(['name' => 'Orégano', 'ingredient_type_id' => 13]);
        Ingredient::create(['name' => 'Comino', 'ingredient_type_id' => 13]);
        Ingredient::create(['name' => 'Albahaca', 'ingredient_type_id' => 13]);
        Ingredient::create(['name' => 'Canela', 'ingredient_type_id' => 13]);
        Ingredient::create(['name' => 'Pimentón', 'ingredient_type_id' => 13]);
        Ingredient::create(['name' => 'Curry en polvo', 'ingredient_type_id' => 13]);

        // Dulces
        Ingredient::create(['name' => 'Chocolate', 'ingredient_type_id' => 14]);

        // Frutos secos
        Ingredient::create(['name' => 'Nuez', 'ingredient_type_id' => 15]);
    }
}
