<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $bookings = Booking::with('user', 'car')->orderByDesc('created_at')->get();

        return view('admin.dashboard', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'status' => 'required|in:ожидание,подтверждено,отменено',
        ]);

        $booking->update(['status' => $request->status]);

        return back()->with('success', 'Статус заявки обновлён.');
    }
}
