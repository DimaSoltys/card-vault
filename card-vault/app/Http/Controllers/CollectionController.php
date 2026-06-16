<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // 1. Обов'язково імпортуємо фасад Auth

class CollectionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'card_id' => 'required|exists:cards,id',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user(); // 2. Замінили auth()->user() на Auth::user()

        // Перевіряємо, чи є вже така картка у колекції
        $existingCard = $user->cards()->where('card_id', $request->card_id)->first();

        if ($existingCard) {
            $user->cards()->updateExistingPivot($request->card_id, [
                'quantity' => $existingCard->pivot->quantity + 1
            ]);
        } else {
            $user->cards()->attach($request->card_id, [
                'quantity' => 1
            ]);
        }

        return redirect()->back()->with('success', 'Картку успішно додано до твого КПК!');
    }
}