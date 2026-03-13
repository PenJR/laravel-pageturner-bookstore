<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Store or update a book review
     */
    public function store(Request $request, Book $book)
    {
        $user = auth()->user();

        // Check if user has purchased this book
        $hasPurchased = Order::where('user_id', $user->id)
            ->whereIn('status', ['approved','completed'])
            ->whereHas('orderItems', function ($query) use ($book) {
                $query->where('book_id', $book->id);
            })
            ->exists();

        if (!$hasPurchased) {
            return redirect()->route('books.show', $book)
                ->with('error', 'You can only review books you have purchased.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $validated['user_id'] = $user->id;
        $validated['book_id'] = $book->id;

        // Check if the user already reviewed this book
        $existingReview = Review::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->first();

        if ($existingReview) {
            $existingReview->update($validated);
            $message = 'Review updated successfully!';
            // optionally notify admins about an update? skip for now
        } else {
            $review = Review::create($validated);
            $message = 'Review submitted successfully!';

            // notify all admins of the new review
            $admins = \App\Models\User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                \Illuminate\Support\Facades\Notification::send($admins, new \App\Notifications\ReviewNotification($review));
            }
        }

        return redirect()->route('books.show', $book)
            ->with('success', $message);
    }

    /**
     * Delete a review
     */
    public function destroy(Review $review)
    {
        $user = auth()->user();

        if ($user->id !== $review->user_id && !$user->isAdmin()) {
            abort(403);
        }

        $book = $review->book;
        $review->delete();

        return redirect()->route('books.show', $book)
            ->with('success', 'Review deleted successfully!');
    }
}