<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function add(Request $request, Book $book)
{
    $request->validate([
        'quantity' => 'required|integer|min:1'
    ]);

    $cart = auth()->user()->cart;

    if (!$cart) {
        $cart = Cart::create([
            'user_id' => auth()->id()
        ]);
    }

    $item = $cart->items()->where('book_id', $book->id)->first();

    if ($item) {
        $item->quantity += $request->quantity; // bulk add
        $item->save();
    } else {
        $cart->items()->create([
            'book_id' => $book->id,
            'quantity' => $request->quantity
        ]);
    }

    return back()->with('success', 'Book added to cart!');
}

public function index()
{
    $cart = auth()->user()->cart;

    return view('cart.index', compact('cart'));
}

public function update(Request $request)
{
    // validate the incoming quantities array
    $validated = $request->validate([
        'quantities' => 'nullable|array',
        'quantities.*' => 'integer|min:0',
    ]);

    foreach ($validated['quantities'] ?? [] as $itemId => $quantity) {
        // ensure item exists and belongs to this user
        $item = CartItem::find($itemId);
        if (! $item || ! $item->cart || $item->cart->user_id !== auth()->id()) {
            continue;
        }

        if ($quantity === 0) {
            // remove item when quantity set to zero
            $item->delete();
            continue;
        }

        // guard against overselling
        if ($quantity > $item->book->stock_quantity) {
            // skip invalid quantity, optionally flash a warning
            session()->flash('error', "Cannot set quantity of '{$item->book->title}' higher than available stock.");
            continue;
        }

        $item->quantity = $quantity;
        $item->save();
    }

    return back()->with('success', 'Cart updated!');
}

public function checkout(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'address' => 'required|string|max:255',
    ]);

    // Save the address if user doesn't have one
    if (!$user->address) {
        $user->update(['address' => $request->address]);
    }

    $cart = $user->cart;

    if (!$cart || $cart->items->isEmpty()) {
        return back()->with('error', 'Your cart is empty.');
    }

    DB::transaction(function () use ($cart, $user) {
        $total = 0;

        foreach ($cart->items as $item) {
            $total += $item->book->price * $item->quantity;
        }

        $order = Order::create([
            'user_id' => $user->id,
            'total_amount' => $total,
            'status' => 'pending'
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'book_id' => $item->book_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->book->price
            ]);

            $item->book->decrement('stock_quantity', $item->quantity);
        }

        $cart->items()->delete();
    });

    return redirect()->route('orders.index')
        ->with('success', 'Order placed successfully!');
}
public function remove($id)
{
    $item = CartItem::findOrFail($id);
    if ($item->cart->user_id !== auth()->id()) abort(403);
    $item->delete();
    return back()->with('success', 'Item removed from cart.');
}

}
