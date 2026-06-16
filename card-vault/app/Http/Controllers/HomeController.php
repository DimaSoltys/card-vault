<?php

namespace App\Http\Controllers;

use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ІМПОРТ ФАСАДУ АВТОРИЗАЦІЇ

class HomeController extends Controller
{
    public function index()
    {
        // Сортуємо карти строго за їхнім ID (від 1 до 48) в порядку зростання
        $cards = Card::orderBy('id', 'asc')->get();
        
        $userCards = [];
        
        // ВИПРАВЛЕНО: Використовуємо Auth::check() замість auth()->check()
        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user(); // ВИПРАВЛЕНО: Використовуємо Auth::user()
            
            // Отримуємо карти з рюкзака поточного сталкера
            $userCards = $user->cards()->pluck('card_user.quantity', 'cards.id')->toArray();
        }

        return view('home', compact('cards', 'userCards'));
    }
}