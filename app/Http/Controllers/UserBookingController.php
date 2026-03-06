<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserBookingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Страница с формой бронирования
    public function create()
    {
        return view('admin.bookings.create');
    }

    // Обработка бронирования
    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_id' => 'required|exists:tables,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|date_format:H:i',
            'guests_count' => 'required|integer|min:1|max:20',
        ]);

        // Проверка, не занят ли столик
        $isBooked = Booking::where('table_id', $validated['table_id'])
            ->where('booking_date', $validated['booking_date'])
            ->where('booking_time', $validated['booking_time'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($isBooked) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Этот столик только что заняли'
                ], 422);
            }
            return back()->with('error', 'Этот столик только что заняли');
        }

        // Создание брони
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'table_id' => $validated['table_id'],
            'booking_date' => $validated['booking_date'],
            'booking_time' => $validated['booking_time'],
            'guests_count' => $validated['guests_count'],
            'status' => 'pending',
        ]);

        // Ответ для AJAX
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Бронь успешно создана!',
                'booking' => $booking
            ]);
        }

        // Обычный редирект
        return redirect()->route('bookings.my')->with('success', 'Заявка отправлена администратору');
    }

    // Страница "Мои брони" (добавим позже)
    public function myBookings()
    {
        $bookings = Auth::user()->bookings()->with('table')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.bookings.my-bookings', compact('bookings'));
    }
}
