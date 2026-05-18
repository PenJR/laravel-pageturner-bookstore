<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $query = Book::query()
            ->with(['category:id,name'])
            ->orderBy('id');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('fields')) {
            $fields = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('fields')))));
            $allowed = ['id', 'title', 'author', 'isbn', 'price', 'stock_quantity', 'description', 'category_id', 'created_at'];
            $select = array_values(array_intersect($fields, $allowed));
            if ($select !== []) {
                if (! in_array('id', $select, true)) {
                    array_unshift($select, 'id');
                }
                $query->select($select);
            }
        }

        $paginator = $query->cursorPaginate($perPage);

        return response()->json([
            'data' => $paginator->items(),
            'meta' => [
                'path' => $paginator->path(),
                'per_page' => $paginator->perPage(),
                'next_cursor' => $paginator->nextCursor()?->encode(),
                'prev_cursor' => $paginator->previousCursor()?->encode(),
                'has_more' => $paginator->hasMorePages(),
            ],
        ]);
    }

    public function show(Book $book)
    {
        $book->load('category:id,name');

        return response()->json(['data' => $book]);
    }
}
