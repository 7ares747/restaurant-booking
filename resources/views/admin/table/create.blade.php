@extends('layouts.layout')

@section('content')
    <div class="container">
        <div class="row">
            <h2>Добавить столик</h2>
            <form method="POST" action="{{route('admin.table.store')}}">
                @csrf
                <div class="mb-3">
                    <label for="number" class="form-label">Номер столика</label>
                    <input type="text" name="number" class="form-control @error('number') is-invalid @enderror" id="number" placeholder="Выберите номер столика" value="{{old('number')}}" required>
                    @error('number')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="seats" class="form-label">Кол-во мест</label>
                    <input type="number" name="seats" class="form-control @error('seats') is-invalid @enderror" id="seats" placeholder="Выберите кол-во мест" value="{{old('seats')}}" required>
                    @error('seats')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">Имя</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Имя" value="{{old('name')}}" required>
                    @error('name')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Описание (необязательно)</label>
                    <input type="text" name="description" class="form-control @error('description') is-invalid @enderror" id="description" placeholder="Столик у окна..." value="{{old('description')}}">
                    @error('description')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="{{route('admin.table.index')}}" class="btn btn-primary">Отмена</a>
            </form>
        </div>
    </div>
@endsection
