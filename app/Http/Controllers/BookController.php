<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Models\Book;
use Inertia\Inertia;

class BookController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $books = Book::query()
            ->with(['ratings' => function($query) {
                $query->where('user_id', auth()->id());
            }])
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($book) {
                return [
                    'id' => $book->id,
                    'name' => $book->name,
                    'desc' => $book->desc,
                    'cover' => $book->cover,
                    'rating' => $book->rating,
                    'user_rating' => $book->ratings->first()?->score ?? 0,
                    'genre' => $book->genre,
                    'user_id' => $book->user_id,
                    'adult' => (bool) $book->adult
                ];
            });;

        return Inertia::render('Books/Index', [
            'books' => $books,
        ]);
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->validated();

        $data['user_id'] = auth()->id();

        Book::create($data);;

    }

    public function update(UpdateBookRequest $request, Book $book)
    {

        $this->authorize('update', $book);

        $book->update($request->validated());

    }

    public function destroy(Book $book)
    {
        $this->authorize('delete', $book);

        $book->ratings()->delete();

        $book->delete();

        return redirect()->back();
    }

    public function resetRatings(){
        Book::query()->update(['rating' => 0]);
    }

    public function myBooks()
    {
        $books = auth()->user()->books()
            ->with(['ratings' => function($query) {
                $query->where('user_id', auth()->id());
            }])->orderBy('id', 'desc')->get()
            ->map(function ($book) {
                return [
                    'id'          => $book->id,
                    'name'        => $book->name,
                    'desc'        => $book->desc,
                    'cover'       => $book->cover,
                    'rating'      => $book->rating ?? 0,
                    'user_rating' => $book->ratings->first()?->score ?? 0,
                    'genre'       => $book->genre,
                    'user_id'     => $book->user_id,
                    'adult' => (bool) $book->adult
                ];
            });

        return inertia('Books/MyBooks', [
            'books' => $books
        ]);
    }

    public function rate(Request $request, Book $book)
    {

        $book->ratings()->updateOrCreate(
            ['user_id' => auth()->id()],
            ['score' => $request->score]
        );

        $average = $book->ratings()->avg('score');

        $book->update([
            'rating' => round($average, 1)
        ]);

        return redirect()->back();
    }
}
