<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{

    /**
     * CUSTOMER: View own orders
     */
    public function index()
    {
        $orders = auth()->user()
            ->orders()
            ->with('orderItems.book')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }


    /**
     * ADMIN: View all orders
     */
    public function adminIndex()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $orders = Order::with('user', 'orderItems.book')
            ->latest()
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }


    /**
     * CUSTOMER OR ADMIN: View order
     */
    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $order->load('orderItems.book');

        return view('orders.show', compact('order'));
    }


    /**
     * CUSTOMER: Place order
     */
    public function store(Request $request)
    {

        $request->validate([
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->stock_quantity < $request->quantity) {
            return back()->with('error', 'Not enough stock.');
        }

        DB::beginTransaction();

        try {

            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $book->price * $request->quantity,
                'status' => 'pending'
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $book->id,
                'quantity' => $request->quantity,
                'unit_price' => $book->price
            ]);

            $book->decrement('stock_quantity', $request->quantity);

            DB::commit();

            // send notifications
            $user = auth()->user();
            \Illuminate\Support\Facades\Notification::send($user, new \App\Notifications\OrderNotification($order, 'placed'));

            // alert admins as well
            \App\Notifications\AdminAlertNotification::sendToAdmins("New order #{$order->id} placed by {$user->name}.");

            return redirect()->route('orders.index')
                ->with('success', 'Order placed successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', 'Order failed.');

        }

    }


    /**
     * ADMIN: Update order status
     */
    public function update(Request $request, Order $order)
    {

        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        // notify the order owner about the status change
        \Illuminate\Support\Facades\Notification::send($order->user, new \App\Notifications\OrderNotification($order, 'status_updated'));

        return back()->with('success', 'Order status updated.');
    }

    


    /**
     * CUSTOMER: Cancel order
     */
    public function destroy(Order $order)
    {

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be cancelled.');
        }

        DB::beginTransaction();

        try {

            foreach ($order->orderItems as $item) {
                $item->book->increment('stock_quantity', $item->quantity);
            }

            $order->delete();

            DB::commit();

            return redirect()->route('orders.index')
                ->with('success', 'Order cancelled.');

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with('error', 'Cancellation failed.');

        }

    }

}