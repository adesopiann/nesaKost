@extends('components.layouts.guest.container')

@section('title', $property->name . ' - nesaKost')

@push('styles')
    <style>
        html {
            scroll-behavior: auto;
        }
    </style>
@endpush

@section('content')
    <section data-page="property-detail" class="bg-slate-50 py-12">
        <div class="mx-auto max-w-7xl px-6">

            {{-- BREADCRUMB --}}
            <nav data-property-breadcrumb aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('guest.home') }}" class="hover:text-blue-900 hover:underline">
                    Cari Kost
                </a>
                <span aria-hidden="true">/</span>
                <span class="font-medium text-blue-900"> {{ $property->name }} </span>
            </nav>

            {{-- HEADER PROPERTI --}}
            <div data-property-heading class="mt-5">
                <h1 data-motion-hero class="text-3xl font-semibold text-slate-900">
                    {{ $property->name }}
                </h1>

                <p class="mt-3 text-sm text-slate-500">
                    {{ $property->address }}
                </p>

                <span
                    class="mt-4 inline-block rounded-full bg-blue-50 px-3 py-2 text-xs font-medium capitalize text-blue-900">
                    Kost {{ $property->gender_type }}
                </span>
            </div>

            {{-- GALERI PROPERTI --}}
            @php
                $branchGalleryImages = collect();
                if ($property->image_path) {
                    $branchGalleryImages->push($property->image_path);
                }
                foreach ($property->images as $branchImage) {
                    if ($branchImage->image_path) {
                        $branchGalleryImages->push($branchImage->image_path);
                    }
                }
                $branchGalleryImages = $branchGalleryImages->values();
                $branchGalleryUrls = $branchGalleryImages->map(fn ($path) => \Illuminate\Support\Facades\Storage::disk('public')->url($path))->values();
            @endphp

            <div data-property-gallery class="mt-8 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-slate-900">Foto Properti</h2>
                    <span class="text-sm text-slate-500">{{ $branchGalleryImages->count() }} foto</span>
                </div>

                @if ($branchGalleryUrls->isNotEmpty())
                    <div class="grid gap-3 md:grid-cols-[1.55fr_1fr]" data-branch-gallery-grid>
                        <button type="button" data-branch-gallery-open="0" aria-label="Buka foto utama"
                            class="group relative min-h-[260px] overflow-hidden rounded-xl bg-slate-100 md:min-h-[430px]">
                            <img src="{{ $branchGalleryUrls[0] }}" alt="Foto utama {{ $property->name }}"
                                class="absolute inset-0 h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]" loading="lazy">
                            <span class="absolute bottom-3 left-3 rounded-full bg-slate-900/75 px-3 py-1.5 text-xs font-medium text-white">Foto utama</span>
                        </button>

                        @if ($branchGalleryUrls->count() > 1)
                            <button type="button" data-branch-gallery-open="1" aria-label="Buka galeri foto tambahan"
                                class="group relative min-h-[260px] overflow-hidden rounded-xl bg-slate-100 md:min-h-[430px]">
                                <div class="grid h-full grid-cols-2 grid-rows-2 gap-1.5">
                                    @for ($thumbIndex = 1; $thumbIndex <= min(4, $branchGalleryUrls->count() - 1); $thumbIndex++)
                                        <div class="relative min-h-[130px] overflow-hidden">
                                            <img src="{{ $branchGalleryUrls[$thumbIndex] }}" alt="Foto tambahan {{ $thumbIndex }}"
                                                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]" loading="lazy">
                                        </div>
                                    @endfor
                                </div>
                                <span class="absolute inset-0 flex flex-col items-center justify-center bg-slate-950/55 text-center text-white transition group-hover:bg-slate-950/65">
                                    <span class="text-base font-semibold">Lihat foto lainnya</span>
                                    <span class="mt-1 text-sm">{{ $branchGalleryUrls->count() - 1 }} foto tambahan</span>
                                </span>
                            </button>
                        @else
                            <div class="flex min-h-[260px] items-center justify-center rounded-xl bg-slate-100 text-sm text-slate-400 md:min-h-[430px]">
                                Belum ada foto tambahan
                            </div>
                        @endif
                    </div>
                @else
                    <div class="flex h-72 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                        Foto properti belum tersedia
                    </div>
                @endif
            </div>

            {{-- LIGHTBOX GALERI CABANG --}}
            @if ($branchGalleryUrls->isNotEmpty())
                <div id="branch-gallery-lightbox" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/95 p-4" role="dialog" aria-modal="true" aria-label="Galeri {{ $property->name }}">
                    <button type="button" id="branch-gallery-close" class="absolute right-4 top-4 z-10 rounded-full bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20" aria-label="Tutup galeri">Tutup ✕</button>
                    <button type="button" id="branch-gallery-prev" class="absolute left-3 top-1/2 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-2xl text-white hover:bg-white/20 md:left-6" aria-label="Foto sebelumnya">‹</button>
                    <img id="branch-gallery-lightbox-image" src="" alt="Foto properti" class="max-h-[85vh] max-w-[85vw] rounded-xl object-contain">
                    <button type="button" id="branch-gallery-next" class="absolute right-3 top-1/2 z-10 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-2xl text-white hover:bg-white/20 md:right-6" aria-label="Foto berikutnya">›</button>
                    <div id="branch-gallery-counter" class="absolute bottom-5 text-sm font-medium text-white/80"></div>
                </div>
            @endif

            {{-- FASILITAS UMUM --}}
            <div data-property-section class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 md:p-8">
                <div>
                    <h2 data-motion-reveal class="text-2xl font-semibold text-slate-900">
                        Fasilitas Umum
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Fasilitas yang tersedia untuk penghuni kost ini.
                    </p>
                </div>

                @if ($property->facilities->isNotEmpty())
                    <div data-property-facilities class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                        @foreach ($property->facilities as $facility)
                            <div data-property-facility-card class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50 p-4 transition-shadow hover:shadow-md hover:shadow-slate-200/60">

                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-900">
                                    <i data-feather="sliders" class="h-5 w-5"></i>
                                </div>

                                <div>
                                    <h3 class="text-sm font-semibold text-slate-800">
                                        {{ $facility->facility_name }}
                                    </h3>

                                    @if ($facility->description)
                                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                            {{ $facility->description }}
                                        </p>
                                    @endif
                                </div>

                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="mt-6 rounded-xl bg-slate-50 p-6 text-center">
                        <p class="text-sm text-slate-500">
                            Informasi fasilitas umum belum tersedia.
                        </p>
                    </div>
                @endif
            </div>



            {{-- PILIHAN KAMAR --}}
            <div class="mt-10" id="daftar-kamar">
                <h2 data-motion-reveal class="text-2xl font-semibold text-slate-900">
                    Pilihan Kamar
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Lihat informasi lengkap kamar dan periksa ketersediaan pada halaman detail kamar.
                </p>

                <div data-property-rooms class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">

                    @forelse($property->rooms as $room)

                        @php
                            $currentStatus = $room->availability['status'] ?? 'unavailable';

                            $statusLabel = match ($currentStatus) {
                                'available' => 'Tersedia hari ini',
                                'occupied' => 'Sedang ditempati',
                                'reserved' => 'Sudah dipesan',
                                default => 'Tidak tersedia',
                            };

                            $statusClass = match ($currentStatus) {
                                'available' => 'bg-green-50 text-green-700',
                                'occupied' => 'bg-amber-50 text-amber-700',
                                'reserved' => 'bg-blue-50 text-blue-700',
                                default => 'bg-slate-100 text-slate-600',
                            };

                        @endphp

                        <div data-property-room-card class="overflow-hidden rounded-xl border border-slate-200 bg-white transition-shadow duration-300 hover:shadow-xl hover:shadow-slate-200/60">

                            {{-- FOTO KAMAR --}}
                            @if ($room->image_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($room->image_path) }}"
                                    alt="{{ $room->type }}" class="h-48 w-full object-cover" loading="lazy">
                            @else
                                <div class="flex h-48 items-center justify-center bg-slate-100 text-sm text-slate-400">
                                    Foto kamar belum tersedia
                                </div>
                            @endif

                            <div class="p-5">

                                <h3 class="font-semibold text-slate-800">
                                    {{ $room->type }}
                                </h3>

                                <p class="mt-3 text-lg font-semibold text-blue-900">
                                    Rp{{ number_format((float) $room->monthly_price, 0, ',', '.') }}

                                    <span class="text-xs font-normal text-slate-500">
                                        / bulan
                                    </span>
                                </p>

                                <p class="mt-3 text-sm text-slate-500">
                                    {{ $room->description }}
                                </p>

                                {{-- STATUS HARI INI --}}
                                <span
                                    class="mt-4 inline-block rounded-full px-3 py-1 text-xs font-medium {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>

                                <a href="{{ route('guest.rooms.show', $room->room_code) }}"
                                    class="mt-6 inline-flex w-full items-center justify-center rounded-lg bg-blue-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                                    Lihat Detail & Cek Ketersediaan
                                </a>

                            </div>
                        </div>

                    @empty

                        <p class="text-sm text-slate-500">
                            Belum ada kamar aktif pada properti ini.
                        </p>

                    @endforelse

                </div>
            </div>



            {{-- LOKASI KOST --}}
            <div data-property-map-panel class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 md:p-8">

                <div>
                    <h2 data-motion-reveal class="text-2xl font-semibold text-slate-900">
                        Lokasi Kost
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Temukan lokasi properti dan lihat area di sekitarnya.
                    </p>

                    <p class="mt-3 text-sm text-slate-700">
                        {{ $property->address }}
                    </p>
                </div>

                @if ($property->latitude !== null && $property->longitude !== null)
                    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200">
                        <div id="property-map" class="z-0 h-[350px] w-full md:h-[450px]"
                            data-lat="{{ $property->latitude }}" data-lng="{{ $property->longitude }}"
                            data-name="{{ $property->name }}"></div>
                    </div>

                    <a href="https://www.google.com/maps/search/?api=1&query={{ $property->latitude }},{{ $property->longitude }}"
                        target="_blank" rel="noopener noreferrer"
                        class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-blue-900 hover:underline">
                        Buka lokasi di Google Maps
                        <span>↗</span>
                    </a>
                @else
                    <div class="mt-6 rounded-xl bg-slate-50 p-8 text-center">
                        <p class="text-sm text-slate-500">
                            Lokasi peta belum tersedia untuk properti ini.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </section>

    {{-- LEAFLET MAP --}}
    @if ($property->latitude !== null && $property->longitude !== null)
        @once
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">

            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
        @endonce

        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const mapElement = document.getElementById('property-map');

                if (!mapElement || typeof L === 'undefined') {
                    return;
                }

                const lat = Number(mapElement.dataset.lat);
                const lng = Number(mapElement.dataset.lng);
                const propertyName = mapElement.dataset.name;

                if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
                    return;
                }

                const map = L.map('property-map').setView(
                    [lat, lng],
                    17
                );

                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap contributors'
                    }
                ).addTo(map);

                L.marker([lat, lng])
                    .addTo(map)
                    .bindPopup(
                        `<strong>${escapeHtml(propertyName)}</strong><br>Lokasi kost`
                    )
                    .openPopup();

                function escapeHtml(value) {
                    const element = document.createElement('div');
                    element.textContent = value;
                    return element.innerHTML;
                }

            });
        </script>
    @endif

    @if ($branchGalleryUrls->isNotEmpty())
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const images = @json($branchGalleryUrls);
                    const lightbox = document.getElementById('branch-gallery-lightbox');
                    const lightboxImage = document.getElementById('branch-gallery-lightbox-image');
                    const counter = document.getElementById('branch-gallery-counter');
                    const closeButton = document.getElementById('branch-gallery-close');
                    const prevButton = document.getElementById('branch-gallery-prev');
                    const nextButton = document.getElementById('branch-gallery-next');
                    if (!lightbox || !lightboxImage || !images.length) return;

                    let currentIndex = 0;
                    let lastFocusedElement = null;

                    function renderImage() {
                        lightboxImage.src = images[currentIndex];
                        lightboxImage.alt = `Foto properti ${currentIndex + 1}`;
                        counter.textContent = `${currentIndex + 1} / ${images.length}`;
                    }
                    function open(index) {
                        currentIndex = Math.max(0, Math.min(index, images.length - 1));
                        lastFocusedElement = document.activeElement;
                        renderImage();
                        lightbox.classList.remove('hidden');
                        lightbox.classList.add('flex');
                        document.body.style.overflow = 'hidden';
                        closeButton.focus();
                    }
                    function close() {
                        lightbox.classList.add('hidden');
                        lightbox.classList.remove('flex');
                        document.body.style.overflow = '';
                        if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') lastFocusedElement.focus();
                    }
                    function next() { currentIndex = (currentIndex + 1) % images.length; renderImage(); }
                    function prev() { currentIndex = (currentIndex - 1 + images.length) % images.length; renderImage(); }

                    document.querySelectorAll('[data-branch-gallery-open]').forEach(button => {
                        button.addEventListener('click', () => open(Number(button.dataset.branchGalleryOpen) || 0));
                    });
                    closeButton.addEventListener('click', close);
                    nextButton.addEventListener('click', next);
                    prevButton.addEventListener('click', prev);
                    lightbox.addEventListener('click', event => { if (event.target === lightbox) close(); });
                    document.addEventListener('keydown', event => {
                        if (lightbox.classList.contains('hidden')) return;
                        if (event.key === 'Escape') close();
                        if (event.key === 'ArrowRight') next();
                        if (event.key === 'ArrowLeft') prev();
                    });
                });
            </script>
        @endpush
    @endif

@endsection
