<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    protected $fillable = [
        'title',
        'description',
        'user_id'
    ];

    protected $hidden = ['pivot'];

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorite_recipes');
    }

    public function scopeFilterByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeFilterByIngredient($query, $ingredientId)
    {
        return $query->whereHas('ingredients', fn($q) => $q->where('ingredients.id', $ingredientId));
    }
}
