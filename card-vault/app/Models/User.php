<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Атрибути, які можна масово заповнювати.
     */
    protected $fillable = [ // ВИПРАВЛЕНО: додано знак $
        'name',
        'email',
        'password',
    ];

    /**
     * Атрибути, які мають бути приховані для масивів.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Зв'язок із картками у рюкзаку сталкера (Many-to-Many)
     */
    public function cards()
    {
        return $this->belongsToMany(Card::class, 'card_user')
                    ->withPivot('quantity')
                    ->withTimestamps();
    }

    /**
     * Зв'язок із вихідними обмінами користувача
     */
    public function tradesAsSender()
    {
        return $this->hasMany(Trade::class, 'user_id');
    }

    /**
     * Зв'язок із вхідними обмінами (де користувач є отримувачем)
     */
    public function tradesAsReceiver()
    {
        return $this->hasMany(Trade::class, 'receiver_id');
    }
}