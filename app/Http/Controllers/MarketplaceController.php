<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));
        $cat = trim((string) $request->get('category', ''));

        $products = Product::with('category')
            ->where('is_active', true)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', "%{$q}%")
                        ->orWhere('motif', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->when($cat !== '', fn ($query) => $query->whereHas('category', fn ($c) => $c->where('slug', $cat)))
            ->orderByDesc('sold')
            ->get();

        $categories = Category::withCount(['products' => fn ($q) => $q->where('is_active', true)])->get();
        $likedIds = auth()->check()
            ? Wishlist::where('user_id', auth()->id())->pluck('product_id')->all()
            : [];

        return view('marketplace.index', compact('products', 'categories', 'q', 'cat', 'likedIds'));
    }

    public function explore(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));
        $cat = trim((string) $request->get('category', ''));
        $sort = $request->get('sort', 'popular');

        $productsQuery = Product::with('category')
            ->where('is_active', true)
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', "%{$q}%")
                        ->orWhere('motif', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            ->when($cat !== '', fn ($query) => $query->whereHas('category', fn ($c) => $c->where('slug', $cat)));

        match ($sort) {
            'latest' => $productsQuery->latest(),
            'price_asc' => $productsQuery->orderBy('price'),
            'price_desc' => $productsQuery->orderByDesc('price'),
            default => $productsQuery->orderByDesc('sold'),
        };

        $products = $productsQuery->get();
        $categories = Category::all();
        $likedIds = auth()->check()
            ? Wishlist::where('user_id', auth()->id())->pluck('product_id')->all()
            : [];

        return view('marketplace.explore', compact('products', 'categories', 'q', 'cat', 'sort', 'likedIds'));
    }

    public function show(Product $product): View
    {
        abort_if(! $product->is_active, 404);

        $product->load('category');
        $related = Product::where('id', '!=', $product->id)
            ->where('is_active', true)
            ->orderByDesc('sold')
            ->limit(4)
            ->get();

        $isLiked = auth()->check()
            ? Wishlist::where('user_id', auth()->id())->where('product_id', $product->id)->exists()
            : false;

        return view('marketplace.show', compact('product', 'related', 'isLiked'));
    }
}
