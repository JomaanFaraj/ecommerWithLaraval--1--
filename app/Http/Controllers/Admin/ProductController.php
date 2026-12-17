<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(): View
    {
        $products = Product::with(['category', 'primaryImage'])
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
            'product' => new Product(['is_active' => true]),
        ]);
    }

    /**
     * Store a newly created product.
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // فصل الصور عن بيانات المنتج
        $images = $data['images'] ?? [];

        unset($data['images']);

        // الملفات التي تم تخزينها، لاستخدامها عند الحاجة إلى تنظيفها
        $storedFiles = [];

        try {
            DB::transaction(function () use ($data, $images, &$storedFiles) {

                // إنشاء المنتج
                $product = Product::create($data);

                // حفظ صور المنتج
                foreach ($images as $index => $file) {

                    $path = $file->store('products', 'public');

                    $storedFiles[] = $path;

                    $product->images()->create([
                        'path' => $path,
                        'is_primary' => $index === 0,
                    ]);
                }
            });
        } catch (\Throwable $exception) {

            // حذف الملفات إذا فشلت عملية الحفظ
            Storage::disk('public')->delete($storedFiles);

            throw $exception;
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم إنشاء المنتج بنجاح.');
    }

    public function edit(Product $product): View
    {
        $product->load('images');
        $categories = Category::orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        $newImages = $data['images'] ?? [];
        unset($data['images']);

        $storedFiles = [];

        try {
            DB::transaction(function () use ($product, $data, $newImages, &$storedFiles) {
                $product->update($data);

                $hasPrimary = $product->images()->where('is_primary', true)->exists();

                foreach (array_values($newImages) as $index => $file) {
                    $path = $file->store('products', 'public');
                    $storedFiles[] = $path;

                    $product->images()->create([
                        'path' => $path,
                        'is_primary' => ! $hasPrimary && $index === 0,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($storedFiles);
            throw $e;
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم تحديث المنتج بنجاح.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $paths = $product->images()->pluck('path')->all();

        DB::transaction(fn () => $product->delete());

        // نحذف الملفات بعد نجاح الحذف من القاعدة
        Storage::disk('public')->delete($paths);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'تم حذف المنتج بنجاح.');
    }
}
