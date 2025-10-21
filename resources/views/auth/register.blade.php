@extends('layouts.layout')

@section('title', 'Регистрация')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-4 text-center">   Регистрация   </h2>

        {{-- Отображение ошибок валидации --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="fio" class="form-label">ФИО</label>
                <input type="text" name="fio" id="fio"
                       value="{{ old('fio') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Телефон</label>
                <input type="tel" name="phone" id="phone"
                       value="{{ old('phone') }}" class="form-control"
                       pattern="^\+7\d{10}$"
                       placeholder="+79991234567" required>
                <div class="form-text"></div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" name="email" id="email"
                       value="{{ old('email') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="driver_license" class="form-label">Серия и номер В/У</label>
                <input type="text" name="driver_license" id="driver_license"
                       value="{{ old('driver_license') }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" name="password" id="password"
                       class="form-control" minlength="6" required>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Подтверждение пароля</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                       class="form-control" minlength="6" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-success">Зарегистрироваться</button>
            </div>
        </form>
    </div>
</div>
@endsection
