@extends('welcome')

@section('title', 'Добавить книгу')

@section('content')
    <h2>Добавить книгу</h2>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('book') }}">
        @csrf

        <div>
            <label>Название</label><br>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>

        <div>
            <label>Автор</label><br>
            <input type="text" name="author" value="{{ old('author') }}">
        </div>

        <div>
            <label>Жанр</label><br>
            <input type="text" name="genre" value="{{ old('genre') }}">
        </div>

        <div>
            <label>Год издания</label><br>
            <input type="number" name="year" value="{{ old('year') }}">
        </div>

        <button type="submit">Сохранить</button>
    </form>
    <a href="{{ route('books') }}"> <- назад </a>
@endsection
