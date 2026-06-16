@extends('layouts.app')
@section('title', 'Моя колекція | CardVault')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark m-0">💼 Моя особиста колекція</h2>
    <p class="text-muted small">Картки, якими ви володієте, їх кількість та стан</p>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm py-2 small mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
    @if($cards->isEmpty())
        <div class="col-12 text-center py-5">
            <p class="text-muted fs-5 mb-3">Ваша колекція поки що порожня.</p>
            <a href="{{ route('home') }}" class="btn btn-info text-white fw-bold text-decoration-none">Перейти до каталогу</a>
        </div>
    @else
        @foreach($cards as $card)
            <div class="col">
                <div class="card h-100 shadow-sm border-0 bg-white">
                    
                    @if($card->image_path)
                        <img src="{{ asset('storage/' . $card->image_path) }}" class="card-img-top rounded-top" alt="{{ $card->title }}" style="height: 180px; object-fit: contain; background-color: #f8fafc; padding: 5px; border-bottom: 1px solid #f1f5f9;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-light rounded-top" style="height: 180px; border-bottom: 1px solid #f1f5f9;">
                            <span class="fs-1">🃏</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-dark text-warning small">
                                К-сть: {{ $card->pivot->quantity }} шт.
                            </span>
                            <span class="badge bg-light text-dark border small">
                                {{ $card->pivot->condition }}
                            </span>
                        </div>

                        <h5 class="card-title fw-bold mb-1" style="color: #0f172a !important; font-size: 1.1rem;">
                            {{ $card->title }}
                        </h5>
                        <p class="text-muted small mb-3">{{ $card->game_series }}</p>

                        <div class="mt-auto d-flex gap-2">
                            <form action="{{ route('collection.decrement') }}" method="POST">
                                @csrf
                                <input type="hidden" name="card_id" value="{{ $card->id }}">
                                <button type="submit" class="btn btn-sm btn-outline-secondary py-1" title="Зменшити на 1">-1</button>
                            </form>

                            <form action="{{ route('collection.destroy', $card->id) }}" method="POST" onsubmit="return confirm('Видалити цю картку з вашої колекції?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger py-1">
                                    Прибрати з колекції
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection