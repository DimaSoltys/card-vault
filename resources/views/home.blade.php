@extends('layouts.app')

@section('title', 'Головна — Реєстр Артефактів')

@section('content')
<div class="w-100 min-vh-100 text-white pb-5" style="background-color: #0f1115; margin-top: -24px; padding-top: 24px;">
    <div class="container">

        <div class="p-4 p-md-5 mb-4 rounded-3 text-center" style="background: linear-gradient(135deg, #161920 0%, #0b0d10 100%); border: 1px solid #2d323e;">
            <h1 class="fw-bold text-uppercase text-white mb-3" style="letter-spacing: 1px; font-size: 2rem;">
                
            </h1>
            <div class="text-warning my-3" style="font-size: 2rem;">☢️</div>
            <p class="mx-auto text-secondary" style="max-width: 800px; color: #c9d1d9 !important; font-size: 1rem; line-height: 1.6;">
                Глобальний каталог Зони. Досліджуй аномалії, зустрічай легендарних сталкерів, збирай рідкісні артефакти та наповнюй свій особистий КПК знахідками!
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success bg-dark text-success border-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <h2 class="border-bottom pb-2 mb-4 text-white fw-bold d-flex align-items-center gap-2" style="border-color: #2d323e !important;">
            <span></span> Глобальний реєстр об'єктів Зони
        </h2>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach($cards as $card)
                <div class="col">
                    <div class="card h-100" style="background-color: #161920; border: 1px solid #2d323e; border-radius: 8px; overflow: hidden;">
                        
                        <div class="position-relative w-100" style="padding-top: 100%; background-color: #0f1115;">
                            @if($card->image)
                                <img src="{{ asset('storage/' . $card->image) }}" 
                                     class="position-absolute top-0 start-0 w-100 height-100" 
                                     style="object-fit: cover; height: 100%;" 
                                     alt="{{ $card->name }}">
                            @else
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center text-warning" style="background: radial-gradient(circle, #1f242e 0%, #0f1115 100%);">
                                    <span style="font-size: 2.5rem;">🃏</span>
                                </div>
                            @endif

                            @auth
                                @if(isset($userCards[$card->id]))
                                    <div class="position-absolute top-2 end-2">
                                        <span class="badge bg-warning text-dark fw-bold px-2 py-1" style="font-size: 0.75rem; box-shadow: 0 2px 5px rgba(0,0,0,0.5);">
                                             В РЮКЗАКУ: {{ $userCards[$card->id] }} шт.
                                        </span>
                                    </div>
                                @endif
                            @endauth
                        </div>

                        <div class="card-body d-flex flex-column p-3">
                            <div class="mb-2">
                                @if($card->type === 'Фракція')
                                    <span class="badge bg-danger text-white fw-bold" style="font-size: 0.65rem;">Фракція</span>
                                @elseif($card->type === 'Персонаж')
                                    <span class="badge bg-info text-dark fw-bold" style="font-size: 0.65rem;">Персонаж</span>
                                @elseif($card->type === 'Локація')
                                    <span class="badge bg-success text-white fw-bold" style="font-size: 0.65rem;">Локація</span>
                                @elseif($card->type === 'Подія')
                                    <span class="badge bg-secondary text-white fw-bold" style="font-size: 0.65rem;">Подія</span>
                                @elseif($card->type === 'Артефакт')
                                    <span class="badge bg-warning text-dark fw-bold" style="font-size: 0.65rem;">⚡ Артефакт</span>
                                @else
                                    <span class="badge bg-secondary text-white fw-bold" style="font-size: 0.65rem;">{{ $card->type }}</span>
                                @endif
                            </div>
                            
                            <h5 class="card-title text-white fw-bold mb-1" style="font-size: 1rem;">
                                [ID: #{{ $card->id }}] {{ $card->name }}
                            </h5>
                            
                            <div class="mt-auto">
                                @auth
                                    @if(isset($userCards[$card->id]))
                                        <div class="d-flex gap-2">
                                            <form action="{{ route('collection.decrement') }}" method="POST" class="m-0">
                                                @csrf
                                                <input type="hidden" name="card_id" value="{{ $card->id }}">
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" style="min-width: 48px;">-1</button>
                                            </form>

                                            <form action="{{ route('collection.store') }}" method="POST" class="m-0 flex-grow-1">
                                                @csrf
                                                <input type="hidden" name="card_id" value="{{ $card->id }}">
                                                <button type="submit" class="btn btn-warning text-dark fw-bold w-100 d-flex align-items-center justify-content-center gap-1" style="font-size: 0.85rem; padding: 8px;">
                                                    <span></span> ДОДАТИ ЩЕ ОДНУ
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <form action="{{ route('collection.store') }}" method="POST" class="m-0">
                                            @csrf
                                            <input type="hidden" name="card_id" value="{{ $card->id }}">
                                            <button type="submit" class="btn btn-outline-warning text-warning fw-bold w-100 d-flex align-items-center justify-content-center gap-1" style="font-size: 0.85rem; padding: 8px;">
                                                <span></span> ВЗЯТИ В РЮКЗАК
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-secondary text-white-50 w-100" style="font-size: 0.85rem;">
                                         Авторизуйтесь
                                    </a>
                                @endauth
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>
@endsection