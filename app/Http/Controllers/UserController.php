<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\Rules\Password;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(string $id)
    {
        try {
            $user = User::findOrFail($id);

            return response()->json([
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'bio' => $user->bio,
                    'recipes' => $user->recipes
                ]
            ]);
        } catch (ModelNotFoundException) {
            return response()->json([
                'error' => 'The user with ID ' .$id. ' does not exist.'
            ], 404);
        }
    }

    public function myProfile()
    {
        $loggedUser = Auth::user();

        return response()->json([
            'profile' => [
                'id' => $loggedUser->id,
                'name' => $loggedUser->name,
                'email' => $loggedUser->email,
                'bio' => $loggedUser->bio,
                'created_at' => $loggedUser->created_at,
                'updated_at' => $loggedUser->updated_at,
                'recipes' => $loggedUser->recipes,
                'favorites' => $loggedUser->favorites
            ]
        ]);
    }

    public function updateProfile(Request $request, string $user_id)
    {
        $loggedUser = Auth::user();

        if($loggedUser->id !== (int) $user_id) {
            return response()->json([
                'error' => 'You do not have permission to modify this profile.'
            ], 403);
        }
        
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|unique:users,email',
            'bio' => 'sometimes|required|string|max:1000'
        ]);

        if(empty($validated)) {
            return response()->json([
                'error' => 'No fields were provided for update.'
            ], 422);
        }

        $loggedUser->update($validated);

        return response()->json([
            'message' => 'Profile updated successfully.'
        ]);
    }

    public function changePassword(Request $request, string $user_id)
    {
        $loggedUser = Auth::user();

        if($loggedUser->id !== (int) $user_id) {
            return response()->json([
                'error' => 'You do not have permission to modify this profile.'
            ], 403);
        }

        $validated = $request->validate([
            'current_password' => 'required|string|min:8|max:20',
            'new_password' => [
                'required',
                'string',
                Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols(),
                'confirmed',
                'different:current_password'
            ]
        ]);

        if(!Hash::check($request->current_password, $loggedUser->password)) {
            return response()->json([
                'error' => 'The current password is not correct.'
            ], 403);
        }

        $user = User::find($loggedUser->id);
        $user->password = $validated['new_password'];
        $user->save();

        return response()->noContent();
    }
}
