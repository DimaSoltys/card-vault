<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trade extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'offered_card_id',
        'requested_card_id',
        'status'
    ];

    // Користувач, який створив пропозицію
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Користувач, якому адресовано обмін
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // Картка, яку пропонують віддати
    public function offeredCard(): BelongsTo
    {
        return $this->belongsTo(Card::class, 'offered_card_id');
    }

    // Картка, яку хочуть забрати
    public function requestedCard(): BelongsTo
    {
        return $this->belongsTo(Card::class, 'requested_card_id');
    }
}