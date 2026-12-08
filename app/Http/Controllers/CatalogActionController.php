<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogActionController extends Controller
{
    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = DB::table('products')
            ->where('id', $validated['product_id'])
            ->first();

        if (
            $product->availability_mode !== 'automatic' ||
            (int) $product->stock_quantity <= 0
        ) {
            return back()->with('error', 'This product is currently unavailable.');
        }

        $customerId = $request->session()->get('customer_id');
        $sessionToken = $request->session()->getId();

        $result = DB::transaction(function () use (
            $customerId,
            $sessionToken,
            $product
        ) {
            // Find the customer's cart or the guest's session cart.
            if ($customerId) {
                $cart = DB::table('carts')
                    ->where('customer_id', $customerId)
                    ->first();

                if (!$cart) {
                    $cartId = DB::table('carts')->insertGetId([
                        'customer_id' => $customerId,
                        'session_token' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $cartId = $cart->id;
                }
            } else {
                $cart = DB::table('carts')
                    ->whereNull('customer_id')
                    ->where('session_token', $sessionToken)
                    ->first();

                if (!$cart) {
                    $cartId = DB::table('carts')->insertGetId([
                        'customer_id' => null,
                        'session_token' => $sessionToken,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $cartId = $cart->id;
                }
            }

            // Find an existing cart item for this product.
            $cartItem = DB::table('cart_items')
                ->where('cart_id', $cartId)
                ->where('product_id', $product->id)
                ->whereNull('combination_id')
                ->first();

            if ($cartItem) {
                $newQuantity = $cartItem->quantity + 1;

                if ($newQuantity > $product->stock_quantity) {
                    return false;
                }

                DB::table('cart_items')
                    ->where('id', $cartItem->id)
                    ->update([
                        'quantity' => $newQuantity,
                    ]);
            } else {
                DB::table('cart_items')->insert([
                    'cart_id' => $cartId,
                    'product_id' => $product->id,
                    'combination_id' => null,
                    'quantity' => 1,
                ]);
            }

            DB::table('carts')
                ->where('id', $cartId)
                ->update(['updated_at' => now()]);

            return true;
        });

        if (!$result) {
            return back()->with('error', 'You cannot add more than the available stock.');
        }

        return back()->with('success', 'Product added to cart.');
    }

    public function toggleWishlist(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $customerId = $request->session()->get('customer_id');

        // Guests must log in before using the wishlist.
        if (!$customerId) {
            return redirect()->guest(route('login'));
        }

        $wishlist = DB::table('wishlists')
            ->where('customer_id', $customerId)
            ->first();

        if (!$wishlist) {
            $wishlistId = DB::table('wishlists')->insertGetId([
                'customer_id' => $customerId,
            ]);
        } else {
            $wishlistId = $wishlist->id;
        }

        $existingItem = DB::table('wishlist_items')
            ->where('wishlist_id', $wishlistId)
            ->where('product_id', $validated['product_id'])
            ->first();

        if ($existingItem) {
            DB::table('wishlist_items')
                ->where('id', $existingItem->id)
                ->delete();

            return back()->with('success', 'Product removed from wishlist.');
        }

        DB::table('wishlist_items')->insert([
            'wishlist_id' => $wishlistId,
            'product_id' => $validated['product_id'],
        ]);

        return back()->with('success', 'Product added to wishlist.');
    }
}