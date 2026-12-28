<?php

namespace App\Http\Requests\Admin;

use App\Models\Facility;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');
        $facility = $this->route('facility');
        $ignoreId = $facility instanceof Facility ? $facility->getKey() : null;

        return [
            'name' => [
                $isCreate ? 'required' : 'sometimes',
                'string',
                'max:255',
                Rule::unique('facilities', 'name')->ignore($ignoreId),
            ],
            'icon' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9_]+$/'],
            'description' => [$isCreate ? 'required' : 'sometimes', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'name.max' => 'Nama fasilitas maksimal 255 karakter.',
            'name.unique' => 'Nama fasilitas sudah digunakan.',
            'icon.regex' => 'Ikon hanya boleh berisi huruf kecil, angka, dan garis bawah.',
            'description.required' => 'Deskripsi fasilitas wajib diisi.',
            'description.max' => 'Deskripsi maksimal 5000 karakter.',
            'sort_order.integer' => 'Urutan harus berupa angka bulat.',
            'sort_order.min' => 'Urutan minimal 0.',
        ];
    }
}
