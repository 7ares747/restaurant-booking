@extends('layouts.layout')
@section('content')
    <div class="container">
        <div class="row">
            <h2>Админ-панель</h2>
            <div class="content">
                <h2>Всего пользователей</h2>
                <h2>{{$totalUsers}}</h2>
            </div>
            <div class="content">
                <h2>Всего администраторов</h2>
                <h2>{{$totalAdmins}}</h2>
            </div>
            <div class="content">
                <h2>Всего пользователей</h2>
                <h2>{{$regularUsers}}</h2>
            </div>
            <a href="{{route('admin.users')}}">Управление пользователями</a>
        </div>
    </div>
@endsection
