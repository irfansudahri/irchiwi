@extends('layouts.app')

@section('title', 'Irchiwi — Software House & Mitra Rekayasa Perangkat Lunak')
@section('meta_description', 'Irchiwi membantu perusahaan merancang, membangun, dan memodernisasi aplikasi web, mobile, cloud, dan AI yang aman serta siap tumbuh.')

@php
    $heroSlides = [
        [
            'id' => 'engineering',
            'eyebrow' => 'Software House · Web, Mobile & Enterprise',
            'title' => 'Perangkat lunak yang tenang di produksi, cepat dikembangkan, dan aman sejak hari pertama.',
            'subtitle' => 'Irchiwi adalah mitra rekayasa perangkat lunak bagi perusahaan yang membutuhkan sistem web, aplikasi mobile, dan platform SaaS berstandar arsitektur modern.',
            'image' => asset('images/hero-engineering.jpg'),
            'imageAlt' => 'Tim insinyur perangkat lunak Irchiwi berkolaborasi di depan monitor arsitektur sistem di studio teknologi modern.',
            'primaryLabel' => 'Jadwalkan Konsultasi Teknis',
            'primaryHref' => '#kontak',
            'secondaryLabel' => 'Lihat Studi Kasus',
            'secondaryHref' => '#portofolio',
        ],
        [
            'id' => 'cloud',
            'eyebrow' => 'Cloud & DevOps · High Availability',
            'title' => 'Infrastruktur cloud yang siap menghadapi lonjakan trafik tanpa downtime.',
            'subtitle' => 'Dari pipeline CI/CD otomatis, containerization, hingga observability real-time—kami menjaga latensi rendah dan biaya operasional tetap efisien.',
            'image' => asset('images/hero-cloud.jpg'),
            'imageAlt' => 'Lead DevOps engineer memantau telemetri server dan topologi jaringan cloud di kantor modern saat senja.',
            'primaryLabel' => 'Audit Infrastruktur Anda',
            'primaryHref' => '#kontak',
            'secondaryLabel' => 'Eksplorasi Layanan',
            'secondaryHref' => '#layanan',
        ],
        [
            'id' => 'product',
            'eyebrow' => 'Product Engineering · UI/UX & Security',
            'title' => 'Desain antarmuka presisi yang menyatu dengan keamanan kode berlapis.',
            'subtitle' => 'Setiap produk dirancang bersama desainer dan engineer senior—memastikan pengalaman pengguna yang mudah diakses sekaligus patuh pada batas keamanan data.',
            'image' => asset('images/hero-product.jpg'),
            'imageAlt' => 'Desainer produk dan software engineer meninjau antarmuka aplikasi web dan mobile pada laptop dan ponsel.',
            'primaryLabel' => 'Mulai Diskusi Proyek',
            'primaryHref' => '#kontak',
            'secondaryLabel' => 'Pelajari Cara Kerja',
            'secondaryHref' => '#proses',
        ],
    ];
@endphp

