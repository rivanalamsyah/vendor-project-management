<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\User;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        // Get or create the specific PM user
        $pmUser = User::where('email', 'pm@app.com')->first();
        if (!$pmUser) {
             // Fallback if seeded out of order
             $pmUser = User::firstOrCreate(
                 ['email' => 'pm@app.com'],
                 ['name' => 'Project Manager User', 'password' => bcrypt('password')]
             );
        }
        
        $projects = [
            [
                'name' => 'Pembangunan Gedung Perkantoran Jakarta',
                'description' => 'Konstruksi gedung perkantoran 20 lantai di kawasan SCBD Jakarta Selatan, termasuk instalasi MEP dan finishing interior.',
                'project_manager_id' => $pmUser->id,
                'budget' => 25000000000.00, // 25 Milyar
                'start_date' => now()->subMonths(3)->format('Y-m-d'),
                'end_date' => now()->addMonths(9)->format('Y-m-d'),
                'status' => 'active',
                'priority' => 'high',
                'category' => 'Construction',
                'progress' => 35,
                'notes' => 'Proyek strategis utama tahun ini. Membutuhkan pengawasan ketat pada vendor MEP.',
            ],
            [
                'name' => 'Implementasi Sistem ERP Perusahaan',
                'description' => 'Digitalisasi proses bisnis mencakup modul Keuangan, HR, dan Rantai Pasok menggunakan platform SAP.',
                'project_manager_id' => $pmUser->id,
                'budget' => 5000000000.00, // 5 Milyar
                'start_date' => now()->subMonths(1)->format('Y-m-d'),
                'end_date' => now()->addMonths(5)->format('Y-m-d'),
                'status' => 'active',
                'priority' => 'critical',
                'category' => 'Technology',
                'progress' => 15,
                'notes' => 'Fase blueprint selesai. Menunggu finalisasi customization dari vendor.',
            ],
            [
                'name' => 'Renovasi Pabrik Cikarang',
                'description' => 'Perbaikan struktur atap dan lantai produksi di pabrik utama Cikarang untuk memenuhi standar ISO baru.',
                'project_manager_id' => $pmUser->id,
                'budget' => 1800000000.00, // 1.8 Milyar
                'start_date' => now()->subWeeks(2)->format('Y-m-d'),
                'end_date' => now()->addMonths(3)->format('Y-m-d'),
                'status' => 'active',
                'priority' => 'medium',
                'category' => 'Construction',
                'progress' => 5,
                'notes' => 'Vendor konstruksi baru saja mobilisasi alat.',
            ],
            [
                'name' => 'Pengadaan Infrastruktur Keamanan Siber',
                'description' => 'Instalasi firewall next-gen dan sistem deteksi intrusi untuk melindungi data sensitif perusahaan.',
                'project_manager_id' => $pmUser->id,
                'budget' => 750000000.00, // 750 Juta
                'start_date' => now()->addMonths(1)->format('Y-m-d'),
                'end_date' => now()->addMonths(4)->format('Y-m-d'),
                'status' => 'planning',
                'priority' => 'high',
                'category' => 'Security',
                'progress' => 0,
                'notes' => 'Menunggu persetujuan anggaran final dari CFO.',
            ],
            [
                'name' => 'Instalasi Panel Surya Gudang Logistik',
                'description' => 'Pemasangan panel surya atap 500kWp untuk efisiensi energi di gudang logistik utama.',
                'project_manager_id' => $pmUser->id,
                'budget' => 3200000000.00, // 3.2 Milyar
                'start_date' => now()->subMonths(6)->format('Y-m-d'),
                'end_date' => now()->subDays(5)->format('Y-m-d'),
                'status' => 'completed',
                'priority' => 'medium',
                'category' => 'Energy',
                'progress' => 100,
                'notes' => 'Proyek selesai tepat waktu. Penghematan energi mulai terlihat bulan ini.',
            ],
        ];

        foreach ($projects as $projectData) {
            Project::updateOrCreate(
                ['name' => $projectData['name']],
                $projectData
            );
        }
    }
}
