@extends('layouts.layout')

@section('title', 'Авторизация')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <h2 class="text-center mb-4">Авторизация</h2>

        {{-- Сообщение об ошибке при неверных данных --}}
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- Ошибки валидации --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">E‑mail</label>
                <input type="email"
                       name="email"
                       id="email"
                       class="form-control"
                       value="{{ old('email') }}"
                       required
                       autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Пароль</label>
                <input type="password"
                       name="password"
                       id="password"
                       class="form-control"
                       required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Войти</button>
            </div>
        </form>

        <p class="mt-3 text-center">
            Нет аккаунта?
            <a href="{{ route('register') }}">Зарегистрируйтесь</a>
        </p>
    </div>
</div>
@endsection
