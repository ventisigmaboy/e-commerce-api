<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Get user's cart with all items
     */
    public function index(Request $request)
    {
        $cart = $this->getOrCreateCart($request->user());
        
        $cart->load(['items.product']);

        return response()->json([
            'cart' => [
                'id' => $cart->id,
                'items' => $cart->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'product_id' => $item->product_id,
                        'product_name' => $item->product->name,
                        'product_image' => $item->product->image,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'subtotal' => $item->subtotal,
                    ];
                }),
                'total_quantity' => $cart->total_quantity,
                'total' => $cart->total,
            ]
        ]);
    }

    /**
     * Add item to cart
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Check if product has enough stock
        if ($product->stock < $request->quantity) {
            return response()->json([
                'message' => 'Insufficient stock available',
                'available_stock' => $product->stock
            ], 400);
        }

        $cart = $this->getOrCreateCart($request->user());

        // Check if item already exists in cart
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            // Update quantity if item exists
            $newQuantity = $cartItem->quantity + $request->quantity;
            
            if ($product->stock < $newQuantity) {
                return response()->json([
                    'message' => 'Cannot add more items. Insufficient stock',
                    'available_stock' => $product->stock,
                    'current_cart_quantity' => $cartItem->quantity
                ], 400);
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Create new cart item
            $cartItem = $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
            ]);
        }

        $cart->load(['items.product']);

        return response()->json([
            'message' => 'Item added to cart successfully',
            'cart_item' => $cartItem,
            'cart' => [
                'total_quantity' => $cart->total_quantity,
                'total' => $cart->total,
            ]
        ], 201);
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->getOrCreateCart($request->user());
        $cartItem = $cart->items()->findOrFail($itemId);

        // Check stock availability
        if ($cartItem->product->stock < $request->quantity) {
            return response()->json([
                'message' => 'Insufficient stock available',
                'available_stock' => $cartItem->product->stock
            ], 400);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        $cart->load(['items.product']);

        return response()->json([
            'message' => 'Cart item updated successfully',
            'cart_item' => $cartItem,
            'cart' => [
                'total_quantity' => $cart->total_quantity,
                'total' => $cart->total,
            ]
        ]);
    }

    /**
     * Remove item from cart
     */
    public function destroy(Request $request, $itemId)
    {
        $cart = $this->getOrCreateCart($request->user());
        $cartItem = $cart->items()->findOrFail($itemId);

        $cartItem->delete();

        $cart->load(['items.product']);

        return response()->json([
            'message' => 'Item removed from cart successfully',
            'cart' => [
                'total_quantity' => $cart->total_quantity,
                'total' => $cart->total,
            ]
        ]);
    }

    /**
     * Clear all items from cart
     */
    public function clear(Request $request)
    {
        $cart = $this->getOrCreateCart($request->user());
        $cart->items()->delete();

        return response()->json([
            'message' => 'Cart cleared successfully'
        ]);
    }

    /**
     * Get or create cart for user
     */
    private function getOrCreateCart($user)
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }
}
