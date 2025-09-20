<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function toggleActive(string $user_id)
    {
        try {
            $user = User::findOrFail($user_id);

            if($user->role === 'admin') {
                return response()->json([
                    'error' => 'You cannot ban another administrator.'
                ], 403);
            }
            
            $user->update(['active' => !$user->active]);
            $msg = $user->active ? 'User activated successfully.' : 'User deactivated successfully.';

            return response()->json([
                'message' => $msg
            ]);
        } catch(ModelNotFoundException) {
            return response()->json([
                'error' => 'User not found.'
            ], 404);
        }
    }

    public function addIngredient(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:ingredients,name',
            'ingredient_type_id' => 'required|integer|min:1'
        ]);

        // Falta ver el caso en que no existe el tipo de ingrediente

        $ingredient = Ingredient::create([
            'name' => $validated['name'],
            'ingredient_type_id' => $validated['ingredient_type_id']
        ]);

        return response()->json([
            'message' => 'Ingredient created successfully.',
            'ingredient' => [
                'id' => $ingredient->id,
                'name' => $ingredient->name,
                'ingredient_type_id' => $ingredient->ingredient_type_id
            ]
        ], 201);
    }

    public function updateIngredient(Request $request, string $ingredient_id)
    {
        try {
            $ingredient = Ingredient::findOrFail($ingredient_id);

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255|unique:ingredients,name',
                'ingredient_type_id' => 'sometimes|required|integer|min:1'
            ]);

            // Falta ver el caso en que no existe el tipo de ingrediente

            if(empty($validated)) {
                return response()->json([
                    'error' => 'No fields were provided for update.'
                ], 422);
            }

            $ingredient->update($validated);

            return response()->json([
                'message' => 'Ingredient updated successfully.'
            ]);
        } catch(ModelNotFoundException) {
            return response()->json([
                'error' => 'Ingredient not found.'
            ], 404);
        }
        
    }

    public function promote(string $user_id)
    {
        try {
            $user = User::findOrFail($user_id);
            $user->update(['role' => 'admin']);

            return response()->json([
                'message' => 'User promoted successfully.'
            ]);
        } catch(ModelNotFoundException) {
            return response()->json([
                'error' => 'User not found.'
            ], 404);
        }
    }
}
