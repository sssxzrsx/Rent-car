@extends('layouts.layout')

@section('title', 'Мои заявки')

@section('content')
<h2>Мои заявки</h2>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Автомобиль</th>
            <th>Дата</th>
            <th>Дней</th>
            <th>Сумма</th>
            <th>Статус</th>
        </tr>
    </thead>
    <tbody>
    @forelse($bookings as $booking)
        <tr>
            <td>{{ $booking->id }}</td>
            <td>{{ $booking->car->brand }} {{ $booking->car->model }}</td>
            <td>{{ $booking->booking_date }}</td>
            <td>{{ $booking->days }}</td>
            <td>{{ $booking->total_price }} ₽</td>
            <td>{{ $booking->status }}</td>
        </tr>
    @empty
        <tr><td colspan="6">Вы ещё не оформляли заявки</td></tr>
    @endforelse
    </tbody>
</table>
@endsection
