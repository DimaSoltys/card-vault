<?php

namespace App\Http\Controllers;

use App\Models\Trade;
use App\Models\User;
use App\Models\Card;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TradeController extends Controller
{
    // Сторінка зі списками обмінів
    public function index()
    {
        $userId = Auth::id();

        // Вхідні пропозиції (тобі пропонують)
        $incomingTrades = Trade::with(['sender', 'offeredCard', 'requestedCard'])
            ->where('receiver_id', $userId)
            ->latest()
            ->get();

        // Вихідні пропозиції (ти запропонував)
        $outgoingTrades = Trade::with(['receiver', 'offeredCard', 'requestedCard'])
            ->where('sender_id', $userId)
            ->latest()
            ->get();

        return view('trades.index', compact('incomingTrades', 'outgoingTrades'));
    }

    // Форма створення пропозиції обміну
    /**
     * Відображення форми створення обміну
     */
    public function create()
    {
        // Отримуємо всіх користувачів, крім себе
        $users = User::where('id', '!=', Auth::id())->get();
        
        /** @var User|null $user */
        $user = Auth::user();

        // ВИПРАВЛЕНО: Сортуємо картки в рюкзаку сталкера строго за ID картки
        $myCards = ($user instanceof User) ? $user->cards()->orderBy('cards.id', 'asc')->get() : collect();
        
        // ВИПРАВЛЕНО: Сортуємо взагалі всі існуючі картки в системі строго за ID
        $allCards = Card::orderBy('id', 'asc')->get();

        return view('trades.create', compact('users', 'myCards', 'allCards'));
    }

    // Збереження нової пропозиції обміну
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'offered_card_id' => 'required|exists:cards,id',
            'requested_card_id' => 'required|exists:cards,id',
        ]);

        Trade::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'offered_card_id' => $request->offered_card_id,
            'requested_card_id' => $request->requested_card_id,
            'status' => 'pending',
        ]);

        return redirect()->route('trades.index')->with('success', 'Пропозицію обміну успішно надіслано!');
    }

    // Прийняти обмін
    public function accept(Trade $trade)
    {
        // Перевірка безпеки: чи дійсно цей обмін адресований поточному юзеру
        if ($trade->receiver_id !== Auth::id() || $trade->status !== 'pending') {
            return redirect()->back()->with('error', 'Дія неможлива.');
        }

        // Міняємо статус обміну
        $trade->update(['status' => 'accepted']);

        return redirect()->back()->with('success', "Ви прийняли пропозицію обміну! Зв'яжіться з трейдером.");
    }

    // Відхилити обмін
    public function decline(Trade $trade)
    {
        if ($trade->receiver_id !== Auth::id() || $trade->status !== 'pending') {
            return redirect()->back()->with('error', 'Дія неможлива.');
        }

        $trade->update(['status' => 'declined']);

        return redirect()->back()->with('success', 'Пропозицію обміну відхилено.');
    }
    public function cancel(Trade $trade)
{
    if ($trade->sender_id !== Auth::id()) {
        return redirect()->back()->with('error', 'Дія неможлива.');
    }

    if ($trade->status !== 'pending') {
        return redirect()->back()->with('error', 'Скасувати можна лише очікуючий обмін.');
    }

    $trade->delete();

    return redirect()->back()->with('success', 'Пропозицію обміну скасовано.');
}
}