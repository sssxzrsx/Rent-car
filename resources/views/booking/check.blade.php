@extends('layouts.layout')

@section('title', 'Чек заявки')

@section('content')
<h2>Чек по заявке №{{ $booking->id }}</h2>

<ul class="list-group mb-3">
    <li class="list-group-item"><strong>Автомобиль:</strong> {{ $booking->car->brand }} {{ $booking->car->model }}</li>
    <li class="list-group-item"><strong>Дней аренды:</strong> {{ $booking->days }}</li>
    <li class="list-group-item"><strong>Сумма к оплате:</strong> {{ $booking->total_price }} ₽</li>
    <li class="list-group-item"><strong>Дата бронирования:</strong> {{ $booking->booking_date }}</li>
    <li class="list-group-item"><strong>Статус:</strong> {{ $booking->status }}</li>
</ul>

<a href="{{ route('booking.my') }}" class="btn btn-primary">Мои заявки</a>
@endsection
