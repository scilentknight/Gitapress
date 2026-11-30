<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\CentralLogics\Helpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function get_books()
    {
        try {
            $books = Book::active()
                ->with('category', 'guru', 'language')
                ->get();

            return response()->json([
                'success' => true,
                'books' => $books
            ], 200);

        } catch (\Throwable $e) {
            Log::error('Failed to fetch books', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get books.'
            ], 500);
        }
    }

    public function get_books_by_category()
    {
        try {
            $categories = Category::with([
                'books' => function ($query) {
                    $query->active()->with('guru', 'language');
                }
            ])->get();

            $result = $categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->category_name,
                    'book_count' => $category->books->count(),
                    'books' => $category->books,
                ];
            });

            return response()->json([
                'success' => true,
                'books_by_categories' => $result
            ], 200);

        } catch (\Throwable $e) {
            Log::error('Failed to fetch category-wise books', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get categories and books.'
            ], 500);
        }
    }

    /**
     * Admin API: Upload Book
     */
    public function upload_book(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_code' => 'nullable|string|max:100',
            'book_name' => 'required|string|max:255',
            'book_cover' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'book_file' => 'nullable|mimes:pdf|max:20480',
            'category_id' => 'nullable|integer|exists:categories,id',
            'guru_id' => 'nullable|integer|exists:gurus,id',
            'language_id' => 'nullable|integer|exists:languages,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        $bookCover = null;
        $bookFile = null;

        try {
            $book = new Book();

            $book->book_code = $request->book_code;
            $book->book_name = $request->book_name;
            $book->category_id = $request->category_id;
            $book->guru_id = $request->guru_id;
            $book->language_id = $request->language_id;
            $book->status = 1;

            if ($request->hasFile('book_cover')) {
                $bookCover = Helpers::upload_file(
                    dir: 'backend/book_covers/',
                    file: $request->file('book_cover')
                );
            }

            if ($request->hasFile('book_file')) {
                $bookFile = Helpers::upload_file(
                    dir: 'backend/books/',
                    file: $request->file('book_file')
                );
            }

            $book->book_cover = $bookCover;
            $book->book_file = $bookFile;

            $book->save();

            $book->load('category', 'guru', 'language');

            return response()->json([
                'success' => true,
                'message' => 'Book uploaded successfully.',
                'book' => $book
            ], 201);

        } catch (\Throwable $e) {
            Log::error('Book upload failed', [
                'error' => $e->getMessage()
            ]);

            if ($bookCover) {
                Helpers::check_and_delete_file(
                    dir: 'backend/book_covers/',
                    old_file: $bookCover
                );
            }

            if ($bookFile) {
                Helpers::check_and_delete_file(
                    dir: 'backend/books/',
                    old_file: $bookFile
                );
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload book.',
                'error' => config('app.debug')
                    ? $e->getMessage()
                    : null
            ], 500);
        }
    }
}
