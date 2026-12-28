<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StorePostRequest extends FormRequest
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
            $current = $this->route('post') ?? $this->route('berita');
            $titleInput = $current instanceof Post ? $current->title : '';
        }

        $this->merge([
            'slug' => Str::slug((string) (filled($slugInput) ? $slugInput : $titleInput)),
        ]);
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');
        $post = $this->route('post') ?? $this->route('berita');
        $ignoreId = $post instanceof Post
            ? $post->getKey()
            : (is_int($post) || is_string($post) ? $post : null);

        return [
            'title' => [$isCreate ? 'required' : 'sometimes', 'string', 'max:255'],
            'slug' => [
                $isCreate || $this->has('slug') ? 'required' : 'sometimes',
                'string',
                'max:255',
                Rule::unique('posts', 'slug')->ignore($ignoreId),
            ],
            'category' => [$isCreate ? 'required' : 'sometimes', 'string', 'max:255'],
            'excerpt' => [$isCreate ? 'required' : 'sometimes', 'string'],
            'content' => [$isCreate ? 'required' : 'sometimes', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.max' => 'Judul berita maksimal 255 karakter.',
            'slug.required' => 'Slug wajib diisi.',
            'slug.unique' => 'Slug berita sudah digunakan.',
            'category.required' => 'Kategori berita wajib diisi.',
            'excerpt.required' => 'Ringkasan berita wajib diisi.',
            'content.required' => 'Isi berita wajib diisi.',
            'image.image' => 'File gambar berita harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'published_at.date' => 'Tanggal terbit tidak valid.',
            'is_published.boolean' => 'Status publikasi tidak valid.',
        ];
    }
}
