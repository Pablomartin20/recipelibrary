<?php

namespace App\Http\Controllers;

use App\Models\IngredientType;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class IngredientTypeController extends Controller
{
    public function index()
    {
        return response()->json([
            'ingredient_types' => IngredientType::all()
        ]);
    }

    public function listIngredients(string $type_id)
    {
        try {
            $type = IngredientType::findOrFail($type_id);
            
            return response()->json([
                'ingredient_type' => [
                    'id' => $type->id,
                    'name' => $type->name,
                    'ingredients' => $type->ingredients
                ]
            ]);
        } catch (ModelNotFoundException) {
            return response()->json([
                'error' => 'The ingredient type with ID '.$type_id.' does not exist.'
            ], 404);
        }
    }
}
