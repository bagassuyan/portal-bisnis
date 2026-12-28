@php
    use Illuminate\Support\Facades\Storage;

    $isEdit = $post->exists;
    $imagePath = $post->image;
    $imageUrl = $imagePath
        ? (str_starts_with($imagePath, 'images/') && is_file(public_path($imagePath))
            ? asset($imagePath)
            : Storage::url($imagePath))
        : null;
@endphp

<div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs md:col-span-2">
            <label for="title" class="font-label text-label-md text-biru-tua">Judul Berita <span class="text-light-error">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required maxlength="255"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('title') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('title') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="slug" class="font-label text-label-md text-biru-tua">Slug</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" maxlength="255"
                   placeholder="Otomatis dari judul jika dikosongkan"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('slug') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('slug') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="category" class="font-label text-label-md text-biru-tua">Kategori <span class="text-light-error">*</span></label>
            <input type="text" id="category" name="category" list="category-options" value="{{ old('category', $post->category) }}" required maxlength="255"
                   placeholder="Contoh: Inkubator, Akademik, Prestasi"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('category') ? 'border-light-error' : 'border-light-outline-variant' }}">
            <datalist id="category-options">
                @foreach ($categories as $categoryOption)
                    <option value="{{ $categoryOption }}"></option>
                @endforeach
            </datalist>
            @error('category') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="published_at" class="font-label text-label-md text-biru-tua">Tanggal Terbit</label>
            <input type="datetime-local" id="published_at" name="published_at"
                   value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('published_at') ? 'border-light-error' : 'border-light-outline-variant' }}">
            <p class="font-body text-body-sm text-light-on-surface-variant">Kosongkan untuk memakai waktu saat ini ketika dipublikasikan.</p>
            @error('published_at') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="image_alt" class="font-label text-label-md text-biru-tua">Teks Alternatif Gambar</label>
            <input type="text" id="image_alt" name="image_alt" value="{{ old('image_alt', $post->image_alt) }}" maxlength="255"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('image_alt') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('image_alt') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="excerpt" class="font-label text-label-md text-biru-tua">Ringkasan Berita <span class="text-light-error">*</span></label>
        <textarea id="excerpt" name="excerpt" rows="3" required
                  class="w-full rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('excerpt') ? 'border-light-error' : 'border-light-outline-variant' }}">{{ old('excerpt', $post->excerpt) }}</textarea>
        @error('excerpt') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="content" class="font-label text-label-md text-biru-tua">Isi Berita <span class="text-light-error">*</span></label>
        <textarea id="content" name="content" rows="10" required
                  class="w-full rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('content') ? 'border-light-error' : 'border-light-outline-variant' }}">{{ old('content', $post->content) }}</textarea>
        <p class="font-body text-body-sm text-light-on-surface-variant">Pisahkan paragraf dengan baris baru atau baris kosong.</p>
        @error('content') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <label for="image" class="font-label text-label-md text-biru-tua">Gambar Berita</label>
        @if ($imageUrl)
            <div class="flex flex-wrap items-center gap-gutter-md mb-gutter-xs">
                <img src="{{ $imageUrl }}" alt="{{ $post->image_alt ?: $post->title }}" class="w-32 h-20 rounded-DEFAULT bg-light-surface border border-light-outline-variant object-cover">
                <span class="font-body text-body-sm text-light-on-surface-variant break-all">{{ $imagePath }}</span>
            </div>
        @endif
        <input type="file" id="image" name="image" accept="image/*"
               class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-sm {{ $errors->has('image') ? 'border-light-error' : 'border-light-outline-variant' }}">
        <p class="font-body text-body-sm text-light-on-surface-variant">Format gambar, maksimal 2 MB. {{ $isEdit ? 'Biarkan kosong jika tidak ingin mengganti gambar.' : '' }}</p>
        @error('image') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col sm:flex-row flex-wrap gap-gutter-md sm:gap-gutter-xl">
        <label class="inline-flex items-center gap-gutter-sm min-h-[44px] cursor-pointer">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(filter_var(old('is_published', $post->is_published), FILTER_VALIDATE_BOOLEAN)) class="w-5 h-5 accent-[#0A2463]">
            <span class="font-label text-label-md text-biru-tua">Publikasikan di halaman publik</span>
        </label>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <x-button type="submit" variant="primary" size="md" class="w-full sm:w-auto">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Berita' }}</x-button>
        <x-button href="{{ route('admin.posts.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
