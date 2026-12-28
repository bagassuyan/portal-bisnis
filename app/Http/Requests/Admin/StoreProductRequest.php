<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $isCreate = $this->isMethod('post');

        if (! $isCreate && ! $this->has('slug')) {
            return;
        }

        $slugInput = $this->input('slug');
        $nameInput = $this->input('name');

        if (blank($nameInput)) {
            $current = $this->route('product') ?? $this->route('produk');
            $nameInput = $current instanceof Product ? $current->name : '';
        }

        $this->merge([
            'slug' => Str::slug((string) (filled($slugInput) ? $slugInput : $nameInput)),
        ]);
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');
        $product = $this->route('product') ?? $this->route('produk');
        $ignoreId = $product instanceof Product
            ? $product->getKey()
            : (is_int($product) || is_string($product) ? $product : null);

        return [
            'startup_id' => [$isCreate ? 'required' : 'sometimes', 'integer', 'exists:startups,id'],
            'name' => [$isCreate ? 'required' : 'sometimes', 'string', 'max:255'],
            'slug' => [
                $isCreate || $this->has('slug') ? 'required' : 'sometimes',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($ignoreId),
            ],
            'description' => [$isCreate ? 'required' : 'sometimes', 'string'],
            'price' => [$isCreate ? 'required' : 'sometimes', 'integer', 'min:0'],
            'unit' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'startup_id.required' => 'Startup wajib dipilih.',
            'startup_id.exists' => 'Startup yang dipilih tidak valid.',
            'name.required' => 'Nama produk wajib diisi.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique' => 'Slug produk sudah digunakan.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.integer' => 'Harga produk harus berupa angka bulat.',
            'price.min' => 'Harga produk tidak boleh negatif.',
            'image.image' => 'File produk harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
