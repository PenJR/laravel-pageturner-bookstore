@extends('layouts.app')

@section('content')

<div class="container">
    <h1 class="mb-4">Admin Dashboard</h1>

    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card text-white bg-primary p-3">
                <h5>Total Users</h5>
                <h3>{{ $totalUsers }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success p-3">
                <h5>Total Books</h5>
                <h3>{{ $totalBooks }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning p-3">
                <h5>Total Categories</h5>
                <h3>{{ $totalCategories }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-danger p-3">
                <h5>Total Orders</h5>
                <h3>{{ $totalOrders }}</h3>
            </div>
        </div>

    </div>


    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card p-3">
                <h5>Pending Orders</h5>
                <h3>{{ $pendingOrders }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h5>Processing Orders</h5>
                <h3>{{ $processingOrders }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h5>Completed Orders</h5>
                <h3>{{ $completedOrders }}</h3>
            </div>
        </div>

    </div>


    <div class="row">

        <div class="col-md-6">
            <div class="card p-3">
                <h4>Recent Orders</h4>

                <ul class="list-group">
                    @foreach($recentOrders as $order)
                        <li class="list-group-item">
                            Order #{{ $order->id }} — {{ $order->status }}
                        </li>
                    @endforeach
                </ul>

            </div>
        </div>


        <div class="col-md-6">
            <div class="card p-3">
                <h4>Recent Reviews</h4>

                <ul class="list-group">
                    @foreach($recentReviews as $review)
                        <li class="list-group-item">
                            {{ $review->rating }}⭐ - {{ Str::limit($review->comment,50) }}
                        </li>
                    @endforeach
                </ul>

            </div>
        </div>

    </div>

</div>

@endsection