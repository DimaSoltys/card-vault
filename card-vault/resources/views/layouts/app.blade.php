<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CardVault')</title>
    <!-- Bootstrap 5.3.2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Глобальні налаштування атмосфери Зони */
        body {
            background-color: #0f1115 !important;
            color: #eaedf1 !important;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            min-height: 100vh;
        }

        /* Робимо заголовки яскравими та білими за замовчуванням */
        h1, h2, h3, h4, h5, h6 {
            color: #ffffff !important;
        }

        /* Преміум стиль верхнього КПК-меню (навігації) */
        .navbar-stalker {
            background-color: #161920 !important;
            border-bottom: 1px solid #2d323e !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4) !important;
        }
        
        .navbar-stalker .navbar-brand {
            color: #ffc107 !important;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .navbar-stalker .nav-link {
            color: #a0aab5 !important;
            font-weight: 500;
            transition: all 0.2s ease;
            padding: 0.5rem 0.75rem !important;
            border-radius: 4px;
        }

        .navbar-stalker .nav-link:hover {
            color: #ffc107 !important;
        }

        /* Автоматичне підсвічування активної сторінки в меню */
        .navbar-stalker .nav-link.active-zone {
            color: #000000 !important;
            background-color: #ffc107 !important;
            font-weight: 600;
        }

        /* Фікс для стандартних карток Laravel/Bootstrap, якщо вони десь вилазять */
        .card:not(.card-stalker):not(.trade-card) {
            background-color: #161920;
            border: 1px solid #2d323e;
            color: #eaedf1;
        }
    </style>
</head>
<body>

    <!-- Оновлена верхня панель КПК -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-stalker mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span>☢️</span> CardVault
            </a>
            
            <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active-zone' : '' }}" href="{{ route('home') }}">
                            Всесвітній каталог
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('trades.*') ? 'active-zone' : '' }}" href="{{ route('trades.index') }}">
                                 Центр обмінів
                            </a>
                        </li>
                        
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item ms-lg-2">
                                <a class="nav-link text-warning fw-bold border border-warning rounded px-2" href="{{ route('admin.cards.index') }}">
                                     Адмін
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
                
                <!-- Права частина: Інформація про користувача -->
                <div class="d-flex align-items-center gap-3 border-start border-secondary ps-lg-3 ms-lg-2 mt-3 mt-lg-0">
                    @auth
                        <div class="text-light small">
                            <span class="opacity-60">Сталкер:</span> 
                            <strong class="text-warning">{{ auth()->user()->name }}</strong> 
                            <span class="badge bg-secondary text-uppercase ms-1" style="font-size: 0.65rem;">
                                {{ auth()->user()->role }}
                            </span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger px-3">Вийти</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light px-3">Вхід</a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-warning fw-bold px-3" style="color: #000;">Реєстрація</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Головне вікно контенту -->
    <div class="container mb-5">
        @yield('content')
    </div>

    <!-- Bootstrap Скрипти -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>