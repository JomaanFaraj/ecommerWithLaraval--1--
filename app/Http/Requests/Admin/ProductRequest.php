<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare data before validation.
     */
    protected function prepareForValidation(): void
    {
        $source = $this->filled('slug')
            ? $this->input('slug')
            : $this->input('name');

        $this->merge([
            'slug' => Str::slug((string) $source, '-', 'ar'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($product),
            ],

            'description' => [
                'required',
                'string',
            ],

            'price' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],

            'stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'is_active' => [

                'boolean',
            ],

            'images' => [
                'nullable',
                'array',
                'max:5',
            ],

            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    /**
     * Custom validation messages in Arabic.
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'يرجى اختيار التصنيف.',
            'category_id.exists' => 'التصنيف المحدد غير موجود.',

            'name.required' => 'اسم المنتج مطلوب.',
            'name.string' => 'اسم المنتج يجب أن يكون نصاً.',
            'name.max' => 'اسم المنتج يجب ألا يتجاوز 255 حرفاً.',

            'slug.required' => 'رابط المنتج مطلوب.',
            'slug.unique' => 'رابط المنتج مستخدم بالفعل.',
            'slug.max' => 'رابط المنتج طويل جداً.',

            'description.required' => 'وصف المنتج مطلوب.',
            'description.string' => 'وصف المنتج يجب أن يكون نصاً.',

            'price.required' => 'سعر المنتج مطلوب.',
            'price.numeric' => 'السعر يجب أن يكون رقماً.',
            'price.min' => 'السعر لا يمكن أن يكون أقل من صفر.',
            'price.max' => 'السعر تجاوز الحد المسموح.',

            'stock.required' => 'كمية المخزون مطلوبة.',
            'stock.integer' => 'المخزون يجب أن يكون عدداً صحيحاً.',
            'stock.min' => 'المخزون لا يمكن أن يكون أقل من صفر.',

            'is_active.required' => 'حالة المنتج مطلوبة.',
            'is_active.boolean' => 'حالة المنتج غير صحيحة.',

            'images.array' => 'الصور يجب أن تكون ضمن قائمة.',
            'images.max' => 'يمكنك رفع 5 صور كحد أقصى.',

            'images.*.image' => 'الملف المرفوع يجب أن يكون صورة.',
            'images.*.mimes' => 'امتداد الصورة يجب أن يكون jpg أو jpeg أو png أو webp.',
            'images.*.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت.',
        ];
    }

    /**
     * Custom attribute names.
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'التصنيف',
            'name' => 'اسم المنتج',
            'slug' => 'رابط المنتج',
            'description' => 'وصف المنتج',
            'price' => 'السعر',
            'stock' => 'المخزون',
            'is_active' => 'حالة المنتج',
            'images' => 'الصور',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $product = $this->route('product');

                if (! $product) {
                    return; // إنشاء جديد: قاعدة max:5 تكفي
                }

                $existing = $product->images()->count();
                $incoming = count($this->file('images', []));

                if ($existing + $incoming > 5) {
                    $remaining = max(0, 5 - $existing);

                    $validator->errors()->add(
                        'images',
                        $remaining === 0
                            ? 'وصل المنتج للحد الأقصى (5 صور). احذف صورة قبل إضافة غيرها.'
                            : "يمكنك إضافة {$remaining} صور فقط، فالمنتج عنده {$existing} حالياً."
                    );
                }
            },
        ];
    }
}
