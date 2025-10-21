<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Главная страница — список автомобилей
     */
    public function index()
    {
        $cars = Car::all();
        return view('booking.index', compact('cars'));
    }

    /**
     * Форма оформления заявки
     */
    public function create(Car $car)
    {
        return view('booking.form', compact('car'));
    }

    /**
     * Сохранение заявки
     */
    public function store(Request $request, Car $car)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:15',
        ]);

        $user = Auth::user();
        $days = $request->days;
        $pricePerDay = 3000; // например, можно хранить в модели Car
        $total = $pricePerDay * $days;

        // скидка 15% при заказе от 10 дней
        if ($days >= 10) {
            $total = round($total * 0.85);
        }

        $booking = Booking::create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'booking_date' => now(),
            'status' => 'ожидание',
            'days' => $days,
            'total_price' => $total,
        ]);

        return redirect()->route('booking.check', $booking->id);
    }

    /**
     * Отображение страницы с итоговым “чеком”
     */
    public function check(Booking $booking)
    {
        $booking->load('car', 'user');
        return view('booking.check', compact('booking'));
    }

    /**
     * Мои заявки (для вошедшего пользователя)
     */
    public function my()
    {
        $bookings = Booking::with('car')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('booking.my', compact('bookings'));
    }
}
