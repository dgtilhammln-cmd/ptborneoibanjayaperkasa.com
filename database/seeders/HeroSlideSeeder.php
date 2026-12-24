<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSlide;

class HeroSlideSeeder extends Seeder
{
    /**
     * Seed 3 Hero Slides untuk homepage Panca Jaya Equipment (PJE).
     * Upload gambar via: Admin -> Page Management -> Tab "Hero Section" -> Edit slide.
     */
    public function run(): void
    {
        // Hapus data lama agar tidak duplikat jika dijalankan ulang
        HeroSlide::truncate();

        $slides = [
            [
                'title'        => "Presisi Manufaktur Logam,\nKualitas Tanpa Kompromi",
                'subtitle'     => 'PT Borneo Iban Jaya Perkasa',
                'description'  => 'Perusahaan kontraktor industri, perdagangan, dan jasa fabrikasi logam terpercaya sejak 2007 dengan legalitas resmi dan standar mutu terjaga.',
                'tags'         => 'Seal Spacer, Long Screw, Bracket TV, Pedal Rem, Fabrikasi Logam',
                'stat_1_value' => '2007',
                'stat_1_label' => 'Berdiri Sejak',
                'stat_2_value' => '3 Pilar',
                'stat_2_label' => 'Industri, Dagang & Jasa',
                'stat_3_value' => 'Custom',
                'stat_3_label' => 'Kontrak & Pesanan Khusus',
                'order'        => 1,
                'is_active'    => true,
                'image'        => null,
            ],
            [
                'title'        => "Solusi Kontrak Industri,\nPerdagangan & Produk Custom",
                'subtitle'     => 'Presisi · Andal · Harga Kompetitif',
                'description'  => 'Memproduksi komponen kontrak (Seal Spacer, Long Screw, Panggangan), part otomotif & motor, perkakas tukang, hingga part sound system.',
                'tags'         => 'Kontrak Industri, Otomotif & Motor, Perkakas, Konstruksi, Audio',
                'stat_1_value' => '2019',
                'stat_1_label' => 'Resmi Berbadan PT',
                'stat_2_value' => 'NIB',
                'stat_2_label' => 'Legalitas Resmi Pemerintah',
                'stat_3_value' => 'Sidoarjo',
                'stat_3_label' => 'Workshop & Kantor Pusat',
                'order'        => 2,
                'is_active'    => true,
                'image'        => null,
            ],
            [
                'title'        => "Jasa Fabrikasi Logam:\nPotong, Plong, Tekuk & Swaging",
                'subtitle'     => 'Layanan Pemrosesan Logam Terpadu',
                'description'  => 'Didukung layanan pengerjaan logam profesional untuk kebutuhan industri, konstruksi, dan manufaktur custom dengan hasil presisi.',
                'tags'         => 'Jasa Potong, Jasa Plong, Jasa Tekuk, Swaging Pipa',
                'stat_1_value' => '4-in-1',
                'stat_1_label' => 'Layanan Fabrikasi',
                'stat_2_value' => 'B2B',
                'stat_2_label' => 'Kontrak & Retail',
                'stat_3_value' => 'Siap',
                'stat_3_label' => 'Konsultasi & Penawaran',
                'order'        => 3,
                'is_active'    => true,
                'image'        => null,
            ],
        ];

        foreach ($slides as $data) {
            HeroSlide::create($data);
        }

        $this->command->info('[OK] HeroSlideSeeder: 3 slide hero PT Borneo Iban Jaya Perkasa berhasil dibuat.');
        $this->command->info('     Upload gambar via Admin -> Page Management -> tab Hero Section.');
    }
}
