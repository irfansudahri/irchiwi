<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LandingController extends Controller
{
    public const SERVICES = [
        'Pengembangan Web & SaaS',
        'Aplikasi Mobile (iOS & Android)',
        'Arsitektur Cloud & DevOps',
        'Integrasi AI & Data',
        'Audit Keamanan & Modernisasi Sistem',
    ];

    public function index(): View
    {
        $projects = Project::query()
            ->orderByDesc('is_featured')
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->get();

        return view('landing', [
            'projects' => $projects,
            'services' => self::SERVICES,
        ]);
    }

    public function storeInquiry(Request $request): JsonResponse|RedirectResponse
    {
        // Honeypot trap: silently accept spam submissions without persisting.
        if (filled($request->input('website'))) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Terima kasih! Pesan Anda telah kami terima.'], 201)
                : back()->with('inquiry_success', 'Terima kasih! Pesan Anda telah kami terima.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:160'],
            'company' => ['nullable', 'string', 'max:120'],
            'service' => ['required', 'string', Rule::in(self::SERVICES)],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid (contoh: nama@perusahaan.id).',
            'service.required' => 'Pilih jenis layanan yang dibutuhkan.',
            'service.in' => 'Pilihan layanan tidak valid.',
            'message.required' => 'Ceritakan singkat kebutuhan proyek Anda.',
            'message.min' => 'Pesan minimal 10 karakter agar tim kami memahami kebutuhan Anda.',
        ]);

        Inquiry::create([
            ...$validated,
            'ip_address' => $request->ip(),
            'status' => 'new',
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Terima kasih! Tim Irchiwi akan menghubungi Anda dalam 1 hari kerja.',
            ], 201);
        }

        return back()->with('inquiry_success', 'Terima kasih! Tim Irchiwi akan menghubungi Anda dalam 1 hari kerja.');
    }
}
