@php
    $isEdit = $user->exists;
@endphp

<div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md sm:p-gutter-lg flex flex-col gap-gutter-lg">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <label for="name" class="font-label text-label-md text-biru-tua">Nama <span class="text-light-error">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="email" class="font-label text-label-md text-biru-tua">Email <span class="text-light-error">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }}">
            @error('email') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="role" class="font-label text-label-md text-biru-tua">Peran <span class="text-light-error">*</span></label>
            <select id="role" name="role" required
                    class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('role') ? 'border-light-error' : 'border-light-outline-variant' }}">
                <option value="">Pilih Peran</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor</option>
            </select>
            @error('role') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="password" class="font-label text-label-md text-biru-tua">Kata Sandi {{ $isEdit ? '' : '*' }}</label>
            <input type="password" id="password" name="password" {{ $isEdit ? '' : 'required' }} minlength="8" autocomplete="new-password"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }}">
            <p class="font-body text-body-sm text-light-on-surface-variant">Minimal 8 karakter. {{ $isEdit ? 'Biarkan kosong jika tidak ingin mengganti kata sandi.' : '' }}</p>
            @error('password') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <label for="password_confirmation" class="font-label text-label-md text-biru-tua">Konfirmasi Kata Sandi {{ $isEdit ? '' : '*' }}</label>
            <input type="password" id="password_confirmation" name="password_confirmation" {{ $isEdit ? '' : 'required' }} minlength="8" autocomplete="new-password"
                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface px-gutter-md py-gutter-sm font-body text-body-md focus:outline-none focus:ring-2 focus:ring-emas">
        </div>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <x-button type="submit" variant="primary" size="md" class="w-full sm:w-auto">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Pengguna' }}</x-button>
        <x-button href="{{ route('admin.users.index') }}" variant="outline" size="md" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
