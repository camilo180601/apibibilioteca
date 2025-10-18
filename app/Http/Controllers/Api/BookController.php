<?php

namespace App\Http\Controllers\Api;

use App\Models\Book;
use App\Http\Requests\BookRequest;
use App\Http\Resources\BookResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookController extends Controller {
    public function index() {
        $books = Book::with('author')->latest()->paginate(10);
        return BookResource::collection($books);
    }
    public function store(BookRequest $req) {
        $data = $req->validated();
        $data['available'] = $data['stock'];
        return new BookResource(Book::create($data)->load('author'));
    }
    public function show(Book $book){ return new BookResource($book->load('author')); }
    public function update(BookRequest $req, Book $book){
        $oldStock = $book->stock;
        $book->update($req->validated());
        // Ajuste de disponibilidad si cambia stock (manteniendo préstamos en curso)
        if ($book->stock !== $oldStock) {
            $used = $oldStock - $book->available; // copias prestadas
            $book->available = max($book->stock - $used, 0);
            $book->save();
        }
        return new BookResource($book->fresh('author'));
    }
    public function destroy(Book $book){ $book->delete(); return response()->noContent(); }
}
