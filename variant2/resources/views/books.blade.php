@extends('welcome')

@section('title', 'Все книги')

@section('content')
    <h2>Список книг</h2>

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        @foreach ($books as $book)
            @php
                $bookRents = $rents->where('book_id', $book->id);
            @endphp


            <div
                style="
                border: 1px solid black;
                padding: 15px;
                width: 250px;
            ">

                <h3>{{ $book->name }}</h3>

                <p><strong>Автор:</strong> {{ $book->author }}</p>
                <p><strong>Жанр:</strong> {{ $book->genre }}</p>
                <p><strong>Год:</strong> {{ $book->year }}</p>

                @if($bookRents->isNotEmpty())
                    @foreach($bookRents as $rent)
                        <p><strong>Аренда с:</strong> {{ $rent->start_date }}</p>
                        <p><strong>Аренда до:</strong> {{ $rent->end_date }}</p>
                    @endforeach
                @else
                    <p><strong>Статус:</strong> свободна</p>
                    <a href="{{ route('rent-book.form', $book->id) }}">
                        Арендовать книгу
                    </a>
                @endif
            </div>

        @endforeach
    </div>

    @if(auth()->check() && auth()->user()->role == 1)
        <br>
        <a href="{{ route('book.form') }}">Добавить книгу</a>
    @endif
@endsection
