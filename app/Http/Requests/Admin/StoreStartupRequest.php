<?php

namespace App\Http\Requests\Admin;

use App\Models\Startup;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreStartupRequest extends FormRequest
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
            $current = $this->route('startup');
            $nameInput = $current instanceof Startup ? $current->name : '';
        }

        $this->merge([
            'slug' => Str::slug((string) (filled($slugInput) ? $slugInput : $nameInput)),
        ]);
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');
        $startup = $this->route('startup');
        $ignoreId = $startup instanceof Startup
            ? $startup->getKey()
            : (is_int($startup) || is_string($startup) ? $startup : null);

        return [
            'name' => [$isCreate ? 'required' : 'sometimes', 'string', 'max:255'],
            'slug' => [
                $isCreate || $this->has('slug') ? 'required' : 'sometimes',
                'string',
                'max:255',
                Rule::unique('startups', 'slug')->ignore($ignoreId),
            ],
            'founder_name' => [$isCreate ? 'required' : 'sometimes', 'string', 'max:255'],
            'study_program_id' => [$isCreate ? 'required' : 'sometimes', 'integer', 'exists:study_programs,id'],
            'description' => [$isCreate ? 'required' : 'sometimes', 'string'],
            'long_description' => ['nullable', 'string'],
            'stage' => [$isCreate ? 'required' : 'sometimes', 'string', 'max:255'],
            'sector' => ['nullable', 'string', 'max:255'],
            'batch' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
            'featured' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama startup wajib diisi.',
            'name.max' => 'Nama startup maksimal 255 karakter.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique' => 'Slug startup sudah digunakan.',
            'founder_name.required' => 'Nama pendiri wajib diisi.',
            'study_program_id.required' => 'Program studi wajib dipilih.',
            'study_program_id.exists' => 'Program studi yang dipilih tidak valid.',
            'description.required' => 'Deskripsi startup wajib diisi.',
            'stage.required' => 'Tahap inkubasi wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'logo.image' => 'Logo harus berupa file gambar.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
        ];
    }
}
