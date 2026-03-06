@extends('layouts.layout')

@section('content')
    <div class="container">
        <div class="row">
            <h2>Список пользователей</h2>
            <table class="table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>name</th>
                    <th>email</th>
                    <th>login</th>
                    <th>password</th>
                    <th>role</th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{$user->id}}</td>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$user->login}}</td>
                        <td>{{$user->password}}</td>
                        <td>
                            @if($user->isAdmin())
                                <span>Администратор</span>
                            @else
                                <span>Пользователь</span>
                            @endif
                        </td>
                        <td>
                            @if($user->id !== auth()->id())
                                <a href="{{route('admin.toggle-admin', $user)}}"
                                   onclick="return confirm('Изменить поль?')">
                                    {{$user->isAdmin() ? 'Снять админа' : 'Назначить админом'}}
                                    @else
                                        <span>Это вы</span>
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            {{$users->links()}}
        </div>
    </div>
@endsection
