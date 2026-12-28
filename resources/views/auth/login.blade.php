<x-layouts.public title="Masuk Portal" metaDescription="Masuk ke portal administrasi Sekolah Tinggi Bisnis Nusantara.">
    <section class="bg-light-surface-container-low border-b border-light-outline-variant py-section lg:py-16">
        <div class="max-w-[1248px] mx-auto px-gutter-md sm:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                <span class="self-start inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-emas-muda text-on-emas-muda font-label text-label-sm">
                    Akses Internal STBN
                </span>
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-biru-tua text-balance">Masuk Portal</h1>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
                    Portal ini hanya untuk akun admin dan editor yang dikelola oleh Sekolah Tinggi Bisnis Nusantara. Pendaftaran publik tidak tersedia.
                </p>
                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-lg text-biru-tua">Ketentuan Akses</span>
                    <p class="font-body text-body-md text-light-on-surface-variant">Admin mengelola seluruh modul portal, termasuk dashboard dan direktori inkubator.</p>
                    <p class="font-body text-body-md text-light-on-surface-variant">Editor hanya dapat mengakses berita dan pengumuman.</p>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant shadow-sm p-gutter-lg sm:p-gutter-xl">
                    <div class="flex flex-col gap-gutter-xs mb-gutter-lg">
                        <h2 class="font-title text-title-lg text-biru-tua">Identitas Akun</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">Masukkan email dan kata sandi yang telah terdaftar.</p>
                    </div>

                    @if (session('status'))
                        <div role="status" class="mb-gutter-lg rounded-DEFAULT bg-success-container text-on-success-container px-gutter-md py-gutter-sm font-body text-body-md">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (isset($retryAfter))
                        <div role="status" class="mb-gutter-lg rounded-DEFAULT bg-warning-container text-on-warning-container px-gutter-md py-gutter-sm font-body text-body-md">
                            Percobaan masuk dibatasi. Silakan coba lagi dalam {{ $retryAfter }} detik.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-gutter-lg" novalidate>
                        @csrf

                        <div class="flex flex-col gap-gutter-sm">
                            <label for="email" class="font-label text-label-lg text-biru-tua">Email</label>
                            <input id="email"
                                   name="email"
                                   type="email"
                                   value="{{ old('email', $oldEmail ?? '') }}"
                                   autocomplete="username"
                                   maxlength="255"
                                   required
                                   autofocus
                                   placeholder="nama@stbn.ac.id"
                                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface-container-lowest px-gutter-md py-gutter-sm font-body text-body-lg text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }}">
                            @error('email')
                                <p id="email-error" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-gutter-sm">
                            <label for="password" class="font-label text-label-lg text-biru-tua">Kata Sandi</label>
                            <input id="password"
                                   name="password"
                                   type="password"
                                   autocomplete="current-password"
                                   required
                                   placeholder="Masukkan kata sandi"
                                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                   class="w-full min-h-[44px] rounded-DEFAULT border bg-light-surface-container-lowest px-gutter-md py-gutter-sm font-body text-body-lg text-light-on-surface placeholder:text-light-outline focus:outline-none focus:ring-2 focus:ring-emas {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }}">
                            @error('password')
                                <p id="password-error" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <x-button type="submit" variant="navy" size="md" class="w-full">Masuk</x-button>
                    </form>

                    <p class="mt-gutter-lg font-body text-body-sm text-light-on-surface-variant">
                        Butuh bantuan akun? Hubungi administrator portal STBN.
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
