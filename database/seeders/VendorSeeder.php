<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vendor;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = [
            [
                'name' => 'PT. Teknologi Nusantara',
                'company_name' => 'PT. Teknologi Nusantara',
                'email' => 'contact@teknus.co.id',
                'phone' => '+6281234567890',
                'address' => 'Jl. Sudirman No. 45, Jakarta Selatan',
                'status' => 'active',
                'category' => 'Technology',
                'website' => 'https://teknus.co.id',
                'contact_person' => 'Budi Santoso',
                'contact_position' => 'Direktur Utama',
                'contact_email' => 'budi@teknus.co.id',
                'contact_phone' => '+6281234567891',
                'rating' => 4.8,
            ],
            [
                'name' => 'CV. Bangun Jaya Abadi',
                'company_name' => 'CV. Bangun Jaya Abadi',
                'email' => 'info@bangunjaya.com',
                'phone' => '+6281345678901',
                'address' => 'Kawasan Industri Cikarang Blok A2, Bekasi',
                'status' => 'active',
                'category' => 'Construction',
                'website' => 'https://bangunjaya.com',
                'contact_person' => 'Siti Aminah',
                'contact_position' => 'Manajer Proyek',
                'contact_email' => 'siti@bangunjaya.com',
                'contact_phone' => '+6281345678902',
                'rating' => 4.5,
            ],
            [
                'name' => 'PT. Energi Hijau Indonesia',
                'company_name' => 'PT. Energi Hijau Indonesia',
                'email' => 'sales@energihijau.id',
                'phone' => '+628112345678',
                'address' => 'Jl. Raya Bogor KM 30, Depok',
                'status' => 'pending',
                'category' => 'Energy',
                'website' => 'https://energihijau.id',
                'contact_person' => 'Rahmat Hidayat',
                'contact_position' => 'Kepala Penjualan',
                'contact_email' => 'rahmat@energihijau.id',
                'contact_phone' => '+628112345679',
                'rating' => 0.0,
            ],
            [
                'name' => 'CV. Keamanan Prima',
                'company_name' => 'CV. Keamanan Prima',
                'email' => 'support@keamananprima.com',
                'phone' => '+628567890123',
                'address' => 'Ruko Grand Wisata, Bekasi',
                'status' => 'active',
                'category' => 'Security',
                'website' => 'https://keamananprima.com',
                'contact_person' => 'Joko Widodo',
                'contact_position' => 'Operasional',
                'contact_email' => 'joko@keamananprima.com',
                'contact_phone' => '+628567890124',
                'rating' => 4.2,
            ],
             [
                'name' => 'PT. Logistik Cepat Tanggap',
                'company_name' => 'PT. Logistik Cepat Tanggap',
                'email' => 'info@logistikcepat.id',
                'phone' => '+628198765432',
                'address' => 'Jl. Pelabuhan Tanjung Priok, Jakarta Utara',
                'status' => 'active',
                'category' => 'Logistics',
                'website' => 'https://logistikcepat.id',
                'contact_person' => 'Dewi Lestari',
                'contact_position' => 'Manajer Logistik',
                'contact_email' => 'dewi@logistikcepat.id',
                'contact_phone' => '+628198765433',
                'rating' => 4.7,
            ],
        ];

        foreach ($vendors as $vendorData) {
            Vendor::updateOrCreate(
                ['email' => $vendorData['email']],
                $vendorData
            );
        }
    }
}
