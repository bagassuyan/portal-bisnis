<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $isCreate = $this->isMethod('post');
        $program = $this->route('studyProgram');
        $ignoreId = $program instanceof StudyProgram ? $program->getKey() : null;

        return [
            'name' => [
                $isCreate ? 'required' : 'sometimes',
                'string',
                'max:255',
                Rule::unique('study_programs', 'name')->ignore($ignoreId),
            ],
            'degree' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9_]+$/'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'name.max' => 'Nama program studi maksimal 255 karakter.',
            'name.unique' => 'Nama program studi sudah digunakan.',
            'degree.max' => 'Jenjang maksimal 255 karakter.',
            'duration.max' => 'Durasi maksimal 255 karakter.',
            'icon.regex' => 'Ikon hanya boleh berisi huruf kecil, angka, dan garis bawah.',
            'description.max' => 'Deskripsi maksimal 5000 karakter.',
        ];
    }
}
