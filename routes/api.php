<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
  AdminUserController,
  AuthController,
  UserController,
  RecipeController,
  IngredientController,
  IngredientTypeController,
  FavoriteController
};

# Public routes
Route::get('/users/{id}', [UserController::class, 'show']);
Route::get('/recipes', [RecipeController::class, 'showAllRecipes']);
Route::get('/recipes/{id}', [RecipeController::class, 'showRecipe']);
Route::get('/ingredients', [IngredientController::class, 'index']);
Route::get('/ingredients/{id}', [IngredientController::class, 'show']);
Route::get('/ingredient-types', [IngredientTypeController::class, 'index']);
Route::get('/ingredient-types/{id}', [IngredientTypeController::class, 'listIngredients']);

# Auth routes
Route::post('/sign-up', [AuthController::class, 'signUp']);
Route::post('/login', [AuthController::class, 'login']);

# Protected routes
Route::middleware('auth:sanctum')->group(function () {
  # Logout
  Route::delete('/logout', [AuthController::class, 'logout']);

  # Favorites
  Route::get('/favorites', [FavoriteController::class, 'index']);
  Route::post('/favorites', [FavoriteController::class, 'store']);
  Route::delete('/favorites/{id}', [FavoriteController::class, 'destroy']);

  # Recipes
  Route::post('/recipes', [RecipeController::class, 'store']);
  Route::patch('/recipes/{id}', [RecipeController::class, 'update']);
  Route::delete('/recipes/{id}', [RecipeController::class, 'destroy']);

  # Users
  Route::get('/my-profile', [UserController::class, 'myProfile']);
  Route::patch('/users/{id}', [UserController::class, 'updateProfile']);
  Route::patch('/users/{id}/password', [UserController::class, 'changePassword']);
});

# Admin routes
Route::prefix('admin')->middleware(['auth:sanctum', 'admin'])->group(function () {
  # Ingredients
  Route::post('/ingredients', [AdminUserController::class, 'addIngredient']);
  Route::patch('/ingredients/{id}', [AdminUserController::class, 'updateIngredient']);
  
  # Users
  Route::patch('/users/ban/{id}', [AdminUserController::class, 'toggleActive']);
  Route::patch('/users/promote/{id}', [AdminUserController::class, 'promote']);
});
