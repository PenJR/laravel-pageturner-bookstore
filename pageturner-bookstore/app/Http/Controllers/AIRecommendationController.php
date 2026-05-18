<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AI\RecommendationService;
use App\Jobs\ProcessRecommendationJob;
use Illuminate\Support\Facades\Auth;

class AIRecommendationController extends Controller
{
    public function recommend(Request $request, RecommendationService $rec)
    {
        $data = $request->validate(['query'=>'required|string|max:500']);

        // For demo: synchronous fast path; otherwise dispatch job
        $results = $rec->recommend($data['query'], 10);

        ProcessRecommendationJob::dispatch(Auth::id(), $data['query']);

        $payload = array_values(array_map(function (array $row) {
            $book = $row['book'] ?? null;

            return [
                'book' => $book ? [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'price' => $book->price,
                    'category' => $book->category?->name,
                ] : null,
                'score' => $row['score'] ?? null,
            ];
        }, $results));

        return response()->json(['results' => $payload]);
    }
}
