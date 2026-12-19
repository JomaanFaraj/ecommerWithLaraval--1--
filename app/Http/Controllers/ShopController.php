<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->string('sort')->toString();

        $products = Product::active()
            ->with(['category', 'primaryImage'])
            ->search($request->string('q')->toString())
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->category))
            )
            ->when($sort === 'price_asc', fn ($q) => $q->orderBy('price'))
            ->when($sort === 'price_desc', fn ($q) => $q->orderByDesc('price'))
            ->when(! in_array($sort, ['price_asc', 'price_desc'], true), fn ($q) => $q->latest())
            ->paginate(12)
            ->withQueryString();

        $categories = Category::whereHas('products', fn ($q) => $q->active())
            ->orderBy('name')
            ->get();

        return view('shop.index', compact('products', 'categories'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'images']);

        $related = Product::active()
            ->with('primaryImage')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->limit(4)
            ->get();

        return view('shop.show', compact('product', 'related'));
    }
}
