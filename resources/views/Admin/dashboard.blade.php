@extends('layouts.layout')

@section('title', 'Админ‑панель')

@section('content')
<h2 class="mb-4 text-center">Панель администратора</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="mb-3 text-end">
    <a href="{{ route('admin.logout') }}" class="btn btn-outline-danger btn-sm">Выйти</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>ID</th>
            <th>Пользователь</th>
            <th>Телефон</th>
            <th>Автомобиль</th>
            <th>Дней</th>
            <th>Статус</th>
            <th>Действие</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bookings as $booking)
        <tr>
            <td>{{ $booking->id }}</td>
            <td>{{ $booking->user->full_name }}</td>
            <td>{{ $booking->user->phone }}</td>
            <td>{{ $booking->car->brand }} {{ $booking->car->model }}</td>
            <td>{{ $booking->days }}</td>
            <td>
                <span class="badge
                    @if($booking->status === 'подтверждено') bg-success
                    @elseif($booking->status === 'отменено') bg-danger
                    @else bg-secondary @endif">
                    {{ ucfirst($booking->status) }}
                </span>
            </td>
            <td>
                <form method="POST"
                      action="{{ route('admin.booking.status', $booking->id) }}"
                      class="d-flex gap-1">
                    @csrf
                    <select name="status" class="form-select form-select-sm">
                        <option value="ожидание">ожидание</option>
                        <option value="подтверждено">подтверждено</option>
                        <option value="отменено">отменено</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">OK</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
