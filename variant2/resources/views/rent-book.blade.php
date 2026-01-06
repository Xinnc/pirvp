@extends('welcome')

@section('title', 'Аренда книги')

@section('content')
    <h2>Арендовать книгу</h2>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('rentBook', $book->id) }}">
        @csrf

        <div>
            <label>Пользователь</label><br>
            <select name="user_id">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">
                        {{ $user->login }} (ID: {{ $user->id }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Дата начала аренды</label><br>
            <input type="date" name="start_date">
        </div>

        <div>
            <label>Дата конца аренды</label><br>
            <input type="date" name="end_date">
        </div>

        <button type="submit">Арендовать</button>
    </form>
@endsection
