<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $status }} - nesaKost</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: #f8fafc; color: #1e293b; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        main { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 32px 16px; }
        .card { width: 100%; max-width: 520px; padding: 40px; text-align: center; background: white; border: 1px solid #e2e8f0; border-radius: 20px; box-shadow: 0 8px 30px rgba(15,23,42,.05); }
        .icon-box { width: 64px; height: 64px; margin: 0 auto; display: flex; align-items: center; justify-content: center; border-radius: 16px; background: #eff6ff; color: #1e3a8a; }
        .icon-box svg { display: block; width: 32px; height: 32px; max-width: 32px; max-height: 32px; }
        .code { margin: 20px 0 0; color: #1e3a8a; font-size: 13px; font-weight: 700; letter-spacing: .08em; }
        h1 { margin: 8px 0 0; color: #0f172a; font-size: clamp(22px, 5vw, 28px); line-height: 1.3; font-weight: 650; letter-spacing: -.025em; }
        .message { margin: 12px 0 0; color: #475569; font-size: 14px; line-height: 1.7; }
        .extra { margin: 12px 0 0; color: #64748b; font-size: 12px; line-height: 1.6; }
        .actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 32px; }
        .actions a, .actions button { min-height: 42px; display: inline-flex; align-items: center; justify-content: center; padding: 10px 20px; border-radius: 9px; font: inherit; font-size: 14px; font-weight: 600; text-decoration: none; cursor: pointer; }
        .home { background: #1e3a8a; border: 1px solid #1e3a8a; color: white; }
        .home:hover { background: #1e40af; }
        .back { background: white; border: 1px solid #cbd5e1; color: #334155; }
        .back:hover { background: #f8fafc; }
        footer { margin-top: 32px; color: #94a3b8; font-size: 12px; }
        @media (max-width: 480px) { .card { padding: 28px 22px; } .actions { flex-direction: column; } .actions a, .actions button { width: 100%; } }
    </style>
</head>
<body>
@php
    $error = match ((int) $status) {
        400 => ['title' => 'Permintaan tidak dapat diproses', 'message' => 'Permintaan yang dikirim tidak dapat kami proses. Periksa kembali lalu coba lagi.', 'icon' => 'alert-circle'],
        401 => ['title' => 'Perlu masuk kembali', 'message' => 'Sesi atau autentikasi kamu tidak valid. Silakan masuk kembali untuk melanjutkan.', 'icon' => 'user'],
        403 => ['title' => 'Akses tidak diizinkan', 'message' => 'Kamu tidak memiliki izin untuk mengakses halaman ini.', 'icon' => 'shield'],
        404 => ['title' => 'Halaman tidak ditemukan', 'message' => 'Halaman yang kamu cari tidak tersedia, mungkin telah dipindahkan atau alamatnya salah.', 'icon' => 'search'],
        405 => ['title' => 'Metode permintaan tidak didukung', 'message' => 'Cara mengakses halaman ini tidak didukung. Silakan kembali ke halaman sebelumnya atau beranda.', 'icon' => 'alert-circle'],
        419 => ['title' => 'Sesi telah berakhir', 'message' => 'Sesi kamu telah berakhir demi keamanan. Muat ulang halaman atau mulai kembali dari beranda.', 'icon' => 'clock'],
        429 => ['title' => 'Terlalu banyak permintaan', 'message' => 'Kamu melakukan terlalu banyak permintaan dalam waktu singkat. Tunggu beberapa saat sebelum mencoba kembali.', 'icon' => 'shield'],
        500 => ['title' => 'Terjadi kesalahan pada server', 'message' => 'Maaf, server mengalami kendala saat memproses permintaanmu. Silakan coba kembali nanti.', 'icon' => 'alert-circle'],
        502 => ['title' => 'Layanan sedang mengalami gangguan', 'message' => 'Kami tidak dapat menerima respons yang sesuai dari layanan terkait. Silakan coba kembali nanti.', 'icon' => 'cloud'],
        503 => ['title' => 'Layanan sementara tidak tersedia', 'message' => 'Layanan sedang tidak dapat digunakan. Silakan coba kembali beberapa saat lagi.', 'icon' => 'cloud'],
        504 => ['title' => 'Waktu permintaan habis', 'message' => 'Layanan membutuhkan waktu terlalu lama untuk merespons. Silakan coba kembali nanti.', 'icon' => 'clock'],
        default => ['title' => 'Terjadi kesalahan', 'message' => 'Maaf, terjadi kendala saat memproses permintaanmu. Silakan coba kembali nanti.', 'icon' => 'alert-circle'],
    };
@endphp
<main>
    <section class="card">
        <div class="icon-box">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
        <p class="code">ERROR {{ $status }}</p>
        <h1>{{ $error['title'] }}</h1>
        <p class="message">{{ $error['message'] }}</p>
        @if ((int) $status === 429)
            <p class="extra">Batas permintaan dibuat untuk melindungi layanan dan akun pengguna.</p>
        @endif
        <div class="actions">
            <a class="home" href="{{ route('guest.home') }}">Ke Beranda</a>
            <button class="back" type="button" onclick="window.history.back()">Kembali</button>
        </div>
        <footer>nesaKost · Tempat tinggal yang lebih mudah dikelola</footer>
    </section>
</main>
</body>
</html>
