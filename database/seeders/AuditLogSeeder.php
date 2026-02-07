<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AuditLog;
use App\Models\User;

class AuditLogSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        if ($users->isEmpty()) {
            return;
        }

        $activities = [
            ['action' => 'User Login', 'desc' => 'Login berhasil dari IP 192.168.1.10', 'module' => 'Auth'],
            ['action' => 'Create Project', 'desc' => 'Membuat proyek baru "Renovasi Gudang"', 'module' => 'Project'],
            ['action' => 'Update Contract', 'desc' => 'Memperbarui klausul pembayaran Kontrak #CTR-2024-001', 'module' => 'Contract'],
            ['action' => 'Approve Invoice', 'desc' => 'Menyetujui pembayaran Invoice #INV-2024-005', 'module' => 'Finance'],
            ['action' => 'Upload Document', 'desc' => 'Mengunggah dokumen legalitas vendor PT. Teknlogi Nusantara', 'module' => 'Vendor'],
            ['action' => 'System Backup', 'desc' => 'Backup sistem mingguan otomatis berhasil', 'module' => 'System'],
            ['action' => 'Failed Login', 'desc' => 'Percobaan login gagal user admin@app.com', 'module' => 'Auth'],
            ['action' => 'Export Report', 'desc' => 'Mengunduh Laporan Keuangan Q1 2024', 'module' => 'Report'],
        ];

        // Generate 20 recent logs
        for ($i = 0; $i < 20; $i++) {
            $user = $users->random();
            $activity = $activities[array_rand($activities)];
            
            // Create logs with decreasing time (most recent first)
            $time = now()->subMinutes($i * rand(5, 30)); 

            AuditLog::create([
                'user_id' => $user->id,
                'action' => $activity['action'],
                'module' => $activity['module'],
                'description' => $activity['desc'] . ($user ? " oleh {$user->name}" : ""),
                'ip_address' => '192.168.1.' . rand(10, 250),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'created_at' => $time,
                'updated_at' => $time,
                'status' => 'success',
            ]);
        }
    }
}
