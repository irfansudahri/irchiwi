@extends('layouts.app')

@section('title', 'Masuk Admin | Irchiwi')

@section('body')
    <main class="flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-md rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-teal-800 hover:text-teal-950">
                <span aria-hidden="true">←</span> Kembali ke beranda Irchiwi
            </a>

            <h1 id="main-content" tabindex="-1" class="mt-6 text-2xl font-extrabold tracking-tight text-slate-950">
                Masuk Panel Admin
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Kelola portofolio proyek dan pesan konsultasi masuk.
            </p>

            @if($errors->any())
                <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-900">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.attempt') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-900">
                        Email Admin
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="username"
                        spellcheck="false"
                        enterkeyhint="next"
                        required
                        class="field-input"
                    >
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="password" class="text-sm font-semibold text-slate-900">
                            Kata Sandi
                        </label>
                        <button
                            id="toggle-password"
                            type="button"
                            aria-pressed="false"
                            aria-describedby="toggle-password-note"
                            class="text-xs font-semibold text-teal-800 hover:text-teal-950"
                        >
                            Tampilkan
                        </button>
                        <span id="toggle-password-note" class="visually-hidden">Peringatan: menampilkan kata sandi di layar.</span>
                    </div>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        enterkeyhint="done"
                        minlength="8"
                        required
                        class="field-input"
                    >
                </div>

                <div class="flex items-center gap-2.5">
                    <input
                        id="remember"
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="h-4 w-4 rounded border-stone-400 accent-teal-800"
                    >
                    <label for="remember" class="text-sm text-slate-700">
                        Ingat sesi di perangkat ini
                    </label>
                </div>

                <button
                    type="submit"
                    class="inline-flex min-h-12 w-full items-center justify-center rounded-xl bg-slate-950 px-5 py-3 text-base font-semibold text-white transition-colors hover:bg-slate-800"
                >
                    Masuk
                </button>
            </form>
        </div>
    </main>
@endsection
