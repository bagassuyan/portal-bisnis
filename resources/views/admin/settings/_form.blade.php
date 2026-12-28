@php
    $isEdit = $setting->exists;
@endphp

<div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <label for="key" class="font-label text-label-md text-biru-tua">Kunci <span class="text-light-error">*</span></label>
            <input type="text" id="key" name="key" value="{{ old('key', $setting->key) }}" required maxlength="255"
                   placeholder="Contoh: site_name"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-mono text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('key') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('key') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="group" class="font-label text-label-md text-biru-tua">Grup <span class="text-light-error">*</span></label>
            <input type="text" id="group" name="group" list="setting-groups" value="{{ old('group', $setting->group) }}" required maxlength="100"
                   placeholder="Contoh: site"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('group') ? 'border-light-error' : 'border-light-outline-variant' }}">
            <datalist id="setting-groups">
                @foreach ($groups as $group)
                    <option value="{{ $group }}"></option>
                @endforeach
            </datalist>
            @error('group') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="value" class="font-label text-label-md text-biru-tua">Nilai</label>
        <textarea id="value" name="value" rows="6" maxlength="20000"
                  class="w-full rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('value') ? 'border-light-error' : 'border-light-outline-variant' }}">{{ old('value', $setting->value) }}</textarea>
        <p class="font-body text-body-sm text-light-on-surface-variant">Untuk kunci daftar seperti <span class="font-mono">missions</span>, pisahkan setiap item dengan satu baris baru.</p>
        @error('value') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <x-button type="submit" variant="primary" size="md" class="w-full sm:w-auto">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Pengaturan' }}</x-button>
        <x-button href="{{ route('admin.settings.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
