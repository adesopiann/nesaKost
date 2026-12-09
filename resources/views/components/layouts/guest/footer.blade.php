<footer class="border-t border-slate-100 bg-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-5 px-6 py-8 md:flex-row md:items-center md:justify-between">
        <a href="{{ route('guest.home') }}" class="flex shrink-0 items-center">
            <img src="{{ asset('nesakost-logo-icon.svg') }}" alt="NesaKost Logo" class="h-8 w-8 object-contain">
            <span class="text-xl font-semibold tracking-tight text-slate-900 pt-3">
                esa<span class="text-blue-900">Kost</span>
            </span>
        </a>

        <p class="text-xs text-slate-400">Platform pencarian kost untuk mahasiswa UNESA.</p>
        <div class="flex flex-wrap gap-x-6 gap-y-3 text-xs text-slate-500">

            @if (auth()->check() && auth()->user()->role === 'tenant')
                <a href="{{ route('tenant.dashboard') }}" class="hover:text-blue-900">
                    Dashboard
                </a>

                <a href="{{ route('guest.home') }}" class="hover:text-blue-900">
                    Cari Kamar
                </a>

                <a href="{{ route('tenant.kamar-saya') }}" class="hover:text-blue-900">
                    Kamar Saya
                </a>

                <a href="{{ route('tenant.informasi-sewa') }}" class="hover:text-blue-900">
                    Informasi Sewa
                </a>

                <a href="{{ route('tenant.riwayat-pembayaran') }}" class="hover:text-blue-900">
                    Riwayat Pembayaran
                </a>

                <a href="{{ route('tenant.profil.index') }}" class="hover:text-blue-900">
                    Profil
                </a>
            @else
                <a href="{{ route('guest.home') }}#cari" class="hover:text-blue-900">
                    Cari Kost
                </a>

                <a href="{{ route('guest.home') }}#pemilik" class="hover:text-blue-900">
                    Untuk Pemilik Kost
                </a>
            @endif

        </div>
    </div>
    <div class="border-t border-slate-100 py-4 text-center text-xs text-slate-400">
        © {{ date('Y') }} nesaKost. All rights reserved.
    </div>
</footer>
