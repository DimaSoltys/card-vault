@extends('layouts.app')

@section('title', 'Центр обмінів — CardVault')

@section('content')
<div class="w-100 min-vh-100 text-white pb-5" style="background-color: #0f1115; margin-top: -24px; padding-top: 24px;">
    <div class="container">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4" style="border-color: #2d323e !important;">
            <div>
                <h1 class="fw-bold text-uppercase m-0 d-flex align-items-center gap-2" style="font-size: 1.8rem; letter-spacing: 0.5px;">
                    <span></span> Центр обмінів артефактами
                </h1>
                <p class="text-muted m-0 mt-1" style="color: #a3b3c2 !important; font-size: 0.9rem;">
                    Безпечний обмін між КПК сталкерів у межах Зони.
                </p>
            </div>
            @auth
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('trades.create') }}" class="btn btn-warning text-dark fw-bold px-4 py-2 btn-stalker-action d-inline-flex align-items-center gap-2">
                        <span>➕</span> Ініціювати новий обмін
                    </a>
                </div>
            @endauth
        </div>

        @if(session('success'))
            <div class="alert alert-success bg-dark text-success border-success mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger bg-dark text-danger border-danger mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-5">
            <h3 class="fw-bold text-uppercase text-warning mb-3 d-flex align-items-center gap-2" style="font-size: 1.1rem; letter-spacing: 0.5px;">
                <span></span> Вхідні пропозиції (Запити до вас)
            </h3>
            
            @if($incomingTrades->isEmpty())
                <div class="p-4 text-center rounded-3" style="background-color: #161920; border: 1px solid #2d323e; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                    <p class="m-0 fw-medium" style="color: #ffffff !important; font-size: 1rem; letter-spacing: 0.3px;">
                         Вхідних запитів на обмін немає
                    </p>
                </div>
            @else
                <div class="row row-cols-1 g-3">
                    @foreach($incomingTrades as $trade)
                        <div class="card p-3" style="background-color: #161920; border: 1px solid #2d323e; border-radius: 8px;">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <span class="text-muted d-block small">Відправник:</span>
                                    <strong class="text-white">{{ $trade->user->name ?? 'Сталкер' }}</strong>
                                </div>
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="badge bg-danger text-white">Віддаєте:</span> 
                                        <span class="fw-bold text-warning">{{ $trade->offeredCard->name ?? 'Невідома карта' }}</span>
                                        <span class="text-muted">⇄</span>
                                        <span class="badge bg-success text-white">Отримуєте:</span> 
                                        <span class="fw-bold text-warning">{{ $trade->requestedCard->name ?? 'Невідома карта' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-3 text-md-end mt-2 mt-md-0">
                                    @if($trade->status === 'pending')
                                        <form action="{{ route('trades.accept', $trade->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success px-3 me-1 fw-bold">Прийняти</button>
                                        </form>
                                        <form action="{{ route('trades.decline', $trade->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-3 fw-bold">Відхилити</button>
                                        </form>
                                    @else
                                        <span class="badge bg-secondary text-uppercase">{{ $trade->status }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mb-5">
            <h3 class="fw-bold text-uppercase text-warning mb-3 d-flex align-items-center gap-2" style="font-size: 1.1rem; letter-spacing: 0.5px;">
                <span>📤</span> Вихідні пропозиції (Ваші запити)
            </h3>

            @if($outgoingTrades->isEmpty())
                <div class="p-4 text-center rounded-3" style="background-color: #161920; border: 1px solid #2d323e; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                    <p class="m-0 fw-medium" style="color: #ffffff !important; font-size: 1rem; letter-spacing: 0.3px;">
                         Ви ще нікому не пропонували обмін
                    </p>
                </div>
            @else
                <div class="row row-cols-1 g-3">
                    @foreach($outgoingTrades as $trade)
                        <div class="card p-3" style="background-color: #161920; border: 1px solid #2d323e; border-radius: 8px;">
                            <div class="row align-items-center">
                                <div class="col-md-4">
                                    <span class="text-muted d-block small">Кому запропоновано:</span>
                                    <strong class="text-white">{{ $trade->receiver->name ?? 'Колекціонер' }}</strong>
                                </div>
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="badge bg-danger text-white">Пропонуєте:</span> 
                                        <span class="fw-bold text-warning">{{ $trade->offeredCard->name ?? 'Невідома карта' }}</span>
                                        <span class="text-muted">⇄</span>
                                        <span class="badge bg-success text-white">Хочете:</span> 
                                        <span class="fw-bold text-warning">{{ $trade->requestedCard->name ?? 'Невідома карта' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-3 text-md-end mt-2 mt-md-0">
                                    <span class="badge px-3 py-2 text-uppercase {{ $trade->status === 'pending' ? 'bg-warning text-dark' : ($trade->status === 'accepted' ? 'bg-success' : 'bg-danger') }}">
                                        {{ $trade->status === 'pending' ? 'Очікує відповіді' : $trade->status }}
                                    </span>
                                    
                                    @if($trade->status === 'pending')
                                        <form action="{{ route('trades.cancel', $trade->id) }}" method="POST" class="d-inline ms-2">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-link text-danger p-0 border-0 text-decoration-none fw-bold" onclick="return confirm('Скасувати цей запит?')">
                                                 Скасувати
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
@endsection