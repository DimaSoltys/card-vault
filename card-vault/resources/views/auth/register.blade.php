@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 85vh; py-4;">
    <div class="card bg-black text-white border-success shadow" style="max-width: 500px; width: 100%; border-width: 2px;">
        
        <!-- Шапка КПК -->
        <div class="card-header bg-black border-success text-center py-3">
            <h4 class="text-success mb-0" style="font-family: 'Courier New', Courier, monospace; font-weight: bold; text-shadow: 0 0 10px #198754;">
                <i class="bi bi-person-plus"></i> РЕЄСТРАЦІЯ НОВОГО КПК
            </h4>
            <small class="text-white-50" style="font-size: 11px; letter-spacing: 1px;">ПІДКЛЮЧЕННЯ ДО БАЗИ ДАНИХ СТАЛКЕРІВ...</small>
        </div>

        <div class="card-body px-4 py-4" style="background-color: #121212;">

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Поле Позивний -->
                <div class="mb-3">
                    <label for="name" class="form-label text-success small" style="font-family: monospace; font-weight: bold;">
                        <i class="bi bi-person-badge"></i> ПОЗИВНИЙ СТАЛКЕРА (НІКНЕЙМ)
                    </label>
                    <input type="text" name="name" id="name" 
                           class="form-control bg-black text-white border-success @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" required autofocus placeholder="Наприклад: Стрілок"
                           style="box-shadow: inset 0 0 5px rgba(25, 135, 84, 0.2);">
                    
                    @error('name')
                        <span class="invalid-feedback text-danger small mt-1">
                            <strong><i class="bi bi-exclamation-triangle"></i> {{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Поле Email -->
                <div class="mb-3">
                    <label for="email" class="form-label text-success small" style="font-family: monospace; font-weight: bold;">
                        <i class="bi bi-broadcast"></i> ЧАСТОТА ЗВ'ЯЗКУ (EMAIL)
                    </label>
                    <input type="email" name="email" id="email" 
                           class="form-control bg-black text-white border-success @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" required placeholder="stalker@zone.ua"
                           style="box-shadow: inset 0 0 5px rgba(25, 135, 84, 0.2);">
                    
                    @error('email')
                        <span class="invalid-feedback text-danger small mt-1">
                            <strong><i class="bi bi-exclamation-triangle"></i> {{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Поле Пароль -->
                <div class="mb-3">
                    <label for="password" class="form-label text-success small" style="font-family: monospace; font-weight: bold;">
                        <i class="bi bi-key"></i> ГЕНЕРАЦІЯ ШИФРУ ДОСТУПУ
                    </label>
                    <input type="password" name="password" id="password" 
                           class="form-control bg-black text-white border-success @error('password') is-invalid @enderror" 
                           required placeholder="Мінімум 6 символів"
                           style="box-shadow: inset 0 0 5px rgba(25, 135, 84, 0.2);">

                    @error('password')
                        <span class="invalid-feedback text-danger small mt-1">
                            <strong><i class="bi bi-exclamation-triangle"></i> {{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Підтвердження Пароля -->
                <div class="mb-4">
                    <label for="password-confirm" class="form-label text-success small" style="font-family: monospace; font-weight: bold;">
                        <i class="bi bi-key-fill"></i> ПІДТВЕРДЖЕННЯ ШИФРУ
                    </label>
                    <input type="password" name="password_confirmation" id="password-confirm" 
                           class="form-control bg-black text-white border-success" 
                           required placeholder="Повторіть шифр"
                           style="box-shadow: inset 0 0 5px rgba(25, 135, 84, 0.2);">
                </div>

                <!-- Кнопка реєстрації -->
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-success btn-lg fs-6 py-2 text-white" 
                            style="font-family: monospace; font-weight: bold; letter-spacing: 1px; background-color: rgba(25, 135, 84, 0.1);">
                        <i class="bi bi-save"></i> ЗАНЕСТИ В БАЗУ ДАНИХ ЗОНИ
                    </button>
                </div>
            </form>
        </div>

        <!-- Підвал картки -->
        <div class="card-footer bg-black border-success text-center py-3">
            <span class="text-white-50 small">Вже є активований КПК?</span> 
            <a href="{{ route('login') }}" class="text-white small ms-1" style="text-decoration: underline; font-weight: bold;">
                Увійти в мережу <i class="bi bi-box-arrow-in-right"></i>
            </a>
        </div>
    </div>
</div>
@endsection