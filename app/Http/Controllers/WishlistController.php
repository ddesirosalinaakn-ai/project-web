<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));
        $cat = trim((string) $request->get('category', ''));

        $productIds = Wishlist::where('user_id', auth()->id())->pluck('product_id');

        $products = Product::with('category')
            ->whereIn('id', $productIds)
            ->where('is_active', true)
            ->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%")
                ->orWhere('motif', 'like', "%{$q}%"))
            ->when($cat !== '', fn ($query) => $query->whereHas('category', fn ($c) => $c->where('slug', $cat)))
            ->latest()
            ->get();

        $categories = Category::all();

        return view('marketplace.favorites', compact('products', 'categories', 'q', 'cat'));
    }

    public function toggle(Request $request, Product $product): JsonResponse|RedirectResponse
    {
        $existing = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
            $message = 'Dihapus dari koleksi favorit.';
        } else {
            Wishlist::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
            ]);
            $liked = true;
            $message = 'Ditambahkan ke koleksi favorit.';
        }

        if ($request->expectsJson()) {
            return response()->json(['liked' => $liked, 'message' => $message]);
        }

        return back()->with('success', $message);
    }
}
