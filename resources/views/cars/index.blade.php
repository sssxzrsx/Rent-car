@extends('layouts.layout')

@section('title', 'Каталог автомобилей - Прокатись')

@section('content')
<div class="container mt-4">

    <h1 class="mb-4 text-center">Доступные автомобили</h1>

    {{-- Сообщения --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Проверяем, есть ли машины --}}
    @if($cars->count() === 0)
        <p class="text-center text-muted">Автомобили отсутствуют</p>
    @else
        <div class="row">
            @foreach($cars as $car)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm {{ $car->status !== 'доступен' ? 'opacity-50' : '' }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $car->brand }} {{ $car->model }}</h5>
                            <p class="card-text">
                                <strong>Госномер:</strong> {{ $car->plate_number }} <br>
                                <strong>Характеристики:</strong> {{ $car->characteristics ?? '—' }} <br>
                                <strong>Статус:</strong> {{ ucfirst($car->status) }}
                            </p>

                            @if($car->status === 'доступен')
                                <hr>
                                <form method="GET" action="{{ route('booking.create', $car->id) }}" class="d-flex justify-content-between align-items-center">
                                    <div class="input-group input-group-sm w-75">
                                        <button type="button" class="btn btn-outline-secondary" onclick="changeDays(this, -1)">−</button>
                                        <input type="text" name="days" value="1" class="form-control text-center days-input" readonly>
                                        <button type="button" class="btn btn-outline-secondary" onclick="changeDays(this, 1)">+</button>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm">Забронировать</button>
                                </form>
                            @else
                                <button class="btn btn-secondary btn-sm" disabled>Недоступен</button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
<script>
    function changeDays(button, delta) {
        const input = button.parentElement.querySelector('.days-input');
        let value = parseInt(input.value);
        value = isNaN(value) ? 1 : value + delta;
        if (value < 1) value = 1;
        if (value > 15) value = 15;
        input.value = value;
    }
</script>
@endsection
