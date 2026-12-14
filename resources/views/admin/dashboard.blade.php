@extends('layouts.app')

@section('title', 'Panel Admin | Irchiwi')

@section('body')
    <header class="border-b border-stone-200 bg-white">
        <div class="container-fluid flex items-center justify-between py-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('landing') }}" class="text-base font-extrabold tracking-tight text-slate-950">
                    irchiwi <span class="font-medium text-slate-500">/ admin</span>
                </a>
                <a href="{{ route('landing') }}" class="text-sm font-medium text-teal-800 hover:underline">
                    Lihat situs
                </a>
            </div>

            <div class="flex items-center gap-4">
                <span class="hidden text-sm text-slate-600 sm:inline">{{ auth()->user()->email }}</span>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-lg border border-stone-300 px-3.5 py-2 text-sm font-semibold text-slate-800 hover:bg-stone-100">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="container-fluid space-y-10 py-10">
        <div>
            <h1 id="main-content" tabindex="-1" class="text-3xl font-extrabold tracking-tight text-slate-950">
                Dasbor Irchiwi
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Kelola daftar proyek portofolio dan pantau permintaan konsultasi dari landing page.
            </p>
        </div>

        @if(session('admin_status'))
            <div role="status" class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900">
                {{ session('admin_status') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-900">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Ringkasan --}}
        <dl class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-2xl border border-stone-200 bg-white p-5">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Proyek</dt>
                <dd class="mt-2 text-2xl font-extrabold text-slate-950">{{ $stats['projects'] }}</dd>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Proyek Unggulan</dt>
                <dd class="mt-2 text-2xl font-extrabold text-slate-950">{{ $stats['featured'] }}</dd>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pesan Baru</dt>
                <dd class="mt-2 text-2xl font-extrabold text-teal-800">{{ $stats['inquiries_new'] }}</dd>
            </div>
            <div class="rounded-2xl border border-stone-200 bg-white p-5">
                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Pesan</dt>
                <dd class="mt-2 text-2xl font-extrabold text-slate-950">{{ $stats['inquiries_total'] }}</dd>
            </div>
        </dl>

        {{-- Pesan Konsultasi Masuk --}}
        <section class="rounded-2xl border border-stone-200 bg-white p-6">
            <h2 class="text-xl font-bold text-slate-950">Pesan Konsultasi Masuk</h2>

            @if($inquiries->isEmpty())
                <p class="mt-4 text-sm text-slate-500">Belum ada permintaan konsultasi yang masuk.</p>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <caption class="visually-hidden">Daftar pesan konsultasi klien</caption>
                        <thead>
                            <tr class="border-b border-stone-200 text-xs uppercase tracking-wide text-slate-500">
                                <th scope="col" class="py-3 pr-4">Pengirim</th>
                                <th scope="col" class="py-3 pr-4">Layanan</th>
                                <th scope="col" class="py-3 pr-4">Pesan</th>
                                <th scope="col" class="py-3 pr-4">Status</th>
                                <th scope="col" class="py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach($inquiries as $inquiry)
                                <tr class="align-top">
                                    <td class="py-4 pr-4">
                                        <p class="font-semibold text-slate-950">{{ $inquiry->name }}</p>
                                        <p class="text-xs text-slate-600">{{ $inquiry->email }}</p>
                                        @if($inquiry->company)
                                            <p class="text-xs text-slate-500">{{ $inquiry->company }}</p>
                                        @endif
                                    </td>
                                    <td class="py-4 pr-4 text-slate-700">{{ $inquiry->service }}</td>
                                    <td class="max-w-md py-4 pr-4 text-slate-600">{{ $inquiry->message }}</td>
                                    <td class="py-4 pr-4">
                                        <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label for="status-{{ $inquiry->id }}" class="visually-hidden">Status untuk {{ $inquiry->name }}</label>
                                            <select id="status-{{ $inquiry->id }}" name="status" class="rounded-lg border border-stone-300 bg-white px-2.5 py-1.5 text-xs font-medium">
                                                <option value="new" @selected($inquiry->status === 'new')>Baru</option>
                                                <option value="read" @selected($inquiry->status === 'read')>Dibaca</option>
                                                <option value="replied" @selected($inquiry->status === 'replied')>Dibalas</option>
                                            </select>
                                            <button type="submit" class="rounded-lg bg-stone-900 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-stone-700">
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                    <td class="py-4 text-right">
                                        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">
                                                Hapus <span class="visually-hidden">pesan dari {{ $inquiry->name }}</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Tambah & Kelola Portofolio --}}
        <div class="grid gap-8 lg:grid-cols-12">
            <section class="rounded-2xl border border-stone-200 bg-white p-6 lg:col-span-5">
                <h2 class="text-xl font-bold text-slate-950">Tambah Proyek Portofolio</h2>
                <form action="{{ route('admin.projects.store') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="proj-title" class="mb-1 block text-sm font-semibold text-slate-900">Judul Proyek *</label>
                        <input id="proj-title" type="text" name="title" required maxlength="120" value="{{ old('title') }}" class="field-input">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="proj-category" class="mb-1 block text-sm font-semibold text-slate-900">Kategori *</label>
                            <select id="proj-category" name="category" required class="field-input">
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="proj-year" class="mb-1 block text-sm font-semibold text-slate-900">Tahun *</label>
                            <input id="proj-year" type="number" name="year" required min="2015" max="{{ date('Y') + 1 }}" value="{{ old('year', date('Y')) }}" class="field-input">
                        </div>
                    </div>
                    <div>
                        <label for="proj-client" class="mb-1 block text-sm font-semibold text-slate-900">Nama Klien *</label>
                        <input id="proj-client" type="text" name="client_name" required maxlength="120" value="{{ old('client_name') }}" class="field-input">
                    </div>
                    <div>
                        <label for="proj-summary" class="mb-1 block text-sm font-semibold text-slate-900">Ringkasan Singkat *</label>
                        <input id="proj-summary" type="text" name="summary" required maxlength="280" value="{{ old('summary') }}" class="field-input">
                    </div>
                    <div>
                        <label for="proj-desc" class="mb-1 block text-sm font-semibold text-slate-900">Detail Studi Kasus *</label>
                        <textarea id="proj-desc" name="description" rows="3" required minlength="20" class="field-input">{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label for="proj-tech" class="mb-1 block text-sm font-semibold text-slate-900">Stack Teknologi (pisahkan koma) *</label>
                        <input id="proj-tech" type="text" name="tech_stack" required placeholder="Laravel, Vue 3, MySQL" value="{{ old('tech_stack') }}" class="field-input">
                    </div>
                    <div>
                        <label for="proj-url" class="mb-1 block text-sm font-semibold text-slate-900">URL Proyek (opsional, https://)</label>
                        <input id="proj-url" type="url" name="live_url" spellcheck="false" value="{{ old('live_url') }}" class="field-input">
                    </div>
                    <div class="flex items-center gap-2.5">
                        <input id="proj-featured" type="checkbox" name="is_featured" value="1" class="h-4 w-4 rounded border-stone-400 accent-teal-800">
                        <label for="proj-featured" class="text-sm text-slate-700">Tampilkan sebagai proyek unggulan</label>
                    </div>
                    <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-teal-800 px-5 py-3 text-sm font-semibold text-white hover:bg-teal-900">
                        Simpan Proyek
                    </button>
                </form>
            </section>

            <section class="rounded-2xl border border-stone-200 bg-white p-6 lg:col-span-7">
                <h2 class="text-xl font-bold text-slate-950">Daftar Portofolio ({{ $projects->count() }})</h2>
                <ul class="mt-4 divide-y divide-stone-100" role="list">
                    @foreach($projects as $project)
                        <li class="flex items-start justify-between gap-4 py-4">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-teal-800">
                                    {{ $project->category }} · {{ $project->year }}
                                    @if($project->is_featured)
                                        <span class="ml-1 rounded bg-teal-50 px-1.5 py-0.5 text-[11px] text-teal-900">Unggulan</span>
                                    @endif
                                </p>
                                <h3 class="mt-1 font-bold text-slate-950">{{ $project->title }}</h3>
                                <p class="text-xs text-slate-500">{{ $project->client_name }}</p>
                            </div>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">
                                    Hapus <span class="visually-hidden">proyek {{ $project->title }}</span>
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
    </main>
@endsection
