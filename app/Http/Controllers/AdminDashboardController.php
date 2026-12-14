<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public const CATEGORIES = [
        'Web App',
        'Mobile App',
        'Cloud & DevOps',
        'AI & Data',
    ];

    public function index(): View
    {
        return view('admin.dashboard', [
            'projects' => Project::query()->latest()->get(),
            'inquiries' => Inquiry::query()->latest()->limit(50)->get(),
            'categories' => self::CATEGORIES,
            'stats' => [
                'projects' => Project::count(),
                'featured' => Project::where('is_featured', true)->count(),
                'inquiries_new' => Inquiry::where('status', 'new')->count(),
                'inquiries_total' => Inquiry::count(),
            ],
        ]);
    }

    public function storeProject(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:120'],
            'category' => ['required', 'string', Rule::in(self::CATEGORIES)],
            'client_name' => ['required', 'string', 'min:2', 'max:120'],
            'summary' => ['required', 'string', 'min:10', 'max:280'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'tech_stack' => ['required', 'string', 'max:250'],
            'year' => ['required', 'integer', 'min:2015', 'max:'.(date('Y') + 1)],
            'live_url' => ['nullable', 'string', 'url:http,https', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $techStack = collect(explode(',', $validated['tech_stack']))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->take(8)
            ->values()
            ->all();

        $baseSlug = Str::slug($validated['title']) ?: 'project';
        $slug = $baseSlug;
        $suffix = 2;
        while (Project::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        Project::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'client_name' => $validated['client_name'],
            'summary' => $validated['summary'],
            'description' => $validated['description'],
            'tech_stack' => $techStack ?: ['Laravel'],
            'year' => $validated['year'],
            'live_url' => $validated['live_url'] ?: null,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return back()->with('admin_status', 'Proyek portofolio berhasil ditambahkan.');
    }

    public function destroyProject(Project $project): RedirectResponse
    {
        $project->delete();

        return back()->with('admin_status', 'Proyek portofolio dihapus.');
    }

    public function updateInquiryStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(['new', 'read', 'replied'])],
        ]);

        $inquiry->update(['status' => $validated['status']]);

        return back()->with('admin_status', 'Status pesan diperbarui.');
    }

    public function destroyInquiry(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return back()->with('admin_status', 'Pesan kontak dihapus.');
    }
}
