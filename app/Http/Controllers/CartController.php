<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Display shopping cart
    public function index()
    {
        $cart = session()->get('cart', []);

        $products = Product::whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        return view('cart.index', compact('cart', 'products'));
    }

    // Add product to cart
    public function add(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'nullable|integer|min:1',
        ]);

        if ($product->stock <= 0) {
            return back()->with('error', 'This product is out of stock.');
        }

        $quantity = $validated['quantity'] ?? 1;

        $cart = session()->get('cart', []);

        $currentQuantity = $cart[$product->id] ?? 0;
        $newQuantity = $currentQuantity + $quantity;

        if ($newQuantity > $product->stock) {
            return back()->with(
                'error',
                'You cannot add more than the available stock.'
            );
        }

        $cart[$product->id] = $newQuantity;

        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Product added to your cart!');
    }

    // Update product quantity
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($validated['quantity'] > $product->stock) {
            return back()->with(
                'error',
                'Requested quantity exceeds available stock.'
            );
        }

        $cart = session()->get('cart', []);

        if (!isset($cart[$product->id])) {
            return back()->with('error', 'Product not found in your cart.');
        }

        $cart[$product->id] = $validated['quantity'];

        session()->put('cart', $cart);

        return back()->with('success', 'Cart quantity updated.');
    }

    // Remove individual product
    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);

        unset($cart[$product->id]);

        session()->put('cart', $cart);

        return back()->with('success', 'Product removed from your cart.');
    }

    // Clear entire cart
    public function clear()
    {
        session()->forget('cart');

        return redirect()->route('cart.index')
            ->with('success', 'Your cart has been cleared.');
    }
}