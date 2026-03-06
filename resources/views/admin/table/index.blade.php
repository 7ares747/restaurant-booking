@extends('layouts.layout')

@section('content')
    <div class="container">
        <div class="row">
            <h2>Управление столиками</h2>
            <a href="{{route('admin.table.create')}}" class="btn btn-primary">Добавить столик</a>
            @if(session('success'))
                <div class="alert alert-success">{{session('success')}}</div>
            @endif
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Номер</th>
                    <th>Мест</th>
                    <th>Описание</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse($tables as $table)
                <tr>
                    <td>{{$table->id}}</td>
                    <td>{{$table->number}}</td>
                    <td>{{$table->seats}}</td>
                    <td>{{$table->description ?? '-'}}</td>
                    <td>
                        @if($table->is_active)
                            <span class="badge bg-success">Активен</span>
                        @else
                            <span class="badge bg-success">Неактивен</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{route('admin.table.edit', $table)}}" class="btn btn-warning">Редактировать
                        </a>
                        <form method="POST" action="{{route('admin.table.destroy', $table)}}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Удалить?')">Удалить</button>
                        </form>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Столиков пока нет</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{$tables->links()}}
    </div>
@endsection
