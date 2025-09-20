<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class IngredientController extends Controller
{
    
    public function index()
    {
        return response()->json([
            'ingredients' => Ingredient::all()
        ]);
    }
    public function show(string $id)
    {
        try {
            $ingredient = Ingredient::findOrFail($id);
            
            return response()->json([
                'ingredient' => [
                    'id' => $ingredient->id,
                    'name' => $ingredient->name,
                    'ingredient_type' => $ingredient->ingredientType,
                    'recipes' => $ingredient->recipes
                ]
            ]);
        } catch (ModelNotFoundException) {
            return response()->json([
                'error' => 'The ingredient with ID '.$id.' does not exist.'
            ], 404);
        }
    }
}
