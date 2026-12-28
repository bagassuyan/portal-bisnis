<?php

namespace App\Http\Requests\Admin;

use App\Models\Announcement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->isAdmin() || $user->isEditor());
    }

    protected function prepareForValidation(): void
    {
        $isCreate = $this->isMethod('post');

        if (! $isCreate && ! $this->has('slug')) {
            return;
        }

        $slugInput = $this->input('slug');
        $titleInput = $this->input('title');

        if (blank($titleInput)) {
            $current = $this->route('announcement') ?? $this->route('pengumuman');
            $titleInput = $current instanceof Announcement ? $current->title : '';
        }

        $this->merge([
            'slug' => Str::slug((string) (filled($slugInput) ? $slugInput : $titleInput)),
        ]);
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');
        $announcement = $this->route('announcement') ?? $this->route('pengumuman');
        $ignoreId = $announcement instanceof Announcement
            ? $announcement->getKey()
            : (is_int($announcement) || is_string($announcement) ? $announcement : null);

        return [
            'title' => [$isCreate ? 'required' : 'sometimes', 'string', 'max:255'],
            'slug' => [
                $isCreate || $this->has('slug') ? 'required' : 'sometimes',
                'string',
                'max:255',
                Rule::unique('announcements', 'slug')->ignore($ignoreId),
            ],
            'category' => [$isCreate ? 'required' : 'sometimes', 'string', 'max:255'],
            'summary' => [$isCreate ? 'required' : 'sometimes', 'string'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.max' => 'Judul pengumuman maksimal 255 karakter.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique' => 'Slug pengumuman sudah digunakan.',
            'category.required' => 'Kategori pengumuman wajib diisi.',
            'summary.required' => 'Ringkasan pengumuman wajib diisi.',
            'image.image' => 'File gambar pengumuman harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
            'is_published.boolean' => 'Status publikasi tidak valid.',
        ];
    }
}
