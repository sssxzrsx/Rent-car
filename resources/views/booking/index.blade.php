@extends('layouts.layout')

@section('title', 'Прокат автомобилей')

@section('content')
<h1 class="mb-4">Список автомобилей</h1>

<div class="row">
@foreach($cars as $car)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $car->brand }} {{ $car->model }}</h5>
                <p class="card-text">
                    Госномер: {{ $car->plate_number }}<br>
                    Статус: <strong>{{ $car->status }}</strong><br>
                    {{ $car->characteristics }}
                </p>
                @if($car->status === 'доступен')
                    <a href="{{ route('booking.create', $car->id) }}" class="btn btn-primary w-100">
                        Забронировать
                    </a>
                @else
                    <button class="btn btn-secondary w-100" disabled>Недоступен</button>
                @endif
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection
