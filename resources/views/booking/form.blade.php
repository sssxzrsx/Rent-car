@extends('layouts.layout')

@section('title', 'Оформление заявки')

@section('content')
<h2>Оформление заявки на {{ $car->brand }} {{ $car->model }}</h2>

<form action="{{ route('booking.store', $car->id) }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="days" class="form-label">Количество дней (1–15)</label>
        <input type="number" min="1" max="15" name="days" id="days" value="1" class="form-control" required>
    </div>

    <div class="d-grid">
        <button type="submit" class="btn btn-success">Оформить</button>
    </div>
</form>
@endsection
