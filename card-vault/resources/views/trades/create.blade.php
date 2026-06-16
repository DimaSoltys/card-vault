@extends('layouts.app')

@section('title', 'Ініціювати обмін')

@section('content')
<div class="container py-4">

    <style>
        .trade-card {
            background-color: #1a1d24;
            border: 1px solid #343a40;
            color: #ffffff;
        }
        .form-stalker-label {
            color: #ffc107;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }
        .form-control-stalker {
            background-color: #252a34 !important;
            border: 1px solid #495057 !important;
            color: #ffffff !important;
        }
        .form-control-stalker:focus {
            border-color: #ffc107 !important;
            box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.25) !important;
        }
        .form-control-stalker option {
            background-color: #1a1d24;
            color: #ffffff;
        }
        .section-divider {
            border-top: 1px dashed #495057;
            margin: 1.5rem 0;
        }
    </style>

    <div class="mb-4">
        <a href="{{ route('trades.index') }}" class="text-secondary text-decoration-none small fw-medium">
            ← Назад до центру обмінів
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card trade-card shadow-lg rounded-3">
                
                <div class="card-header border-bottom border-secondary bg-dark p-4 text-center">
                    <h3 class="m-0 fw-bold text-warning">🤝 Ініціювати новий обмін хабаром</h3>
                    <p class="text-muted small m-0 mt-1">Налаштуй параметри безпечної угоди між КПК</p>
                </div>

                <div class="card-body p-4">
                    
                    @if($errors->any())
                        <div class="alert alert-danger border-start border-4 border-danger bg-dark text-white mb-4">
                            <ul class="m-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('trades.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                           <label for="receiver_id" class="form-label form-stalker-label">
    👤 Оберіть сталкера для обміну
</label>
<select name="receiver_id" id="receiver_id"
        class="form-select form-control-stalker py-2.5" required>
                                <option value="" disabled selected>-- Оберіть одержувача зі списку мережі --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="section-divider"></div>

                        <div class="mb-4">
                            <label for="offered_card_id" class="form-label form-stalker-label text-danger">📤 Яку картку ви віддаєте (З вашого рюкзака)</label>
                            <select name="offered_card_id" id="offered_card_id" class="form-select form-control-stalker py-2.5" required>
                                <option value="" disabled selected>-- Оберіть карту на віддачу --</option>
                                @forelse($myCards as $card)
                                    <option value="{{ $card->id }}">
                                        [ID: #{{ $card->id }}] {{ $card->name }} — (доступно: {{ $card->pivot->quantity }} шт.)
                                    </option>
                                @empty
                                    <option value="" disabled>❌ Твій рюкзак порожній. Спочатку збери картки на головній!</option>
                                @endforelse
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="requested_card_id" class="form-label form-stalker-label text-success">📥 Яку картку ви хочете отримати натомість</label>
                            <select name="requested_card_id" id="requested_card_id" class="form-select form-control-stalker py-2.5" required>
                                <option value="" disabled selected>-- Оберіть бажану карту --</option>
                                @foreach($allCards as $card)
                                    <option value="{{ $card->id }}">
                                        [ID: #{{ $card->id }}] {{ $card->name }} ({{ $card->type }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="section-divider"></div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-warning w-100 fw-bold py-2.5 text-uppercase shadow" style="color: #000; letter-spacing: 0.5px;">
                                📡 Надіслати запит на обмін через КПК
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection