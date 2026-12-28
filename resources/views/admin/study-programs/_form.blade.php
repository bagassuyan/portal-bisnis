@php
    $isEdit = $program->exists;
@endphp

<div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <label for="name" class="font-label text-label-md text-biru-tua">Nama Program Studi <span class="text-light-error">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $program->name) }}" required maxlength="255"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="degree" class="font-label text-label-md text-biru-tua">Jenjang</label>
            <input type="text" id="degree" name="degree" value="{{ old('degree', $program->degree) }}" maxlength="255"
                   placeholder="Contoh: Sarjana (S1)"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('degree') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('degree') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="duration" class="font-label text-label-md text-biru-tua">Durasi</label>
            <input type="text" id="duration" name="duration" value="{{ old('duration', $program->duration) }}" maxlength="255"
                   placeholder="Contoh: 8 Semester"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('duration') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('duration') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="icon" class="font-label text-label-md text-biru-tua">Ikon</label>
            <input type="text" id="icon" name="icon" value="{{ old('icon', $program->icon) }}" maxlength="100"
                   placeholder="Contoh: business_center"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('icon') ? 'border-light-error' : 'border-light-outline-variant' }}">
            <p class="font-body text-body-sm text-light-on-surface-variant">Nama ikon Material Symbols (huruf kecil, angka, garis bawah).</p>
            @error('icon') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="description" class="font-label text-label-md text-biru-tua">Deskripsi</label>
        <textarea id="description" name="description" rows="4" maxlength="5000"
                  class="w-full rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('description') ? 'border-light-error' : 'border-light-outline-variant' }}">{{ old('description', $program->description) }}</textarea>
        @error('description') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <x-button type="submit" variant="primary" size="md" class="w-full sm:w-auto">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Program Studi' }}</x-button>
        <x-button href="{{ route('admin.study-programs.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
