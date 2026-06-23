<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Illuminate\Support\Facades\File;

class CartController extends Controller
{
    public function index()
    {
        return view('user.cart', [
            'cartItems' => Cart::getContent(),
            'subtotal'  => (float) Cart::getSubTotal(),
            'total'     => (float) Cart::getTotal(),
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1|max:10',
            'size'       => 'nullable|string',
        ]);

        $product = Product::with(['brand', 'images', 'category'])
            ->findOrFail($request->product_id);

        $cartId = $request->filled('size')
            ? $product->id . '-' . $request->size
            : $product->id;

        $image = $product->featured_image
            ?: $product->images->first()?->image;

        $attributes = [
            'slug'  => $product->slug,
            'image' => $this->imageUrl($image),
            'brand' => $product->brand?->name ?? 'Brand Name',
            'size'  => $request->size,
        ];

        // SAFE DISCOUNT HANDLING
        if ($product->has_category_discount) {

            $attributes['original_price'] = (float) $product->original_price;
            $attributes['discount_label'] = $product->discount_label ?? 'Category Offer';
            $attributes['discount_type']  = 'category';

        } elseif ($product->has_sale_discount) {

            $attributes['original_price'] = (float) $product->original_price;
            $attributes['discount_label'] = $product->discount_label ?? 'Sale';
            $attributes['discount_type']  = 'sale';
            $attributes['sale_price']     = (float) $product->sale_price;
        }

        Cart::add([
            'id'         => $cartId,
            'name'       => $product->title,
            'price'      => (float) $product->final_price,
            'quantity'   => (int) ($request->quantity ?? 1),
            'attributes' => $attributes,
        ]);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Product added to cart!');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        Cart::update($id, [
            'quantity' => [
                'relative' => false,
                'value'    => (int) $request->quantity,
            ],
        ]);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cart updated successfully!');
    }

    public function remove(string $id)
    {
        Cart::remove($id);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Item removed successfully!');
    }

    public function clear()
    {
        Cart::clear();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cart cleared successfully!');
    }

    public function applyCoupon(Request $request)
    {
        return redirect()
            ->route('cart.index')
            ->with('error', 'Invalid coupon code!');
    }

    /*
    |--------------------------------------------------------------------------
    | AJAX
    |--------------------------------------------------------------------------
    */

    public function updateAjax(Request $request): JsonResponse
    {
        $request->validate([
            'item_id'  => 'required|string',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $itemId   = $request->item_id;
        $quantity = (int) $request->quantity;

        $item = Cart::get($itemId);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        Cart::update($itemId, [
            'quantity' => [
                'relative' => false,
                'value'    => $quantity
            ]
        ]);

        $updatedItem = Cart::get($itemId);

        $price = (float) $updatedItem->price;

        $originalPrice = (float) (
            $updatedItem->attributes->original_price
            ?? $price
        );

        // SAFE CALCULATIONS (NO NaN EVER)
        $lineTotal = round($price * $quantity, 2);
        $originalLineTotal = round($originalPrice * $quantity, 2);
        $savings = round(max(0, $originalLineTotal - $lineTotal), 2);

        return response()->json([
            'success' => true,
            'message' => 'Quantity updated',

            'item' => [
                'id'                  => $updatedItem->id,
                'quantity'            => $quantity,
                'price'               => $price,
                'original_price'      => $originalPrice,
                'line_total'          => $lineTotal,
                'original_line_total' => $originalLineTotal,
                'savings'             => $savings,
                'discount_type'       => $updatedItem->attributes->discount_type ?? null,
            ],

            'cart' => $this->getCartSummary(),
        ]);
    }

    public function removeAjax(Request $request): JsonResponse
    {
        $request->validate([
            'item_id' => 'required|string',
        ]);

        $item = Cart::get($request->item_id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'Item not found'
            ], 404);
        }

        Cart::remove($request->item_id);

        return response()->json([
            'success' => true,
            'message' => 'Item removed',
            'cart'    => $this->getCartSummary(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CART SUMMARY (FIXED LOGIC)
    |--------------------------------------------------------------------------
    */

    private function getCartSummary(): array
    {
        $cartItems = Cart::getContent();

        $subtotal = (float) Cart::getSubTotal();
        $total    = (float) Cart::getTotal();

        $totalSavings = 0;
        $categoryDiscount = 0;
        $saleDiscount = 0;
        $itemCount = 0;

        foreach ($cartItems as $item) {

            $price = (float) $item->price;
            $qty   = (int) $item->quantity;

            $originalPrice = (float) (
                $item->attributes->original_price
                ?? $price
            );

            $discountType = $item->attributes->discount_type ?? null;

            $itemSavings = max(0, ($originalPrice - $price) * $qty);

            $totalSavings += $itemSavings;
            $itemCount += $qty;

            if ($discountType === 'category') {
                $categoryDiscount += $itemSavings;
            }

            if ($discountType === 'sale') {
                $saleDiscount += $itemSavings;
            }
        }

        return [
            'subtotal'          => round($subtotal, 2),
            'total'             => round($total, 2),
            'total_savings'     => round($totalSavings, 2),
            'category_discount' => round($categoryDiscount, 2),
            'sale_discount'     => round($saleDiscount, 2),
            'item_count'        => $itemCount,
            'original_total'    => round($subtotal + $totalSavings, 2),
            'has_items'         => $cartItems->count() > 0,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | IMAGE HELPER (SAFE)
    |--------------------------------------------------------------------------
    */

    private function imageUrl(?string $path): string
    {
        if (!$path) {
            return asset('frontend/assets/images/no-image.png');
        }

        if (
            str_starts_with($path, 'http://') ||
            str_starts_with($path, 'https://')
        ) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (File::exists(public_path($path))) {
            return asset($path);
        }

        if (File::exists(public_path('storage/' . $path))) {
            return asset('storage/' . $path);
        }

        return asset($path);
    }
}