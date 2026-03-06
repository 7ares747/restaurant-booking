<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    // Список всех броней (для админа)
    public function index()
    {
        $bookings = Booking::with(['user', 'table'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.bookings.index', compact('bookings'));
    }

    // Подтвердить бронь
    public function approve(Booking $booking)
    {
        $booking->update(['status' => 'confirmed']);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Бронь подтверждена');
    }

    // Отклонить бронь
    public function reject(Booking $booking)
    {
        $booking->update(['status' => 'cancelled']);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Бронь отклонена');
    }

    // Удалить бронь
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Бронь удалена');
    }
}
