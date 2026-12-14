<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => env('ADMIN_EMAIL', 'admin@irchiwi.id'),
        ]);

        if (! $admin->exists) {
            $admin->name = 'Admin Irchiwi';
            $admin->password = env('ADMIN_PASSWORD', 'Irchiwi#2026!');
            $admin->email_verified_at = now();
        }

        // Assigned explicitly outside mass-assignment to preserve privilege boundary.
        $admin->is_admin = true;
        $admin->save();

        $projects = [
            [
                'title' => 'NusaPay Core Ledger',
                'slug' => 'nusapay-core-ledger',
                'category' => 'Web App',
                'client_name' => 'PT Nusa Finansial Digital',
                'summary' => 'Sistem rekonsiliasi transaksi real-time untuk 1,4 juta transaksi harian dengan audit trail immutable.',
                'description' => 'Merancang ulang arsitektur ledger pembayaran dengan pemrosesan antrean terdistribusi, idempotency key ketat, serta dasbor pemantauan SLA 99,98% bagi tim operasional keuangan.',
                'tech_stack' => ['Laravel', 'Vue 3', 'MySQL', 'Redis'],
                'year' => 2026,
                'live_url' => 'https://irchiwi.id/cases/nusapay',
                'is_featured' => true,
            ],
            [
                'title' => 'KargoTrack Fleet OS',
                'slug' => 'kargotrack-fleet-os',
                'category' => 'Mobile App',
                'client_name' => 'Laju Logistik Nusantara',
                'summary' => 'Aplikasi pelacakan armada dan bukti serah terima digital untuk 2.500 kurir lintas pulau.',
                'description' => 'Membangun aplikasi mobile offline-first dan portal dispatch berbasis web yang memangkas waktu verifikasi pengiriman hingga 62% serta terintegrasi dengan ERP gudang.',
                'tech_stack' => ['Flutter', 'Laravel API', 'MySQL', 'WebSocket'],
                'year' => 2026,
                'live_url' => 'https://irchiwi.id/cases/kargotrack',
                'is_featured' => true,
            ],
            [
                'title' => 'MedikaSync EMR',
                'slug' => 'medikasync-emr',
                'category' => 'Web App',
                'client_name' => 'Jaringan Klinik Medika Utama',
                'summary' => 'Platform rekam medis elektronik multi-cabang yang siap integrasi SATUSEHAT dengan enkripsi data pasien.',
                'description' => 'Mengembangkan sistem rekam medis, antrean poli, farmasi, dan billing terpadu untuk 18 cabang klinik dengan kontrol akses berbasis peran (RBAC) dan pencatatan audit akses.',
                'tech_stack' => ['Laravel', 'Vue 3', 'MySQL', 'Docker'],
                'year' => 2025,
                'live_url' => null,
                'is_featured' => true,
            ],
            [
                'title' => 'SentraCloud AutoScale',
                'slug' => 'sentracloud-autoscale',
                'category' => 'Cloud & DevOps',
                'client_name' => 'Sentra Niaga Retail',
                'summary' => 'Migrasi infrastruktur e-commerce ke arsitektur container zero-downtime untuk menghadapi lonjakan flash sale.',
                'description' => 'Menata ulang pipeline CI/CD, observability terpusat, dan auto-scaling database read replica sehingga biaya cloud turun 34% sekaligus menjaga latensi p95 di bawah 180 ms.',
                'tech_stack' => ['Kubernetes', 'Terraform', 'MySQL', 'Prometheus'],
                'year' => 2025,
                'live_url' => null,
                'is_featured' => false,
            ],
            [
                'title' => 'AksaraDocs AI Assistant',
                'slug' => 'aksaradocs-ai-assistant',
                'category' => 'AI & Data',
                'client_name' => 'Biro Hukum & Kepatuhan Aksara',
                'summary' => 'Mesin pencarian semantik dan ringkasan kontrak hukum internal dengan isolasi data privat.',
                'description' => 'Membangun pipeline ekstraksi dokumen, pencarian hibrida, dan antarmuka verifikasi sitasi yang membantu tim legal meninjau perjanjian 4x lebih cepat tanpa mengirim data ke pihak ketiga.',
                'tech_stack' => ['Python', 'Laravel', 'Vue 3', 'MySQL'],
                'year' => 2026,
                'live_url' => null,
                'is_featured' => false,
            ],
            [
                'title' => 'KampusFlow Academic Portal',
                'slug' => 'kampusflow-academic-portal',
                'category' => 'Web App',
                'client_name' => 'Institut Teknologi Mandiri',
                'summary' => 'Portal akademik terpadu untuk KRS, penjadwalan kuliah, dan pelaporan akreditasi bagi 14.000 mahasiswa.',
                'description' => 'Menghadirkan sistem akademik responsif dengan optimasi query masa pengisian KRS serentak, integrasi SSO, serta ekspor laporan PDDIKTI otomatis.',
                'tech_stack' => ['Laravel', 'Blade', 'Vue 3', 'MySQL'],
                'year' => 2025,
                'live_url' => null,
                'is_featured' => false,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
