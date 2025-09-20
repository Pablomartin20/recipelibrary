<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index()
    {
        $loggedUser = Auth::user();
        $favorites = $loggedUser->favorites()
        ->select('id', 'title', 'recipes.user_id as creator_id')
        ->get();

        return response()->json([
            'favorites' => $favorites
        ]);
    }

    public function store(Request $request)
    {
        $loggedUser = Auth::user();
        $recipe_id = $request->recipe_id;
        $inserted = $loggedUser->favorites()->syncWithoutDetaching([$recipe_id]);

        if(empty($inserted['attached'])) {
            return response()->json([
                'error' => 'The ID '.$recipe_id.' recipe is already in your favorites.'
            ], 409);
        }

        // Falta el caso en el que la receta no existe

        return response()->json([
            'message' => 'The ID '.$recipe_id.' recipe added to favorites successfully.'
        ], 201);
    }

    public function destroy(string $recipe_id)
    {
        $loggedUser = Auth::user();
        $deleted = $loggedUser->favorites()->detach($recipe_id);

        if($deleted === 0) {
            return response()->json([
                'error' => 'This recipe is not in your favorites.'
            ], 404);
        }

        return response()->noContent();
    }
}
