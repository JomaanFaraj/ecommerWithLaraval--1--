<?php

namespace App\Http\Requests\Admin;

use App\Enums\CouponType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(trim((string) $this->input('code'))),
            'is_active' => $this->boolean('is_active'),
            'min_order' => $this->filled('min_order') ? $this->input('min_order') : null,
            'max_uses' => $this->filled('max_uses') ? $this->input('max_uses') : null,
            'expires_at' => $this->filled('expires_at') ? $this->input('expires_at') : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'code' => [
                'required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/',
                Rule::unique('coupons', 'code')->ignore($this->route('coupon')),
            ],
            'type' => ['required', Rule::enum(CouponType::class)],
            'value' => ['required', 'numeric', 'gt:0', 'max:9999999.99'],
            'min_order' => ['nullable', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->input('type') === CouponType::Percent->value
                    && (float) $this->input('value') > 100) {
                    $validator->errors()->add('value', 'النسبة المئوية لا تتجاوز 100.');
                }

                $product = $this->route('coupon');
                if ($product && $this->filled('max_uses') && (int) $this->input('max_uses') < $product->used_count) {
                    $validator->errors()->add('max_uses', "الحد لا يمكن أن يقل عن عدد مرات الاستخدام الحالية ({$product->used_count}).");
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'الكود مطلوب.',
            'code.unique' => 'هذا الكود مستخدم بالفعل.',
            'code.regex' => 'الكود يقبل حروفاً إنجليزية وأرقاماً وشرطات فقط.',
            'type.required' => 'اختر نوع الخصم.',
            'value.required' => 'قيمة الخصم مطلوبة.',
            'value.gt' => 'القيمة يجب أن تكون أكبر من صفر.',
        ];
    }
}
