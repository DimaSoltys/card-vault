<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // Ось тут повернули Eloquent на місце
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Card extends Model
{
    use HasFactory;

   protected $fillable = [
    'name',
    'type',
    'image', // Дозволяємо запис картинки
];

    // Зв'язок з користувачами (колекція)
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'card_user')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }
}