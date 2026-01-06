<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookRent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function createBook(Request $request){
        if(!auth()->user()->role == 1){
            return back()->withErrors(['message' => 'You are not allowed to create books']);
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|date_format:Y',
        ]);

        Book::create($validated);

        return redirect('/books');
    }

    public function rentBook(Request $request, $book){
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d',
        ]);

        $validated['book_id'] = $book;

        BookRent::create($validated);

        return redirect('/books');
    }

}
