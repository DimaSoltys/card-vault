@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card bg-black text-white border-success shadow" style="max-width: 450px; width: 100%; border-width: 2px;">
        
        <!-- Шапка КПК -->
        <div class="card-header bg-black border-success text-center py-3">
            <h4 class="text-success mb-0" style="font-family: 'Courier New', Courier, monospace; font-weight: bold; text-shadow: 0 0 10px #198754;">
                <i class="bi bi-radioactive"></i> CardVault v1.0.2
            </h4>
            <small class="text-white-50" style="font-size: 11px; letter-spacing: 1px;">СИНХРОНІЗАЦІЯ З МЕРЕЖЕЮ ЗОНИ...</small>
        </div>

        <div class="card-body px-4 py-4" style="background-color: #121212;">
            
           

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Поле Email -->
                <div class="mb-3">
                    <label for="email" class="form-label text-success small" style="font-family: monospace; font-weight: bold;">
                        <i class="bi bi-terminal"></i> ЦИФРОВИЙ КАНАЛ (EMAIL)
                    </label>
                    <input type="email" name="email" id="email" 
                           class="form-control bg-black text-white border-success @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" required autofocus placeholder="stalker@zone.ua"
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
                        <i class="bi bi-shield-lock"></i> КРИПТОГРАФІЧНИЙ ШИФР
                    </label>
                    <input type="password" name="password" id="password" 
                           class="form-control bg-black text-white border-success @error('password') is-invalid @enderror" 
                           required placeholder="••••••••"
                           style="box-shadow: inset 0 0 5px rgba(25, 135, 84, 0.2);">

                    @error('password')
                        <span class="invalid-feedback text-danger small mt-1">
                            <strong><i class="bi bi-exclamation-triangle"></i> {{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <!-- Запам'ятати мене -->
                <div class="mb-4 form-check">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input bg-black border-success" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label text-white small" for="remember">
                        Залишатися в мережі 
                    </label>
                </div>

                <!-- Кнопка Входу -->
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-outline-success btn-lg fs-6 py-2 text-white" 
                            style="font-family: monospace; font-weight: bold; letter-spacing: 1px; background-color: rgba(25, 135, 84, 0.1);">
                        <i class="bi bi-power"></i> ІНІЦІАЛІЗУВАТИ СЕСІЮ
                    </button>
                </div>
            </form>
        </div>

        <!-- Підвал картки -->
        <div class="card-footer bg-black border-success text-center py-3">
            <span class="text-white-50 small">Вперше на сайті?</span> 
            <a href="{{ route('register') }}" class="text-white small ms-1" style="text-decoration: underline; font-weight: bold;">
                Створити профіль  <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>
@endsection