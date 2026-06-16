<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Card;
use Illuminate\Http\Request;

class CardController extends Controller
{
    // Список усіх карток в адмінці
    public function index()
    {
        $cards = Card::latest()->get();
        return view('admin.cards.index', compact('cards'));
    }

    // Форма створення картки
    public function create()
    {
        return view('admin.cards.create');
    }

    // Збереження нової картки в базу
    public function store(Request $request)
{
    // 1. Додаємо валідацію для картинки (макс. 2MB, тільки зображення)
    $request->validate([
        'title' => 'required|string|max:255',
        'game_series' => 'required|string|max:255',
        'rarity' => 'required|string',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
    ]);

    // 2. Збираємо всі текстові дані з форми
    $data = $request->except('image');

    // 3. Якщо адмін завантажив файл — обробляємо його
    if ($request->hasFile('image')) {
        // Зберігаємо у папку storage/app/public/cards, Laravel сам згенерує унікальне ім'я
        $path = $request->file('image')->store('cards', 'public');
        // Записуємо шлях у масив для бази даних
        $data['image_path'] = $path;
    }

    // 4. Створюємо картку в базі
    Card::create($data);

    return redirect()->route('admin.cards.index')->with('success', 'Картку успішно додано разом із зображенням!');
}

    // Видалення картки
    public function destroy(Card $card)
    {
        $card->delete();
        return redirect()->route('admin.cards.index')->with('success', 'Картку видалено.');
    }
}