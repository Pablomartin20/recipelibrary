<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function store(Request $request)
    {
        $loggedUser = Auth::user();
        $validated = $request->validate([
            'title' => 'required|string|max:255|unique:recipes,title',
            'description' => 'required|string|max:1000',
            'ingredients' => 'required|array',
            'ingredients.*' => 'exists:ingredients,id'
        ]);

        $recipe = Recipe::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'user_id' => $loggedUser->id
        ]);

        $recipe->ingredients()->syncWithoutDetaching($validated['ingredients']);

        return response()->json([
            'message' => 'Recipe created successfully.',
            'recipe' => [
                'id' => $recipe->id,
                'title' => $recipe->title,
                'ingredients' => $validated['ingredients']
            ]
        ], 201);
    }

    public function showAllRecipes(Request $request)
    {
        $query = Recipe::query();

        if($request->filled('user_id')){
            try {
                User::findOrFail($request->user_id);
            } catch(ModelNotFoundException) {
                return response()->json([
                    'error' => 'The user does not exist.'
                ], 404);
            }
            $query->filterByUser($request->user_id);
        }

        if($request->filled('ingredient_id')){
            try {
                Ingredient::findOrFail($request->ingredient_id);
            } catch(ModelNotFoundException) {
                return response()->json([
                    'error' => 'The ingredient does not exist.'
                ], 404);
            }
            $query->filterByIngredient($request->ingredient_id);
        }

        return response()->json([
            'recipes' => $query->get()
        ]);
    }

    public function showRecipe(string $recipe_id)
    {
        try {
            $recipe = Recipe::findOrFail($recipe_id);

            return response()->json([
                'recipe' => [
                    'id' => $recipe->id,
                    'title' => $recipe->title,
                    'description' => $recipe->description,
                    'created_at' => $recipe->created_at,
                    'updated_at' => $recipe->updated_at,
                    'ingredients' => $recipe->ingredients
                ]
            ]);
        } catch (ModelNotFoundException) {
            return response()->json([
                'error' => 'The recipe with ID ' .$recipe_id. ' does not exist.'
            ], 404);
        }
    }

    public function update(Request $request, string $recipe_id)
    {
        $loggedUser = Auth::user();

        try {
            $recipe = Recipe::findOrFail($recipe_id);

            if($recipe->user_id !== $loggedUser->id) {
                return response()->json([
                    'error' => 'You do not have permission to modify this recipe.'
                ], 403);
            }

            $validated = $request->validate([
                'title' => 'sometimes|required|string|max:255|unique:recipes,title',
                'description' => 'sometimes|required|string|max:1000',
                'ingredients' => 'sometimes|required|array',
                'ingredients.*' => 'exists:ingredients,id'
            ]);

            if(empty($validated)) {
                return response()->json([
                    'error' => 'No fields were provided for update.'
                ], 422);
            }

            $recipe->update($validated);

            if($request->has('ingredients') && !empty($request->ingredients)) {
                $recipe->ingredients()->detach();
                $recipe->ingredients()->syncWithoutDetaching($validated['ingredients']);
            }

            return response()->json([
                'message' => 'Recipe updated successfully.'
            ]);
        } catch(ModelNotFoundException) {
            return response()->json([
                'error' => 'The recipe with ID ' .$recipe_id. ' does not exist.'
            ], 404);
        }
    }

    public function destroy(string $recipe_id)
    {
        $loggedUser = Auth::user();

        try {
            $recipe = Recipe::findOrFail($recipe_id);

            if($recipe->user_id !== $loggedUser->id) {
                return response()->json([
                    'error' => 'You do not have permission to delete this recipe.'
                ], 403);
            }
        } catch(ModelNotFoundException) {
            return response()->json([
                'error' => 'The recipe with ID ' .$recipe_id. ' does not exist.'
            ], 404);
        }

        $recipe->delete();

        return response()->noContent();
    }
}
