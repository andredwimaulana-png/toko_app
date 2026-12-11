<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - Andzzvg Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-white to-indigo-50 font-sans antialiased">

    <div class="min-h-screen flex items-center justify-center px-4 py-8 sm:px-6">
        <div class="w-full max-w-md">

            <!-- Logo & Judul -->
            <div class="text-center mb-8">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-lg shadow-indigo-200">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Selamat Datang</h1>
                <p class="mt-1 text-lg font-semibold text-indigo-600">Andzzvg Buku</p>
                <p class="mt-2 text-sm text-gray-500">Masuk ke akunmu untuk melanjutkan.</p>
            </div>

            <!-- Card Form -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 sm:p-8">

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <!-- Login dengan kartu -->
                <div id="kartu-box"
                     class="mb-5 flex items-center gap-3 rounded-xl border border-indigo-100 bg-indigo-50 px-4 py-3 text-sm text-indigo-700">
                    <svg class="h-7 w-7 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    <div>
                        <div class="font-semibold">Masuk dengan kartu</div>
                        <div id="kartu-status" class="text-xs">Tempelkan atau scan kartu pada alat scan.</div>
                    </div>
                </div>

                <div class="flex items-center mb-5">
                    <div class="flex-grow border-t border-gray-200"></div>
                    <span class="mx-3 text-xs font-medium text-gray-400">atau masuk dengan email</span>
                    <div class="flex-grow border-t border-gray-200"></div>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                            placeholder="contoh@gmail.com"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100 transition">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-100 transition">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="flex items-center justify-between text-sm">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="ms-2 text-gray-600">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="font-medium text-indigo-600 hover:text-indigo-800">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <!-- Tombol Masuk -->
                    <button type="submit"
                        class="w-full rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-3 text-sm font-semibold text-white shadow-md hover:from-indigo-700 hover:to-violet-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                        Masuk
                    </button>
                </form>

                <!-- Pemisah -->
                <div class="flex items-center my-6">
                    <div class="flex-grow border-t border-gray-200"></div>
                    <span class="mx-3 text-xs font-medium text-gray-400">Belum punya akun?</span>
                    <div class="flex-grow border-t border-gray-200"></div>
                </div>

                <!-- Tombol Daftar -->
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="block w-full text-center rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-3 text-sm font-semibold text-indigo-700 hover:bg-indigo-100 transition">
                        Daftar Sekarang
                    </a>
                @endif
            </div>

            <!-- Info kecil di bawah card -->
            <div class="mt-6 grid grid-cols-3 gap-3 text-center text-xs text-gray-500">
                <div class="rounded-xl bg-white/70 border border-gray-100 py-3">
                    <div class="font-semibold text-gray-700">Aman</div>
                    <div class="mt-0.5">Data terlindungi</div>
                </div>
                <div class="rounded-xl bg-white/70 border border-gray-100 py-3">
                    <div class="font-semibold text-gray-700">Cepat</div>
                    <div class="mt-0.5">Masuk seketika</div>
                </div>
                <div class="rounded-xl bg-white/70 border border-gray-100 py-3">
                    <div class="font-semibold text-gray-700">Gratis</div>
                    <div class="mt-0.5">Untuk anggota</div>
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-gray-400">
                Dengan masuk, kamu setuju dengan ketentuan penggunaan Andzzvg Buku.
            </p>
        </div>
    </div>

<script>
    // ===== LOGIN DENGAN KARTU (alat scan mode keyboard) =====
    const URL_KARTU  = "{{ route('login.kartu') }}";
    const CSRF       = document.querySelector('meta[name="csrf-token"]').content;
    const boxKartu   = document.getElementById('kartu-box');
    const statusKartu = document.getElementById('kartu-status');
    const TEKS_AWAL  = 'Tempelkan atau scan kartu pada alat scan.';

    const gaya = {
        idle:   'border-indigo-100 bg-indigo-50 text-indigo-700',
        proses: 'border-amber-100 bg-amber-50 text-amber-700',
        ok:     'border-green-100 bg-green-50 text-green-700',
        gagal:  'border-red-100 bg-red-50 text-red-700',
    };

    function setStatus(tipe, teks) {
        boxKartu.className = 'mb-5 flex items-center gap-3 rounded-xl border px-4 py-3 text-sm ' + gaya[tipe];
        statusKartu.textContent = teks;
    }

    let sedangKirim = false;

    async function kirimKartu(kode) {
        if (sedangKirim) return;
        sedangKirim = true;
        setStatus('proses', 'Membaca kartu...');

        try {
            const res = await fetch(URL_KARTU, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                },
                body: JSON.stringify({ kode }),
            });
            const data = await res.json().catch(() => ({}));

            if (res.status === 419) {
                setStatus('gagal', 'Halaman kedaluwarsa. Muat ulang halaman lalu scan lagi.');
            } else if (!res.ok) {
                setStatus('gagal', data.message ?? 'Kartu tidak dikenali.');
            } else {
                setStatus('ok', 'Halo, ' + data.nama + '! Mengalihkan...');
                window.location.href = data.redirect;
                return;   // biarkan sedangKirim = true selama pindah halaman
            }
        } catch (e) {
            setStatus('gagal', 'Terjadi kesalahan jaringan.');
        }

        sedangKirim = false;
        setTimeout(() => setStatus('idle', TEKS_AWAL), 4000);
    }

    // Hapus karakter kartu yang sempat terketik ke kolom email/password
    function bersihkanInput(kode) {
        ['email', 'password'].forEach(id => {
            const el = document.getElementById(id);
            if (el && el.value.includes(kode)) el.value = el.value.replace(kode, '');
        });
    }

    function prosesKode(kode) {
        bersihkanInput(kode);
        kirimKartu(kode);
    }

    // Scanner mengetik sangat cepat; manusia jauh lebih lambat.
    let buffer = '', lastKey = 0, timer = null;

    document.addEventListener('keydown', e => {
        if (e.ctrlKey || e.metaKey || e.altKey) return;

        clearTimeout(timer);

        const now = Date.now();
        if (now - lastKey > 80) buffer = '';
        lastKey = now;

        if (e.key === 'Enter') {
            if (buffer.length >= 4) {
                e.preventDefault();          // cegah form login ikut terkirim
                const kode = buffer;
                buffer = '';
                prosesKode(kode);
            } else {
                buffer = '';
            }
            return;
        }

        if (e.key.length === 1) {
            buffer += e.key;

            // Cadangan: alat yang tidak mengirim Enter (kode angka 8+ digit)
            timer = setTimeout(() => {
                if (/^\d{8,}$/.test(buffer)) {
                    const kode = buffer;
                    buffer = '';
                    prosesKode(kode);
                }
            }, 150);
        }
    });
</script>
</body>
</html>