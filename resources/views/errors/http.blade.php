<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $status }} - nesaKost</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
@php
    $error = match ((int) $status) {
        400 => ['title' => 'Permintaan tidak dapat diproses', 'message' => 'Permintaan yang dikirim tidak dapat kami proses. Periksa kembali lalu coba lagi.', 'icon' => 'alert-circle'],
        401 => ['title' => 'Perlu masuk kembali', 'message' => 'Sesi atau autentikasi kamu tidak valid. Silakan masuk kembali untuk melanjutkan.', 'icon' => 'user'],
        403 => ['title' => 'Akses tidak diizinkan', 'message' => 'Kamu tidak memiliki izin untuk mengakses halaman ini.', 'icon' => 'shield'],
        404 => ['title' => 'Halaman tidak ditemukan', 'message' => 'Halaman yang kamu cari tidak tersedia, mungkin telah dipindahkan atau alamatnya salah.', 'icon' => 'search'],
        405 => ['title' => 'Metode permintaan tidak didukung', 'message' => 'Cara mengakses halaman ini tidak didukung. Silakan kembali ke halaman sebelumnya atau beranda.', 'icon' => 'alert-circle'],
        419 => ['title' => 'Sesi telah berakhir', 'message' => 'Sesi kamu telah berakhir demi keamanan. Muat ulang halaman atau mulai kembali dari beranda.', 'icon' => 'clock'],
        429 => ['title' => 'Terlalu banyak permintaan', 'message' => 'Kamu melakukan terlalu banyak permintaan dalam waktu singkat. Tunggu beberapa saat sebelum mencoba kembali.', 'icon' => 'shield'],
        502 => ['title' => 'Layanan sedang mengalami gangguan', 'message' => 'Kami tidak dapat menerima respons yang sesuai dari layanan terkait. Silakan coba kembali nanti.', 'icon' => 'cloud'],
        503 => ['title' => 'Layanan sementara tidak tersedia', 'message' => 'Layanan sedang tidak dapat digunakan. Silakan coba kembali beberapa saat lagi.', 'icon' => 'cloud'],
        504 => ['title' => 'Waktu permintaan habis', 'message' => 'Layanan membutuhkan waktu terlalu lama untuk merespons. Silakan coba kembali nanti.', 'icon' => 'clock'],
        default => ['title' => 'Terjadi kesalahan', 'message' => 'Maaf, terjadi kendala saat memproses permintaanmu. Silakan coba kembali nanti.', 'icon' => 'alert-circle'],
    };
@endphp
    <main class="flex min-h-screen items-center justify-center px-4 py-12">
        <section class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm sm:p-10">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    @if ($error['icon'] === 'shield')
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="M9 12l2 2 4-4"/>
                    @elseif ($error['icon'] === 'user')
                        <circle cx="12" cy="8" r="4"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/>
                    @elseif ($error['icon'] === 'search')
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
                    @elseif ($error['icon'] === 'clock')
                        <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
                    @elseif ($error['icon'] === 'cloud')
                        <path d="M20 16.2A4.8 4.8 0 0 0 18 7a6 6 0 0 0-11.6 1.5A4.5 4.5 0 0 0 7 17h12"/><path d="M12 12v6m-3-3 3 3 3-3"/>
                    @else
                        <circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>
                    @endif
                </svg>
            </div>
            <p class="mt-5 text-sm font-semibold tracking-wide text-blue-900">ERROR {{ $status }}</p>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-900">{{ $error['title'] }}</h1>
            <p class="mt-3 text-sm leading-6 text-slate-600">{{ $error['message'] }}</p>
            @if ((int) $status === 429)
                <p class="mt-3 text-xs leading-5 text-slate-500">Batas permintaan dibuat untuk melindungi layanan dan akun pengguna.</p>
            @endif
            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ route('guest.home') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-900 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-800">Ke Beranda</a>
                <button type="button" onclick="window.history.back()" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">Kembali</button>
            </div>
            <p class="mt-8 text-xs text-slate-400">nesaKost · Tempat tinggal yang lebih mudah dikelola</p>
        </section>
    </main>
</body>
</html>
