@extends('layouts.layout')

@section('content')
    <div class="container">
        <h2>Мои брони</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Столик</th>
                <th>Дата</th>
                <th>Время</th>
                <th>Гостей</th>
                <th>Статус</th>
            </tr>
            </thead>
            <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>{{ $booking->table->number ?? 'Удалён' }}</td>
                    <td>{{ $booking->booking_date }}</td>
                    <td>{{ $booking->booking_time }}</td>
                    <td>{{ $booking->guests_count }}</td>
                    <td>
                        @if($booking->status == 'pending')
                            <span class="badge bg-warning">Ожидает</span>
                        @elseif($booking->status == 'confirmed')
                            <span class="badge bg-success">Подтверждён</span>
                        @elseif($booking->status == 'cancelled')
                            <span class="badge bg-danger">Отменён</span>
                        @else
                            <span class="badge bg-secondary">{{ $booking->status }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">У вас пока нет броней</td>
                </tr>
            @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $bookings->links() }}
        </div>
    </div>
@endsection