@section('body')
    <header class="sticky top-0 z-40 border-b border-stone-200/90 bg-stone-50/90 backdrop-blur-md">
        <div class="container-fluid flex items-center justify-between py-4">
            <a href="{{ route('landing') }}" class="flex items-center gap-2.5 text-lg font-extrabold tracking-tight text-slate-950">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-950 text-sm font-bold text-teal-300" aria-hidden="true">ir</span>
                <span>irchiwi</span>
            </a>

            <nav aria-label="Utama" class="hidden items-center gap-7 text-sm font-medium text-slate-700 md:flex">
                <a href="#layanan" class="hover:text-slate-950">Layanan</a>
                <a href="#portofolio" class="hover:text-slate-950">Portofolio</a>
                <a href="#proses" class="hover:text-slate-950">Cara Kerja</a>
                <a href="#kontak" class="hover:text-slate-950">Kontak</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex min-h-11 items-center rounded-lg border border-stone-300 px-3.5 py-2 text-sm font-semibold text-slate-800 hover:bg-white">
                            Panel Admin
                        </a>
                    @endif
                @endauth
                <a href="#kontak" class="inline-flex min-h-11 items-center rounded-lg bg-teal-800 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-teal-900">
                    Mulai Diskusi
                </a>
            </div>
        </div>
    </header>

    <main>
        {{-- Full-width Fluid Hero Carousel (Vue 3 Scroll-Snap + Real AI Photography) --}}
        <script type="application/json" id="irchiwi-hero-slides">@json($heroSlides)</script>
        <div id="hero-carousel-app">
            {{-- Server-rendered LCP fallback before Vue hydrates or when JS is disabled --}}
            <section class="relative min-h-[540px] w-full overflow-hidden bg-slate-950 text-white sm:min-h-[600px] lg:min-h-[640px]">
                <img
                    src="{{ $heroSlides[0]['image'] }}"
                    alt="{{ $heroSlides[0]['imageAlt'] }}"
                    width="1600"
                    height="900"
                    fetchpriority="high"
                    class="absolute inset-0 h-full w-full object-cover object-center"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-950/68 to-slate-950/25" aria-hidden="true"></div>
                <div class="container-fluid relative z-10 flex min-h-[540px] items-center py-20 sm:min-h-[600px] sm:py-24 lg:min-h-[640px]">
                    <div class="max-w-3xl">
                        <p class="inline-flex items-center rounded-full border border-teal-400/40 bg-teal-950/75 px-3.5 py-1 text-xs font-semibold tracking-wide text-teal-200">
                            {{ $heroSlides[0]['eyebrow'] }}
                        </p>
                        <h1 id="main-content" tabindex="-1" class="mt-5 text-3xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl lg:leading-[1.08]">
                            {{ $heroSlides[0]['title'] }}
                        </h1>
                        <p class="mt-5 max-w-2xl text-base leading-relaxed text-stone-200 sm:text-lg">
                            {{ $heroSlides[0]['subtitle'] }}
                        </p>
                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <a href="{{ $heroSlides[0]['primaryHref'] }}" class="inline-flex min-h-12 items-center rounded-xl bg-teal-600 px-6 py-3 text-base font-semibold text-white hover:bg-teal-500">
                                {{ $heroSlides[0]['primaryLabel'] }}
                            </a>
                            <a href="{{ $heroSlides[0]['secondaryHref'] }}" class="inline-flex min-h-12 items-center rounded-xl border border-white/35 bg-slate-950/45 px-6 py-3 text-base font-semibold text-white hover:bg-white/15">
                                {{ $heroSlides[0]['secondaryLabel'] }}
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        {{-- Engineering Metrics Strip (Container Fluid) --}}
        <section class="border-b border-stone-200 bg-white">
            <div class="container-fluid py-10">
                <dl class="grid grid-cols-2 gap-6 sm:grid-cols-4">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Sistem di Produksi</dt>
                        <dd class="mt-1 text-3xl font-extrabold tracking-tight text-slate-950">45+</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Rata-rata Uptime SLA</dt>
                        <dd class="mt-1 text-3xl font-extrabold tracking-tight text-slate-950">99,95%</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Insinyur Senior</dt>
                        <dd class="mt-1 text-3xl font-extrabold tracking-tight text-slate-950">24</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Pengalaman Industri</dt>
                        <dd class="mt-1 text-3xl font-extrabold tracking-tight text-slate-950">6+ Thn</dd>
                    </div>
                </dl>
            </div>
        </section>

        {{-- Layanan (Container Fluid) --}}
        <section id="layanan" class="py-20 sm:py-24">
            <div class="container-fluid">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-widest text-teal-800">Layanan Kami</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        Fokus pada arsitektur yang tahan lama, bukan sekadar prototipe.
                    </h2>
                </div>

                <ul class="mt-12 grid gap-6 sm:grid-cols-2 xl:grid-cols-4" role="list">
                    <li class="reveal-on-scroll rounded-2xl border border-stone-200 bg-white p-6">
                        <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-800" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 20h8M12 18v2"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-950">Web &amp; Platform SaaS</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Aplikasi web bisnis, ERP khusus, dan portal multi-tenant berbasis Laravel, Vue, dan MySQL dengan performa tinggi.
                        </p>
                    </li>

                    <li class="reveal-on-scroll rounded-2xl border border-stone-200 bg-white p-6">
                        <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-800" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-950">Aplikasi Mobile</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Aplikasi iOS dan Android yang responsif, mendukung mode offline, serta terintegrasi mulus dengan backend perusahaan.
                        </p>
                    </li>

                    <li class="reveal-on-scroll rounded-2xl border border-stone-200 bg-white p-6">
                        <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-800" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 14.5A4.5 4.5 0 0 1 8.5 10H10a5 5 0 0 1 9.58 1.5A3.5 3.5 0 0 1 19 18.5H7.5A3.5 3.5 0 0 1 4 14.5Z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-950">Cloud &amp; DevOps</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Otomatisasi CI/CD, containerization, observability, dan migrasi cloud tanpa gangguan operasional (zero-downtime).
                        </p>
                    </li>

                    <li class="reveal-on-scroll rounded-2xl border border-stone-200 bg-white p-6">
                        <div class="mb-4 inline-flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-800" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 5 6v6c0 4.5 3 7.7 7 9 4-1.3 7-4.5 7-9V6l-7-3Z"/><path d="m9.5 12 1.8 1.8L15 10"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-950">Audit &amp; Modernisasi</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Peninjauan keamanan kode, pembaruan sistem legacy, serta penguatan autentikasi dan perlindungan data pelanggan.
                        </p>
                    </li>
                </ul>
            </div>
        </section>

        {{-- Portofolio (Container Fluid + Vue 3 Interactive Island + Native <dialog>) --}}
        <section id="portofolio" class="border-y border-stone-200 bg-stone-100/60 py-20 sm:py-24">
            <div class="container-fluid">
                <div class="mb-10 max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-widest text-teal-800">Portofolio Pilihan</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        Karya nyata yang menopang operasional klien kami.
                    </h2>
                </div>

                <script type="application/json" id="irchiwi-projects-data">@json($projects)</script>
                <div id="portfolio-showcase">
                    <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3" role="list">
                        @foreach($projects as $project)
                            <li class="rounded-2xl border border-stone-200 bg-white p-6">
                                <p class="text-xs font-semibold uppercase tracking-wide text-teal-800">{{ $project->category }} · {{ $project->year }}</p>
                                <h3 class="mt-2 text-xl font-bold text-slate-950">{{ $project->title }}</h3>
                                <p class="mt-1 text-sm text-slate-500">{{ $project->client_name }}</p>
                                <p class="mt-3 text-sm text-slate-600">{{ $project->summary }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        {{-- Cara Kerja (Container Fluid) --}}
        <section id="proses" class="py-20 sm:py-24">
            <div class="container-fluid">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-widest text-teal-800">Metodologi</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        Transparan di setiap sprint, terukur di setiap rilis.
                    </h2>
                </div>

                <ol class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                    <li class="reveal-on-scroll rounded-2xl border border-stone-200 bg-white p-6">
                        <span class="text-sm font-extrabold text-teal-800">01</span>
                        <h3 class="mt-3 text-lg font-bold text-slate-950">Discovery &amp; Arsitektur</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Memetakan kebutuhan bisnis, batas keamanan, model data, dan ruang lingkup rilis pertama secara ringkas.
                        </p>
                    </li>
                    <li class="reveal-on-scroll rounded-2xl border border-stone-200 bg-white p-6">
                        <span class="text-sm font-extrabold text-teal-800">02</span>
                        <h3 class="mt-3 text-lg font-bold text-slate-950">Pengembangan Iteratif</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Sprint mingguan dengan demo langsung di lingkungan staging agar umpan balik bisnis langsung masuk ke kode.
                        </p>
                    </li>
                    <li class="reveal-on-scroll rounded-2xl border border-stone-200 bg-white p-6">
                        <span class="text-sm font-extrabold text-teal-800">03</span>
                        <h3 class="mt-3 text-lg font-bold text-slate-950">Pengujian &amp; Audit Keamanan</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Pengujian otomatis, verifikasi aksesibilitas, dan audit batas kepercayaan sebelum aplikasi menyentuh pengguna.
                        </p>
                    </li>
                    <li class="reveal-on-scroll rounded-2xl border border-stone-200 bg-white p-6">
                        <span class="text-sm font-extrabold text-teal-800">04</span>
                        <h3 class="mt-3 text-lg font-bold text-slate-950">Peluncuran &amp; Pendampingan</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Serah terima dokumentasi lengkap, pemantauan performa produksi, serta dukungan pengembangan berkelanjutan.
                        </p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- Kontak (Container Fluid + Vue 3 Form) --}}
        <section id="kontak" class="border-t border-stone-200 bg-white py-20 sm:py-24">
            <div class="container-fluid grid gap-12 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <p class="text-xs font-bold uppercase tracking-widest text-teal-800">Hubungi Kami</p>
                    <h2 id="contact-form-heading" class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        Siap membangun produk digital berikutnya?
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-slate-600">
                        Ceritakan tantangan teknis atau rencana produk Anda. Tim engineering lead Irchiwi akan merespons dengan estimasi pendekatan dalam 1 hari kerja.
                    </p>

                    <dl class="mt-8 space-y-4 border-t border-stone-200 pt-6 text-sm">
                        <div>
                            <dt class="font-semibold text-slate-900">Email</dt>
                            <dd class="text-slate-600">halo@irchiwi.id</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-slate-900">Kantor</dt>
                            <dd class="text-slate-600">Jakarta Selatan &amp; Bandung, Indonesia</dd>
                        </div>
                        <div>
                            <dt class="font-semibold text-slate-900">Jam Operasional</dt>
                            <dd class="text-slate-600">Senin – Jumat, 09.00 – 18.00 WIB</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-stone-200 bg-stone-50 p-6 sm:p-8 lg:col-span-7">
                    @if(session('inquiry_success'))
                        <div role="status" class="mb-5 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900">
                            {{ session('inquiry_success') }}
                        </div>
                    @endif

                    <script type="application/json" id="irchiwi-services-data">@json($services)</script>
                    <div id="contact-form-app" data-action="{{ route('inquiries.store') }}">
                        <form action="{{ route('inquiries.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="fb-name" class="mb-1 block text-sm font-semibold text-slate-900">Nama Lengkap *</label>
                                <input id="fb-name" type="text" name="name" required autocomplete="name" class="field-input" value="{{ old('name') }}">
                            </div>
                            <div>
                                <label for="fb-email" class="mb-1 block text-sm font-semibold text-slate-900">Email Kerja *</label>
                                <input id="fb-email" type="email" name="email" required autocomplete="email" spellcheck="false" class="field-input" value="{{ old('email') }}">
                            </div>
                            <div>
                                <label for="fb-company" class="mb-1 block text-sm font-semibold text-slate-900">Perusahaan (opsional)</label>
                                <input id="fb-company" type="text" name="company" autocomplete="organization" class="field-input" value="{{ old('company') }}">
                            </div>
                            <div>
                                <label for="fb-service" class="mb-1 block text-sm font-semibold text-slate-900">Layanan *</label>
                                <select id="fb-service" name="service" required class="field-input">
                                    @foreach($services as $service)
                                        <option value="{{ $service }}" @selected(old('service') === $service)>{{ $service }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="fb-message" class="mb-1 block text-sm font-semibold text-slate-900">Ringkasan Proyek *</label>
                                <textarea id="fb-message" name="message" rows="4" required minlength="10" class="field-input">{{ old('message') }}</textarea>
                            </div>
                            <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-teal-800 px-6 py-3 text-base font-semibold text-white hover:bg-teal-900">
                                Kirim Permintaan Konsultasi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-stone-200 bg-slate-950 text-stone-300">
        <div class="container-fluid flex flex-col items-start justify-between gap-4 py-10 text-sm sm:flex-row sm:items-center">
            <div>
                <p class="font-bold text-white">PT Irchiwi Teknologi Nusantara</p>
                <p class="mt-1 text-stone-400">© {{ date('Y') }} Irchiwi. Seluruh hak cipta dilindungi.</p>
            </div>
            <nav aria-label="Footer" class="flex items-center gap-6">
                <a href="#layanan" class="hover:text-white">Layanan</a>
                <a href="#portofolio" class="hover:text-white">Portofolio</a>
                <a href="#kontak" class="hover:text-white">Kontak</a>
                <a href="{{ route('admin.login') }}" class="text-stone-400 hover:text-white">Admin</a>
            </nav>
        </div>
    </footer>
@endsection
