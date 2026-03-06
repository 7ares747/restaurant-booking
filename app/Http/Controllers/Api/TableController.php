<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function available(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
        ]);

        $bookedTableIds = Booking::where('booking_date', $request->date)
            ->where('booking_time', $request->time)
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('table_id');

        $availableTables = Table::where('is_active', true)
            ->whereNotIn('id', $bookedTableIds)
            ->get(['id', 'number', 'seats', 'description']);
        return response()->json($availableTables);
    }
}
