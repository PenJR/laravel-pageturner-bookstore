<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();

        $recentOrders = Order::latest()->take(5)->get();
        $recentReviews = Review::latest()->take(5)->get();

        $pendingOrders = Order::where('status','pending')->count();
        $processingOrders = Order::where('status','processing')->count();
        $completedOrders = Order::where('status','completed')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalBooks',
            'totalCategories',
            'totalOrders',
            'recentOrders',
            'recentReviews',
            'pendingOrders',
            'processingOrders',
            'completedOrders'
        ));
    }
}