<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Прокатись — @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        {{-- Логотип / главная ссылка --}}
        <a class="navbar-brand fw-semibold" href="{{ route('booking.index') }}">Прокатись</a>

        {{-- Кнопка "гамбургер" для моб. версии --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Основной блок ссылок --}}
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('booking.index') ? 'active' : '' }}"
                       href="{{ route('booking.index') }}">
                        Главная
                    </a>
                </li>

                @auth
                    {{-- Страница заявок (мой бронирования) --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('booking.my') ? 'active' : '' }}"
                           href="{{ route('booking.my') }}">
                            Мои заявки
                        </a>
                    </li>
                @endauth
            </ul>

            {{-- Блок справа: авторизация / пользователь --}}
            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item">
                        <span class="navbar-text text-white me-2">
                            👤 {{ Auth::user()->full_name }}
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Выход</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">
                            Вход
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">
                            Регистрация
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
