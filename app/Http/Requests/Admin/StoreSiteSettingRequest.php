<?php

namespace App\Http\Requests\Admin;

use App\Models\SiteSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');
        $setting = $this->route('siteSetting');
        $ignoreId = $setting instanceof SiteSetting ? $setting->getKey() : null;

        return [
            'key' => [
                $isCreate ? 'required' : 'sometimes',
                'string',
                'max:255',
                'regex:/^[a-z0-9_]+$/',
                Rule::unique('site_settings', 'key')->ignore($ignoreId),
            ],
            'group' => [$isCreate ? 'required' : 'sometimes', 'string', 'max:100', 'regex:/^[a-z0-9_]+$/'],
            'value' => ['nullable', 'string', 'max:20000'],
        ];
    }

    public function messages(): array
    {
        return [
            'key.required' => 'Kunci pengaturan wajib diisi.',
            'key.max' => 'Kunci pengaturan maksimal 255 karakter.',
            'key.regex' => 'Kunci hanya boleh berisi huruf kecil, angka, dan garis bawah.',
            'key.unique' => 'Kunci pengaturan sudah digunakan.',
            'group.required' => 'Grup pengaturan wajib diisi.',
            'group.regex' => 'Grup hanya boleh berisi huruf kecil, angka, dan garis bawah.',
            'value.max' => 'Nilai pengaturan maksimal 20000 karakter.',
        ];
    }
}
