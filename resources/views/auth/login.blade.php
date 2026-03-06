@extends('layouts.layout')
@section('content')
    <div class="container">
        <div class="row">
            <h2>Авторизация</h2>
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <div>{{$error}}</div>
                    @endforeach
                </div>
            @endif
            <form method="POST" action="{{route('login')}}">
                @csrf

                <div class="form">
                    <div class="mb-3">
                        <label for="login" class="form-label">Логин</label>
                        <input type="text" name="login" class="form-control @error('login') is-invalid @enderror" id="login" placeholder="Логин" value="{{old('login')}}" required>
                        @error('login')
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="password" value="{{old('password')}}" required>
                        @error('password')
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="form-check">
                        <label for="remember" class="form-check-label">Запомнить меня</label>
                        <input type="checkbox" name="remember" id="password">
                    </div>
                    <button type="submit" class="btn btn-warning">
                        Войти
                    </button>
                    <a href="{{route('register')}}">Не зарегистрированы?</a>
                </div>
            </form>

        </div>
    </div>
@endsection
