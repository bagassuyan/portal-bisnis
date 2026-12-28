@php
    $isEdit = $facility->exists;
@endphp

<div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <label for="name" class="font-label text-label-md text-biru-tua">Nama Fasilitas <span class="text-light-error">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $facility->name) }}" required maxlength="255"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <label for="icon" class="font-label text-label-md text-biru-tua">Ikon</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $facility->icon) }}" maxlength="100"
                       placeholder="Contoh: rocket_launch"
                       class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('icon') ? 'border-light-error' : 'border-light-outline-variant' }}">
                @error('icon') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col gap-gutter-xs">
                <label for="sort_order" class="font-label text-label-md text-biru-tua">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $facility->sort_order) }}" min="0" max="100000"
                       class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('sort_order') ? 'border-light-error' : 'border-light-outline-variant' }}">
                @error('sort_order') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="description" class="font-label text-label-md text-biru-tua">Deskripsi <span class="text-light-error">*</span></label>
        <textarea id="description" name="description" rows="4" required maxlength="5000"
                  class="w-full rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('description') ? 'border-light-error' : 'border-light-outline-variant' }}">{{ old('description', $facility->description) }}</textarea>
        @error('description') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <x-button type="submit" variant="primary" size="md" class="w-full sm:w-auto">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Fasilitas' }}</x-button>
        <x-button href="{{ route('admin.facilities.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
