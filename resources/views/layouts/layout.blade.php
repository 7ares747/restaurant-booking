<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container ">
    <div class="row">
        <h2 class="pb-3 pt-3">Сайт- Таймер</h2>
        @auth
            @if(auth()->user()->isAdmin())

                    <h2>Привет, администратор {{auth()->user()->name}}</h2>

                    <ul class="list-unstyled">
                        <li>
                            <a href="{{route('admin.dashboard')}}" class="text-decoration-none">Админ-панель</a>
                            <a href="{{route('admin.table.index')}}" class="m-2 text-decoration-none">Управление столиками</a>
                        </li>
                    </ul>

            @endif
            <div>
                <h2>Привет, {{auth()->user()->name}}</h2>
                <a href="{{route('bookings.create')}}" class="m-2 text-decoration-none h2">Забронировать</a>
                <a href="{{route('bookings.my')}}" class="m-2 text-decoration-none h2">Мои брони</a>
                <form method="POST" action="{{route('logout')}}">
                    @csrf
                    <button class="mt-3" type="submit">
                        Выйти
                    </button>
                </form>
            </div>
        @else
        <a class="mt-3" href="{{route('login')}}">
            <button class="mt-3" type="submit">
                Войти
            </button>
        </a>
        @endauth
    </div>
</div>
@yield('content')
</body>
</html>
