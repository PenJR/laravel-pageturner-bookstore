<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Common for both roles
        $totalOrders = $user->role === 'customer'
            ? Order::where('user_id', $user->id)->count()
            : Order::count();

        $recentOrders = $user->role === 'customer'
            ? Order::where('user_id', $user->id)->latest()->take(5)->get()
            : Order::latest()->take(5)->get();

        $data = [
            'user' => $user,
            'totalOrders' => $totalOrders,
            'recentOrders' => $recentOrders,
        ];

        if ($user->role === 'admin') {
            $data = array_merge($data, [
                'totalUsers' => User::count(),
                'totalBooks' => Book::count(),
                'totalCategories' => Category::count(),
                'pendingOrders' => Order::where('status', 'pending')->count(),
                'processingOrders' => Order::where('status', 'processing')->count(),
                'completedOrders' => Order::where('status', 'completed')->count(),
                'recentReviews' => Review::latest()->take(5)->get(),
            ]);
        }

        if ($user->role === 'customer') {
            $data = array_merge($data, [
                'recentBooks' => Book::whereIn(
                    'id',
                    $recentOrders->pluck('book_id')->flatten()
                )->get(),
                'userReviews' => Review::where('user_id', $user->id)->latest()->take(5)->get(),
            ]);
        }

        return view('dashboard', $data);
    }
}