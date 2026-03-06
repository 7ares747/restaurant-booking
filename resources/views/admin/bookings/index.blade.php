@extends('layouts.layout')

@section('content')
    <div class="container">
        <div class="row">
            <h2>Управление бронями</h2>
            @if(session('success'))
                <div class="alert alert-success">{{session('success')}}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{session('error')}}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Столик</th>
                        <th>Дата</th>
                        <th>Время</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>{{$booking->id}}</td>
                            <td>
                                {{$booking->user->name ?? 'Неизвестно'}}<br>
                                <small>{{$booking->user->email ?? ''}}</small>
                            </td>
                            <td>{{$booking->table->number ?? 'Удален'}} ({{$booking->table->seats ?? '?'}} мест)</td>
                            <td>{{$booking->booking_date->format('d.m.Y')}}</td>
                            <td>{{$booking->booking_time}}</td>
                            <td>
                                @if($booking->status === 'pending')
                                    <span class="badge bg-warning">Ожидает</span>
                                @elseif($booking->status === 'confirmed')
                                <span class="badge bg-success">Подтвержден</span>
                                    @elseif($booking->status === 'cancelled')
                                <span class="badge bg-danger">Оменен</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    @if($booking->status == 'pending')
                                        <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success" onclick="return confirm('Подтвердить бронь?')">✓</button>
                                        </form>
                                        <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-warning" onclick="return confirm('Отклонить бронь?')">✗</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить бронь?')">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Броней пока нет</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $bookings->links() }}
            </div>
        </div>
    </div>
@endsection
