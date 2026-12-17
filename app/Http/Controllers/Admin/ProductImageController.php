<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function destroy(ProductImage $image): RedirectResponse
    {
        $product = $image->product;
        $wasPrimary = $image->is_primary;
        $path = $image->path;

        DB::transaction(function () use ($image, $product, $wasPrimary) {
            $image->delete();

            // لو حذفنا الرئيسية نرقّي أول صورة متبقية
            if ($wasPrimary) {
                $product->images()->orderBy('id')->first()?->update(['is_primary' => true]);
            }
        });

        Storage::disk('public')->delete($path);

        return back()->with('success', 'تم حذف الصورة.');
    }

    public function makePrimary(ProductImage $image): RedirectResponse
    {
        if ($image->is_primary) {
            return back();
        }

        DB::transaction(function () use ($image) {
            $image->product->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });

        return back()->with('success', 'تم تحديد الصورة الرئيسية.');
    }
}
