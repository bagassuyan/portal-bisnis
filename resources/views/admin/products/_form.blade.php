@php
    use Illuminate\Support\Facades\Storage;

    $isEdit = $product->exists;
    $imagePath = $product->image;
    $imageUrl = $imagePath
        ? (str_starts_with($imagePath, 'images/') && is_file(public_path($imagePath))
            ? asset($imagePath)
            : Storage::url($imagePath))
        : null;
@endphp

<div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs md:col-span-2">
            <label for="startup_id" class="font-label text-label-md text-biru-tua">Startup Pemilik <span class="text-light-error">*</span></label>
            <select id="startup_id" name="startup_id" required
                    class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('startup_id') ? 'border-light-error' : 'border-light-outline-variant' }}">
                <option value="">Pilih Startup</option>
                @foreach ($startups as $startupOption)
                    <option value="{{ $startupOption->id }}" @selected((string) old('startup_id', $product->startup_id) === (string) $startupOption->id)>{{ $startupOption->name }}</option>
                @endforeach
            </select>
            @error('startup_id') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="name" class="font-label text-label-md text-biru-tua">Nama Produk <span class="text-light-error">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="255"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="slug" class="font-label text-label-md text-biru-tua">Slug</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" maxlength="255"
                   placeholder="Otomatis dari nama jika dikosongkan"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('slug') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('slug') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md md:col-span-2">
            <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
                <label for="price" class="font-label text-label-md text-biru-tua">Harga (Rp) <span class="text-light-error">*</span></label>
                <input type="number" id="price" name="price" value="{{ old('price', $product->price ?? 0) }}" min="0" step="1" required
                       class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('price') ? 'border-light-error' : 'border-light-outline-variant' }}">
                @error('price') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
            </div>
            <div class="flex flex-col gap-gutter-xs">
                <label for="unit" class="font-label text-label-md text-biru-tua">Satuan</label>
                <input type="text" id="unit" name="unit" value="{{ old('unit', $product->unit) }}" maxlength="255" placeholder="/pcs"
                       class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('unit') ? 'border-light-error' : 'border-light-outline-variant' }}">
                @error('unit') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="description" class="font-label text-label-md text-biru-tua">Deskripsi Produk <span class="text-light-error">*</span></label>
        <textarea id="description" name="description" rows="4" required
                  class="w-full rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('description') ? 'border-light-error' : 'border-light-outline-variant' }}">{{ old('description', $product->description) }}</textarea>
        @error('description') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="image" class="font-label text-label-md text-biru-tua">Gambar Produk</label>
        @if ($imageUrl)
            <div class="flex items-center gap-gutter-md mb-gutter-xs">
                <img src="{{ $imageUrl }}" alt="Gambar {{ $product->name }}" class="w-24 h-20 rounded-DEFAULT bg-light-surface-container border border-light-outline-variant object-cover shrink-0">
                <span class="font-body text-body-sm text-light-on-surface-variant break-all">{{ $imagePath }}</span>
            </div>
        @endif
        <input type="file" id="image" name="image" accept="image/*"
               class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-sm {{ $errors->has('image') ? 'border-light-error' : 'border-light-outline-variant' }}">
        <p class="font-body text-body-sm text-light-on-surface-variant">Format gambar, maksimal 2 MB. {{ $isEdit ? 'Biarkan kosong jika tidak ingin mengganti gambar.' : '' }}</p>
        @error('image') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <label class="inline-flex items-center gap-gutter-sm min-h-[44px] cursor-pointer self-start">
        <input type="hidden" name="is_published" value="0">
        <input type="checkbox" name="is_published" value="1" @checked(filter_var(old('is_published', $product->is_published), FILTER_VALIDATE_BOOLEAN)) class="w-5 h-5 accent-[#0A2463]">
        <span class="font-label text-label-md text-biru-tua">Publikasikan produk</span>
    </label>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <x-button type="submit" variant="primary" size="md" class="w-full sm:w-auto">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' }}</x-button>
        <x-button href="{{ route('admin.products.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
