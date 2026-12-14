<?php

namespace Tests\Feature;

use App\Http\Controllers\LandingController;
use App\Models\Inquiry;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IrchiwiLandingAndAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_with_projects_and_security_headers(): void
    {
        Project::create([
            'title' => 'NusaPay Core Ledger',
            'slug' => 'nusapay-core-ledger',
            'category' => 'Web App',
            'client_name' => 'PT Nusa Finansial',
            'summary' => 'Sistem rekonsiliasi real-time.',
            'description' => 'Detail arsitektur sistem rekonsiliasi real-time untuk klien enterprise.',
            'tech_stack' => ['Laravel', 'Vue 3', 'MySQL'],
            'year' => 2026,
            'is_featured' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('irchiwi', false)
            ->assertSee('hero-carousel-app', false)
            ->assertSee('images/hero-engineering.jpg', false)
            ->assertSee('container-fluid', false)
            ->assertSee('NusaPay Core Ledger')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Content-Security-Policy');
    }

    public function test_contact_inquiry_persists_valid_submission_and_drops_honeypot(): void
    {
        $service = LandingController::SERVICES[0];

        $this->postJson('/inquiries', [
            'name' => 'Budi Santoso',
            'email' => 'budi@contoh.id',
            'company' => 'PT Contoh Jaya',
            'service' => $service,
            'message' => 'Kami butuh membangun platform SaaS internal berbasis Laravel dan Vue.',
        ])->assertCreated();

        $this->assertDatabaseHas('inquiries', [
            'email' => 'budi@contoh.id',
            'service' => $service,
            'status' => 'new',
        ]);

        // Honeypot filled by bot must not be stored
        $this->postJson('/inquiries', [
            'name' => 'Bot Spam',
            'email' => 'bot@spam.test',
            'service' => $service,
            'message' => 'Promo spam otomatis tidak sah.',
            'website' => 'https://spam.example',
        ])->assertCreated();

        $this->assertDatabaseMissing('inquiries', [
            'email' => 'bot@spam.test',
        ]);
    }

    public function test_contact_inquiry_rejects_unlisted_service(): void
    {
        $this->postJson('/inquiries', [
            'name' => 'Siti Aminah',
            'email' => 'siti@contoh.id',
            'service' => 'Layanan Tidak Valid',
            'message' => 'Pesan uji validasi layanan yang tidak terdaftar.',
        ])->assertUnprocessable()->assertJsonValidationErrors(['service']);
    }

    public function test_admin_boundaries_and_rate_limiting(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $regularUser = User::factory()->create([
            'email' => 'user@irchiwi.id',
            'password' => 'StrongPass#2026!',
        ]);

        // Non-admin cannot access dashboard even when authenticated
        $this->actingAs($regularUser)->get('/admin')->assertForbidden();

        // Non-admin cannot sign in through admin login
        $this->post('/admin/login', [
            'email' => 'user@irchiwi.id',
            'password' => 'StrongPass#2026!',
        ])->assertSessionHasErrors('email');

        // Rate limit triggers after 5 failed attempts
        $admin = User::factory()->create([
            'email' => 'admin@irchiwi.id',
            'password' => 'Irchiwi#2026!',
        ]);
        $admin->is_admin = true;
        $admin->save();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'email' => 'admin@irchiwi.id',
                'password' => 'WrongPassword1!',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/admin/login', [
            'email' => 'admin@irchiwi.id',
            'password' => 'Irchiwi#2026!',
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_can_manage_projects_and_rejects_javascript_urls(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@irchiwi.id',
            'password' => 'Irchiwi#2026!',
        ]);
        $admin->is_admin = true;
        $admin->save();

        $this->post('/admin/login', [
            'email' => 'admin@irchiwi.id',
            'password' => 'Irchiwi#2026!',
        ])->assertRedirect('/admin');

        // Reject javascript: XSS scheme in live_url
        $this->post('/admin/projects', [
            'title' => 'Proyek Uji XSS',
            'category' => 'Web App',
            'client_name' => 'PT Uji',
            'summary' => 'Ringkasan proyek uji keamanan URL.',
            'description' => 'Deskripsi lengkap proyek uji keamanan untuk memverifikasi validasi URL.',
            'tech_stack' => 'Laravel, Vue 3',
            'year' => 2026,
            'live_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('live_url');

        // Accept valid project
        $this->post('/admin/projects', [
            'title' => 'Portal Enterprise Irchiwi',
            'category' => 'Web App',
            'client_name' => 'PT Mitra Utama',
            'summary' => 'Portal operasional terintegrasi untuk manajemen proyek.',
            'description' => 'Membangun portal operasional terintegrasi dengan audit log dan RBAC.',
            'tech_stack' => 'Laravel, Vue 3, MySQL',
            'year' => 2026,
            'live_url' => 'https://irchiwi.id/demo',
            'is_featured' => true,
        ])->assertRedirect();

        $project = Project::where('slug', 'portal-enterprise-irchiwi')->firstOrFail();
        $this->assertSame(['Laravel', 'Vue 3', 'MySQL'], $project->tech_stack);

        // Inquiry status update & delete
        $inquiry = Inquiry::create([
            'name' => 'Andi',
            'email' => 'andi@contoh.id',
            'service' => LandingController::SERVICES[0],
            'message' => 'Halo Irchiwi, kami ingin diskusi proyek web.',
            'status' => 'new',
        ]);

        $this->patch("/admin/inquiries/{$inquiry->id}", ['status' => 'replied'])->assertRedirect();
        $this->assertDatabaseHas('inquiries', ['id' => $inquiry->id, 'status' => 'replied']);

        $this->delete("/admin/projects/{$project->id}")->assertRedirect();
        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
    }
}
