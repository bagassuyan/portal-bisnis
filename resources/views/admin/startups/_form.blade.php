@php
    use Illuminate\Support\Facades\Storage;

    $isEdit = $startup->exists;
    $logoPath = $startup->logo;
    $logoUrl = $logoPath
        ? (str_starts_with($logoPath, 'images/') && is_file(public_path($logoPath))
            ? asset($logoPath)
            : Storage::url($logoPath))
        : null;
@endphp

<div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <label for="name" class="font-label text-label-md text-biru-tua">Nama Startup <span class="text-light-error">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $startup->name) }}" required maxlength="255"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="slug" class="font-label text-label-md text-biru-tua">Slug</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $startup->slug) }}" maxlength="255"
                   placeholder="Otomatis dari nama jika dikosongkan"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('slug') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('slug') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="founder_name" class="font-label text-label-md text-biru-tua">Nama Pendiri <span class="text-light-error">*</span></label>
            <input type="text" id="founder_name" name="founder_name" value="{{ old('founder_name', $startup->founder_name) }}" required maxlength="255"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('founder_name') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('founder_name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="study_program_id" class="font-label text-label-md text-biru-tua">Program Studi <span class="text-light-error">*</span></label>
            <select id="study_program_id" name="study_program_id" required
                    class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('study_program_id') ? 'border-light-error' : 'border-light-outline-variant' }}">
                <option value="">Pilih Program Studi</option>
                @foreach ($studyPrograms as $program)
                    <option value="{{ $program->id }}" @selected((string) old('study_program_id', $startup->study_program_id) === (string) $program->id)>{{ $program->name }}</option>
                @endforeach
            </select>
            @error('study_program_id') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="stage" class="font-label text-label-md text-biru-tua">Tahap Inkubasi <span class="text-light-error">*</span></label>
            <input type="text" id="stage" name="stage" list="stage-options" value="{{ old('stage', $startup->stage) }}" required maxlength="255"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('stage') ? 'border-light-error' : 'border-light-outline-variant' }}">
            <datalist id="stage-options">
                @foreach ($stages as $stage)
                    <option value="{{ $stage }}"></option>
                @endforeach
            </datalist>
            @error('stage') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <label for="sector" class="font-label text-label-md text-biru-tua">Sektor</label>
                <input type="text" id="sector" name="sector" value="{{ old('sector', $startup->sector) }}" maxlength="255"
                       class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('sector') ? 'border-light-error' : 'border-light-outline-variant' }}">
                @error('sector') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col gap-gutter-xs">
                <label for="batch" class="font-label text-label-md text-biru-tua">Batch</label>
                <input type="text" id="batch" name="batch" value="{{ old('batch', $startup->batch) }}" maxlength="255"
                       class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('batch') ? 'border-light-error' : 'border-light-outline-variant' }}">
                @error('batch') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="email" class="font-label text-label-md text-biru-tua">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $startup->email) }}" maxlength="255"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('email') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="phone" class="font-label text-label-md text-biru-tua">Telepon</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $startup->phone) }}" maxlength="255"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('phone') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('phone') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="description" class="font-label text-label-md text-biru-tua">Deskripsi Singkat <span class="text-light-error">*</span></label>
        <textarea id="description" name="description" rows="3" required
                  class="w-full rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('description') ? 'border-light-error' : 'border-light-outline-variant' }}">{{ old('description', $startup->description) }}</textarea>
        @error('description') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="long_description" class="font-label text-label-md text-biru-tua">Deskripsi Lengkap</label>
        <textarea id="long_description" name="long_description" rows="5"
                  class="w-full rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('long_description') ? 'border-light-error' : 'border-light-outline-variant' }}">{{ old('long_description', $startup->long_description) }}</textarea>
        <p class="font-body text-body-sm text-light-on-surface-variant">Pisahkan paragraf dengan baris kosong.</p>
        @error('long_description') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="logo" class="font-label text-label-md text-biru-tua">Logo Startup</label>
        @if ($logoUrl)
            <div class="flex items-center gap-gutter-md mb-gutter-xs">
                <img src="{{ $logoUrl }}" alt="Logo {{ $startup->name }}" class="w-16 h-16 rounded-DEFAULT bg-white border border-light-outline-variant object-contain p-1.5">
                <span class="font-body text-body-sm text-light-on-surface-variant break-all">{{ $logoPath }}</span>
            </div>
        @endif
        <input type="file" id="logo" name="logo" accept="image/*"
               class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-sm {{ $errors->has('logo') ? 'border-light-error' : 'border-light-outline-variant' }}">
        <p class="font-body text-body-sm text-light-on-surface-variant">Format gambar, maksimal 2 MB. {{ $isEdit ? 'Biarkan kosong jika tidak ingin mengganti logo.' : '' }}</p>
        @error('logo') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col sm:flex-row flex-wrap gap-gutter-md sm:gap-gutter-xl">
        <label class="inline-flex items-center gap-gutter-sm min-h-[44px] cursor-pointer">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(filter_var(old('is_published', $startup->is_published), FILTER_VALIDATE_BOOLEAN)) class="w-5 h-5 accent-[#0A2463]">
            <span class="font-label text-label-md text-biru-tua">Publikasikan di halaman publik</span>
        </label>

        <label class="inline-flex items-center gap-gutter-sm min-h-[44px] cursor-pointer">
            <input type="hidden" name="featured" value="0">
            <input type="checkbox" name="featured" value="1" @checked(filter_var(old('featured', $startup->featured), FILTER_VALIDATE_BOOLEAN)) class="w-5 h-5 accent-[#0A2463]">
            <span class="font-label text-label-md text-biru-tua">Tampilkan sebagai startup unggulan</span>
        </label>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <x-button type="submit" variant="primary" size="md" class="w-full sm:w-auto">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Startup' }}</x-button>
        <x-button href="{{ route('admin.startups.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
