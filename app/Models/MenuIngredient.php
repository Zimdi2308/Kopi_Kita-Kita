<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuIngredient extends Model
{
    protected $table = 'menu_ingredients';

    protected $fillable = ['menu_id', 'ingredient_id', 'qty_needed'];

    protected function casts(): array
    {
        return ['qty_needed' => 'decimal:3'];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }
}
