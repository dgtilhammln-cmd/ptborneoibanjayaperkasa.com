<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceCategory;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;

class PjeProductSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan kolom katalog & smart search tersedia meskipun ada migrasi tertahan
        if (Schema::hasTable('services')) {
            Schema::table('services', function (Blueprint $table) {
                if (!Schema::hasColumn('services', 'show_in_catalog')) {
                    $table->boolean('show_in_catalog')->default(true)->after('is_active');
                }
                if (!Schema::hasColumn('services', 'search_aliases')) {
                    $table->text('search_aliases')->nullable();
                }
                if (!Schema::hasColumn('services', 'business_scenarios')) {
                    $table->json('business_scenarios')->nullable();
                }
                if (!Schema::hasColumn('services', 'rating')) {
                    $table->decimal('rating', 3, 2)->nullable();
                }
                if (!Schema::hasColumn('services', 'sold_count')) {
                    $table->string('sold_count')->nullable();
                }
            });
        }

        $serviceCols = Schema::getColumnListing('services');
        $catCols     = Schema::getColumnListing('service_categories');

        if (DB::getDriverName() === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        }
        Service::query()->delete();
        ServiceCategory::query()->delete();
        if (DB::getDriverName() === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
        Cache::forget('sitemap_xml_content');
        Cache::forget('services_page_data');
        Cache::forget('home_page_data');

        $this->command->info('Menyiapkan Kategori & Data Produk + Jasa PT Borneo Iban Jaya Perkasa...');

        // ── 2 Parent Groups: Produk & Jasa ──────────────────────────
        $produkParent = ServiceCategory::create([
            'name'          => 'Produk',
            'slug'          => 'produk',
            'description'   => 'Katalog lengkap produk manufaktur logam, komponen kontrak industri, otomotif, perkakas, konstruksi, dan sound system PT Borneo Iban Jaya Perkasa. Melayani pembelian grosir dan satuan dengan pengiriman ke seluruh Indonesia.',
            'meta_title'    => 'Katalog Produk Logam & Industri | PT Borneo Iban Jaya Perkasa',
            'meta_desc'     => 'Produk manufaktur logam PT Borneo Iban Jaya Perkasa Waru Sidoarjo: grosir & satuan, siap kirim ke seluruh Indonesia.',
            'meta_keywords' => 'produk logam, grosir satuan, kontraktor industri, sidoarjo, seluruh indonesia',
        ]);

        $jasaParent = ServiceCategory::create([
            'name'          => 'Jasa',
            'slug'          => 'jasa',
            'description'   => 'Layanan jasa fabrikasi dan pemrosesan logam presisi PT Borneo Iban Jaya Perkasa meliputi jasa potong, plong, tekuk, dan swaging/tiruskan pipa. Melayani kebutuhan industri dan proyek di seluruh Indonesia.',
            'meta_title'    => 'Jasa Fabrikasi & Pemrosesan Logam | PT Borneo Iban Jaya Perkasa',
            'meta_desc'     => 'Jasa potong, plong, tekuk, dan swaging pipa presisi oleh PT Borneo Iban Jaya Perkasa Sidoarjo. Melayani seluruh Indonesia.',
            'meta_keywords' => 'jasa fabrikasi logam, jasa potong, jasa plong, jasa tekuk, swaging pipa, sidoarjo, indonesia',
        ]);

        // ── Child Categories: PRODUK ────────────────────────────────
        $produkCats = [
            [
                'key'         => 'kontrak',
                'name'        => 'Komponen Kontrak Industri',
                'slug'        => 'komponen-kontrak-industri',
                'description' => 'Produksi komponen logam sesuai pesanan surat kontrak industri seperti Seal Spacer, Long Screw, dan Panggangan. Tersedia pemesanan grosir maupun satuan dengan pengiriman ke seluruh Indonesia.',
                'keywords'    => 'seal spacer, long screw, panggangan, kontraktor industri, grosir, satuan, seluruh indonesia',
                'items'       => [
                    ['name' => 'Seal Spacer', 'short' => 'Komponen Seal Spacer presisi untuk kebutuhan kontrak industri. Tersedia grosir & satuan, kirim seluruh Indonesia.', 'aliases' => 'seal spacer, spacer industri, ring spacer logam'],
                    ['name' => 'Long Screw', 'short' => 'Long Screw / baut panjang presisi produksi kontrak industri. Melayani grosir & satuan ke seluruh Indonesia.', 'aliases' => 'long screw, baut panjang, komponen kontrak'],
                    ['name' => 'Panggangan', 'short' => 'Panggangan logam kokoh hasil produksi manufaktur PT BIJP. Tersedia pembelian grosir & satuan seluruh Indonesia.', 'aliases' => 'panggangan besi, panggangan logam, grill panggangan'],
                ],
            ],
            [
                'key'         => 'otomotif',
                'name'        => 'Otomotif & Sepeda Motor',
                'slug'        => 'otomotif-sepeda-motor',
                'description' => 'Part dan komponen otomotif & sepeda motor produksi PT Borneo Iban Jaya Perkasa: Pangkon Plat Nomor Mobil, Pedal Rem Belakang, Footstep Penumpang, Kunci Busi 2-Tak Honda. Melayani grosir dan satuan ke seluruh Indonesia.',
                'keywords'    => 'pangkon plat nomor mobil, pedal rem belakang, footstep penumpang, kunci busi 2 tak honda, part sepeda motor, grosir satuan',
                'items'       => [
                    ['name' => 'Pangkon Plat Nomor Mobil', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/bdfb8e65-83d3-44d3-8ab9-f6b586c4657a.webp', 'short' => 'Pangkon / dudukan plat nomor mobil bahan logam kokoh & presisi. Bisa grosir dan satuan, kirim seluruh Indonesia.', 'aliases' => 'pangkon plat, dudukan plat nomor mobil, bracket plat mobil'],
                    ['name' => 'Pedal Rem Belakang', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/ffc53fe9-c598-4492-b2d7-69b8238845f8.webp', 'short' => 'Pedal rem belakang sepeda motor produksi berkelanjutan PT BIJP. Melayani grosir & satuan ke seluruh Indonesia.', 'aliases' => 'pedal rem, pedal rem belakang motor, tuas rem belakang'],
                    ['name' => 'Footstep Pijakan Kaki Penumpang', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/ffc53fe9-c598-4492-b2d7-69b8238845f8.webp', 'short' => 'Footstep pijakan kaki penumpang sepeda motor kuat & presisi. Tersedia grosir maupun satuan untuk seluruh Indonesia.', 'aliases' => 'footstep motor, pijakan kaki penumpang, footstep belakang'],
                    ['name' => 'Kunci Busi Motor Dua Tak Honda', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/e1793b2a-0e0c-4072-8bb6-1ae7e4190c60.webp', 'short' => 'Kunci busi khusus motor dua tak Honda presisi & tahan lama. Tersedia pembelian grosir & satuan kirim seluruh Indonesia.', 'aliases' => 'kunci busi 2 tak, kunci busi honda, kunci busi motor'],
                    ['name' => 'Part Sepeda Motor', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/e1793b2a-0e0c-4072-8bb6-1ae7e4190c60.webp', 'short' => 'Aneka part dan komponen logam sepeda motor berkualitas. Melayani pemesanan grosir & satuan seluruh Indonesia.', 'aliases' => 'part sepeda motor, sparepart motor logam, komponen motor'],
                ],
            ],
            [
                'key'         => 'perkakas',
                'name'        => 'Perkakas & Alat Pertukangan',
                'slug'        => 'perkakas-alat-pertukangan',
                'description' => 'Perkakas dan alat kerja logam tangguh: Parang, Kapak berbagai ukuran, Tojok/Tombak, Lot Tukang Bandul, dan Peralatan Tukang. Bisa grosir maupun satuan dengan pengiriman ke seluruh Indonesia.',
                'keywords'    => 'parang, kapak, tojok, tombak, lot tukang bandul, peralatan tukang, grosir, satuan, seluruh indonesia',
                'items'       => [
                    ['name' => 'Parang', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/33f88f4d-21a4-4d62-a145-f14fad0776cc.webp', 'short' => 'Parang baja berkualitas tinggi untuk kebutuhan perkebunan, pertanian & pertukangan. Tersedia grosir & satuan seluruh Indonesia.', 'aliases' => 'parang, parang baja, golok kerja'],
                    ['name' => 'Kapak Berbagai Ukuran', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/ba1caec7-a99c-4709-ae7c-e3380c1517df.webp', 'short' => 'Kapak logam tersedia dalam berbagai ukuran untuk keperluan tukang & lapangan. Melayani grosir & satuan seluruh Indonesia.', 'aliases' => 'kapak, kapak tukang, kapak berbagai ukuran'],
                    ['name' => 'Tojok / Tombak', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/5564031d-1a11-4ee6-ba7e-a27f84f4cf87.webp', 'short' => 'Tojok atau tombak logam kuat untuk kebutuhan perkebunan dan lapangan. Tersedia pembelian grosir & satuan seluruh Indonesia.', 'aliases' => 'tojok, tombak, tojok sawit, alat perkebunan'],
                    ['name' => 'Lot Tukang Bandul', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/d91e1ef3-cacd-4944-aaf2-ab8747af9d18.webp', 'short' => 'Lot tukang bandul presisi untuk pengukuran tegak lurus konstruksi bangunan. Bisa grosir & satuan ke seluruh Indonesia.', 'aliases' => 'lot tukang, bandul lot, unting-unting tukang'],
                    ['name' => 'Peralatan Tukang', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/87286772-5224-4acb-b36b-d4503e302b94.webp', 'short' => 'Beragam peralatan tukang berbahan logam kuat dan awet. Melayani pemesanan grosir & satuan ke seluruh Indonesia.', 'aliases' => 'peralatan tukang, perkakas tukang, alat bangunan'],
                ],
            ],
            [
                'key'         => 'konstruksi',
                'name'        => 'Konstruksi, Pagar & Bracket',
                'slug'        => 'konstruksi-pagar-bracket',
                'description' => 'Komponen konstruksi, hardware pintu besi, dan bracket: Engsel Bubut As, Part Pagar/Pintu Besi, Klem Gala berbagai ukuran, Bracket TV Dinding, dan Bracket AC. Melayani grosir & satuan seluruh Indonesia.',
                'keywords'    => 'engsel bubut as, part pagar pintu besi, klem gala, bracket tv dinding, bracket ac, grosir satuan',
                'items'       => [
                    ['name' => 'Engsel Bubut As', 'short' => 'Engsel bubut as kokoh & presisi untuk pintu besi dan gerbang. Tersedia grosir & satuan, kirim ke seluruh Indonesia.', 'aliases' => 'engsel bubut, engsel bubut as, engsel pintu besi'],
                    ['name' => 'Part Pagar / Pintu Besi', 'short' => 'Komponen dan part pagar atau pintu besi berkualitas tinggi. Melayani pembelian grosir maupun satuan seluruh Indonesia.', 'aliases' => 'part pagar, part pintu besi, aksesoris pagar besi'],
                    ['name' => 'Klem Gala Berbagai Ukuran', 'short' => 'Klem gala logam kuat tersedia dalam berbagai ukuran. Bisa beli grosir & satuan dengan pengiriman seluruh Indonesia.', 'aliases' => 'klem gala, klem pipa, klem besi'],
                    ['name' => 'Bracket TV Dinding', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/1d2da6ec-ae2b-466e-ae21-7567c6bf84d7.webp', 'short' => 'Bracket TV dinding kokoh produksi berkelanjutan PT BIJP. Melayani grosir & satuan dengan pengiriman seluruh Indonesia.', 'aliases' => 'bracket tv, bracket tv dinding, breket tv'],
                    ['name' => 'Bracket AC', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/19ce7816-f0e3-4647-93df-b79082642c35.webp', 'short' => 'Bracket AC outdoor berbahan besi tebal, kuat, dan presisi. Tersedia pembelian grosir & satuan kirim seluruh Indonesia.', 'aliases' => 'bracket ac, breket ac outdoor, dudukan ac'],
                ],
            ],
            [
                'key'         => 'audio',
                'name'        => 'Audio & Sound System',
                'slug'        => 'audio-sound-system',
                'description' => 'Komponen logam untuk perangkat audio dan sound system: Grill Speaker, Terminal Salon, dan Part Sound System. Melayani pembelian grosir dan satuan dengan pengiriman ke seluruh Indonesia.',
                'keywords'    => 'grill speaker, terminal salon, part sound system, komponen audio, grosir satuan, seluruh indonesia',
                'items'       => [
                    ['name' => 'Grill Speaker', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/584490a0-5140-4929-a3e6-876756598120.webp', 'short' => 'Grill speaker logam presisi pelindung speaker profesional. Tersedia grosir & satuan dengan pengiriman seluruh Indonesia.', 'aliases' => 'grill speaker, ram speaker, penutup speaker'],
                    ['name' => 'Terminal Salon', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/1461befe-c2ff-4b99-b8bb-6493f7edd6ce.webp', 'short' => 'Terminal salon / box speaker berkualitas untuk rakitan audio. Melayani pemesanan grosir & satuan seluruh Indonesia.', 'aliases' => 'terminal salon, terminal speaker, plat terminal box'],
                    ['name' => 'Part Sound System', 'image' => 'https://www.ptborneoibanjayaperkasa.id/storage/products/584490a0-5140-4929-a3e6-876756598120.webp', 'short' => 'Beragam part dan bracket logam untuk kebutuhan sound system. Bisa grosir & satuan dengan pengiriman ke seluruh Indonesia.', 'aliases' => 'part sound system, aksesoris box speaker, komponen audio'],
                ],
            ],
            [
                'key'         => 'custom',
                'name'        => 'Custom Produk',
                'slug'        => 'custom-produk',
                'description' => 'Menerima berbagai macam pesanan produk custom berbahan logam sesuai syarat dan ketentuan dengan komitmen kualitas terbaik dan harga kompetitif untuk seluruh Indonesia.',
                'keywords'    => 'custom produk logam, fabrikasi custom, makloon logam, grosir satuan, seluruh indonesia',
                'items'       => [
                    ['name' => 'Pesanan Produk Custom Logam', 'short' => 'Layanan produksi produk custom berbahan logam sesuai desain/spesifikasi Anda. Bisa grosir & satuan untuk seluruh Indonesia.', 'aliases' => 'produk custom, custom logam, produksi sesuai gambar'],
                ],
            ],
        ];

        // ── Child Categories: JASA ──────────────────────────────────
        $jasaCats = [
            [
                'name'        => 'Jasa Potong Material Logam',
                'slug'        => 'jasa-potong-logam',
                'image'       => 'images/services/jasa-potong.webp',
                'description' => 'Jasa potong plat, besi, dan material logam secara presisi sesuai ukuran gambar kerja dan kontrak industri. Berbasis di Waru, Sidoarjo, melayani klien di seluruh Indonesia.',
                'keywords'    => 'jasa potong logam, jasa potong plat besi, pemotongan logam sidoarjo, seluruh indonesia',
                'items'       => [
                    ['name' => 'Jasa Potong Plat & Material Logam', 'image' => 'images/services/jasa-potong.webp', 'short' => 'Layanan pemotongan plat dan material logam presisi sesuai ukuran kontrak maupun custom. Melayani seluruh Indonesia.', 'aliases' => 'jasa potong, potong plat, potong besi presisi'],
                ],
            ],
            [
                'name'        => 'Jasa Plong (Punching Logam)',
                'slug'        => 'jasa-plong-logam',
                'image'       => 'images/services/jasa-plong.webp',
                'description' => 'Jasa plong atau pelubangan plat dan komponen logam secara akurat dan konsisten. Berlokasi di Waru, Sidoarjo, siap melayani kebutuhan manufaktur di seluruh Indonesia.',
                'keywords'    => 'jasa plong logam, jasa punching plat, pelubangan besi sidoarjo, seluruh indonesia',
                'items'       => [
                    ['name' => 'Jasa Plong / Punching Komponen Logam', 'image' => 'images/services/jasa-plong.webp', 'short' => 'Layanan pelubangan (punching) plat dan komponen logam presisi untuk skala industri maupun custom di seluruh Indonesia.', 'aliases' => 'jasa plong, punching logam, jasa lubangi plat'],
                ],
            ],
            [
                'name'        => 'Jasa Tekuk (Bending Presisi)',
                'slug'        => 'jasa-tekuk-logam',
                'image'       => 'images/services/jasa-tekuk.webp',
                'description' => 'Jasa tekuk (bending) plat dan besi dengan sudut presisi untuk kebutuhan bracket, part pagar, komponen otomotif, dan industri. Melayani seluruh Indonesia.',
                'keywords'    => 'jasa tekuk logam, jasa bending plat, tekuk besi sidoarjo, seluruh indonesia',
                'items'       => [
                    ['name' => 'Jasa Tekuk / Bending Plat & Besi', 'image' => 'images/services/jasa-tekuk.webp', 'short' => 'Layanan tekuk (bending) plat dan material logam presisi untuk bracket, pagar, dan komponen industri seluruh Indonesia.', 'aliases' => 'jasa tekuk, jasa bending, tekuk plat presisi'],
                ],
            ],
            [
                'name'        => 'Jasa Swaging & Tiruskan Pipa',
                'slug'        => 'jasa-swaging-pipa',
                'image'       => 'images/services/jasa-swaging.webp',
                'description' => 'Jasa swaging atau tiruskan pipa untuk pengecilan dan pembentukan ujung pipa secara presisi. Berbasis di Waru, Sidoarjo, melayani mitra industri di seluruh Indonesia.',
                'keywords'    => 'jasa swaging pipa, jasa tiruskan pipa, pengecilan ujung pipa sidoarjo, seluruh indonesia',
                'items'       => [
                    ['name' => 'Jasa Swaging / Tiruskan Ujung Pipa', 'image' => 'images/services/jasa-swaging.webp', 'short' => 'Layanan swaging / tiruskan diameter ujung pipa logam secara presisi untuk sambungan pipa industri seluruh Indonesia.', 'aliases' => 'jasa swaging pipa, jasa tiruskan pipa, tirus pipa'],
                ],
            ],
        ];

        $order = 1;

        $categoryUseCase = [
            'Komponen Kontrak Industri'   => 'kebutuhan manufaktur berkelanjutan, perakitan mesin, konstruksi industri, dan pengadaan berbasis surat kontrak perusahaan',
            'Otomotif & Sepeda Motor'     => 'bengkel otomotif, toko suku cadang motor/mobil, distributor part kendaraan, serta pengguna harian yang mengutamakan kekuatan material',
            'Perkakas & Alat Pertukangan' => 'kebutuhan tukang bangunan, perkebunan, pertanian, proyek lapangan, serta toko alat teknik dan bangunan',
            'Konstruksi, Pagar & Bracket' => 'kontraktor bangunan, bengkel las & pagar besi, teknisi AC, instalator elektronik, serta toko material konstruksi',
            'Audio & Sound System'        => 'perakit box speaker, teknisi audio profesional, penyedia rental sound system, dan toko komponen elektronik',
            'Custom Produk'               => 'perusahaan manufaktur, proyek konstruksi, maupun pelaku usaha yang membutuhkan komponen logam khusus sesuai gambar kerja atau sampel',
        ];

        foreach ($produkCats as $catData) {
            $catPayload = array_intersect_key([
                'parent_id'     => $produkParent->id,
                'name'          => $catData['name'],
                'slug'          => $catData['slug'],
                'description'   => $catData['description'],
                'meta_title'    => $catData['name'] . ' | PT Borneo Iban Jaya Perkasa',
                'meta_desc'     => Str::limit($catData['description'], 155),
                'meta_keywords' => Str::limit($catData['keywords'], 250, ''),
            ], array_flip($catCols));
            $cat = ServiceCategory::create($catPayload);
            $useCase = $categoryUseCase[$catData['name']] ?? 'kebutuhan industri, perdagangan, dan konstruksi di seluruh Indonesia';

            foreach ($catData['items'] as $item) {
                $name = $item['name'];
                $slug = Str::slug($name);
                $desc = "<h3>Produsen &amp; Distributor {$name} Berkualitas - PT Borneo Iban Jaya Perkasa</h3>"
                      . "<p><strong>{$name}</strong> merupakan salah satu produk unggulan kategori <strong>{$catData['name']}</strong> yang diproduksi langsung oleh <strong>PT Borneo Iban Jaya Perkasa</strong> di Waru, Sidoarjo. Berawal dari UD. Borneo Putra sejak tahun <strong>2007</strong> dan resmi berbadan hukum PT pada <strong>2019</strong>, kami menghadirkan komponen logam presisi dengan daya tahan tinggi dan harga langsung dari produsen.</p>"
                      . "<h4>Mengapa Memilih {$name} dari PT Borneo Iban Jaya Perkasa?</h4>"
                      . "<ul>"
                      . "<li><strong>Material Pilihan &amp; Presisi Tinggi:</strong> Diproses dengan kontrol kualitas ketat sehingga dimensi {$name} konsisten, kokoh, dan siap pakai untuk jangka panjang.</li>"
                      . "<li><strong>Bisa Grosir &amp; Satuan:</strong> Mendukung pembelian <strong>satuan</strong> untuk kebutuhan langsung maupun pemesanan <strong>grosir / partai besar</strong> dan kontrak pengadaan rutin bagi toko, distributor, dan pabrik.</li>"
                      . "<li><strong>Harga Kompetitif Langsung Produsen:</strong> Efisiensi produksi internal memungkinkan kami memberikan penawaran harga terbaik tanpa mengurangi mutu material.</li>"
                      . "<li><strong>Legalitas Resmi &amp; Terpercaya:</strong> Perusahaan terdaftar resmi dengan Akta Notaris No. 03 (2019), SK Kemenkumham <strong>AHU-0045445.AH.01.01 Tahun 2019</strong>, NPWP <strong>92.781.045.7-643.000</strong>, dan NIB <strong>9120206942602</strong>.</li>"
                      . "</ul>"
                      . "<h4>Aplikasi Penggunaan &amp; Tips Pemilihan</h4>"
                      . "<p>{$name} sangat ideal digunakan untuk {$useCase}. Saat memilih {$name}, pastikan spesifikasi ketebalan, ukuran, dan finishing sesuai dengan beban kerja di lapangan-tim kami siap membantu merekomendasikan varian terbaik maupun menerima penyesuaian custom sesuai kebutuhan Anda.</p>"
                      . "<h4>Area Layanan &amp; Pemesanan Seluruh Indonesia</h4>"
                      . "<p>Berlokasi di <strong>Jim Ngingas Selatan RT 2 RW 1 Nomor 29, Waru, Sidoarjo, Jawa Timur</strong>, kami melayani pengiriman aman dan tepat waktu ke <strong>seluruh Indonesia</strong> (Surabaya, Sidoarjo, Jawa Timur, Jabodetabek, Jawa Tengah, Jawa Barat, Sumatera, Kalimantan, Sulawesi, Bali, hingga Indonesia Timur). Hubungi tim kami di <strong>(031) 8559-7449</strong>, WhatsApp <strong>0812-5989-6884</strong>, atau email <strong>pt.borneoibanjayaperkasa@gmail.com</strong> untuk konsultasi dan penawaran harga terbaik.</p>";

                $svcPayload = array_intersect_key([
                    'service_category_id' => $cat->id,
                    'name'                => $name,
                    'slug'                => $slug,
                    'short_desc'          => $item['short'],
                    'description'         => $desc,
                    'image'               => $item['image'] ?? null,
                    'order'               => $order++,
                    'is_active'           => true,
                    'show_in_catalog'     => true,
                    'rating'              => 5.0,
                    'sold_count'          => (string) (1200 + ($order * 45)),
                    'meta_title'          => Str::limit("Produsen & Distributor {$name} | PT Borneo Iban Jaya Perkasa", 250, ''),
                    'meta_desc'           => Str::limit("{$name} berkualitas dari PT Borneo Iban Jaya Perkasa Sidoarjo. Melayani pembelian grosir & satuan, siap kirim ke seluruh Indonesia.", 155),
                    'meta_keywords'       => Str::limit("{$name}, {$item['aliases']}, grosir {$name}, satuan {$name}, pt borneo iban jaya perkasa, sidoarjo, seluruh indonesia", 250, ''),
                    'search_aliases'      => $item['aliases'],
                    'specifications'      => [
                        ['key' => 'Produsen & Distributor', 'value' => 'PT Borneo Iban Jaya Perkasa'],
                        ['key' => 'Skala Pemesanan',        'value' => 'Grosir & Satuan'],
                        ['key' => 'Area Layanan',           'value' => 'Seluruh Indonesia'],
                        ['key' => 'Lokasi Workshop',        'value' => 'Jim Ngingas Selatan RT 2 RW 1 No. 29, Waru, Sidoarjo'],
                        ['key' => 'Legalitas Resmi',        'value' => 'NIB 9120206942602'],
                    ],
                    'faqs' => [
                        [
                            'question' => "Apakah {$name} bisa dipesan secara grosir dan satuan?",
                            'answer'   => "Ya, PT Borneo Iban Jaya Perkasa melayani pembelian {$name} baik dalam jumlah satuan maupun grosir/partai besar serta kontrak industri dengan harga bersaing.",
                        ],
                        [
                            'question' => "Apakah melayani pengiriman {$name} ke seluruh Indonesia?",
                            'answer'   => "Ya. Workshop kami berlokasi di Jim Ngingas Selatan RT 2 RW 1 Nomor 29, Waru, Sidoarjo, dan siap mengirimkan {$name} ke seluruh wilayah Indonesia.",
                        ],
                        [
                            'question' => "Bagaimana cara memesan atau meminta penawaran harga {$name}?",
                            'answer'   => "Silakan hubungi kami via WhatsApp di 0812-5989-6884, telepon (031) 8559-7449, atau email pt.borneoibanjayaperkasa@gmail.com.",
                        ],
                    ],
                ], array_flip($serviceCols));

                Service::create($svcPayload);
            }
        }

        foreach ($jasaCats as $catData) {
            $catPayload = array_intersect_key([
                'parent_id'     => $jasaParent->id,
                'name'          => $catData['name'],
                'slug'          => $catData['slug'],
                'image'         => $catData['image'] ?? null,
                'description'   => $catData['description'],
                'meta_title'    => $catData['name'] . ' | PT Borneo Iban Jaya Perkasa',
                'meta_desc'     => Str::limit($catData['description'], 155),
                'meta_keywords' => Str::limit($catData['keywords'], 250, ''),
            ], array_flip($catCols));
            $cat = ServiceCategory::create($catPayload);

            foreach ($catData['items'] as $item) {
                $name = $item['name'];
                $slug = Str::slug($name);
                $desc = "<h3>Layanan {$name} Presisi &amp; Profesional - PT Borneo Iban Jaya Perkasa</h3>"
                      . "<p><strong>{$name}</strong> adalah layanan fabrikasi dan pemrosesan logam profesional dari <strong>PT Borneo Iban Jaya Perkasa</strong> (Waru, Sidoarjo, berpengalaman sejak <strong>2007</strong>). Layanan ini dirancang untuk membantu kontraktor industri, bengkel konstruksi, produsen komponen otomotif, dan pelaku manufaktur menghasilkan komponen logam yang presisi dan siap rakit.</p>"
                      . "<h4>Keunggulan Layanan {$name} Kami</h4>"
                      . "<ul>"
                      . "<li><strong>Akurasi Sesuai Gambar Kerja:</strong> Pengerjaan mengacu pada ukuran, toleransi, dan spesifikasi teknis pada surat kontrak maupun gambar kerja custom.</li>"
                      . "<li><strong>Skala Fleksibel (Kontrak &amp; Custom):</strong> Melayani pengerjaan proyek berkelanjutan berbasis kontrak maupun order custom sesuai syarat dan ketentuan.</li>"
                      . "<li><strong>Efisiensi Waktu &amp; Biaya:</strong> Hasil potongan, lubang, tekukan, atau penirusan yang rapi mengurangi proses pengerjaan ulang sehingga menekan biaya produksi Anda.</li>"
                      . "<li><strong>Legalitas Lengkap:</strong> Didukung badan hukum resmi PT dengan SK Kemenkumham <strong>AHU-0045445.AH.01.01 Tahun 2019</strong> dan NIB <strong>9120206942602</strong>.</li>"
                      . "</ul>"
                      . "<h4>Cara Pemesanan &amp; Jangkauan Layanan Seluruh Indonesia</h4>"
                      . "<p>Workshop kami berlokasi di <strong>Jim Ngingas Selatan RT 2 RW 1 Nomor 29, Waru, Sidoarjo, Jawa Timur</strong> dan melayani mitra bisnis di <strong>seluruh Indonesia</strong>. Kirimkan spesifikasi ukuran atau kebutuhan proyek Anda melalui WhatsApp <strong>0812-5989-6884</strong>, telepon <strong>(031) 8559-7449</strong>, atau email <strong>pt.borneoibanjayaperkasa@gmail.com</strong> untuk konsultasi teknis dan estimasi harga terbaik.</p>";

                $svcPayload = array_intersect_key([
                    'service_category_id' => $cat->id,
                    'name'                => $name,
                    'slug'                => $slug,
                    'short_desc'          => $item['short'],
                    'description'         => $desc,
                    'image'               => $item['image'] ?? null,
                    'order'               => $order++,
                    'is_active'           => true,
                    'show_in_catalog'     => true,
                    'rating'              => 5.0,
                    'sold_count'          => (string) (1100 + ($order * 40)),
                    'meta_title'          => Str::limit("Produsen & Distributor {$name} | PT Borneo Iban Jaya Perkasa", 250, ''),
                    'meta_desc'           => Str::limit("{$name} presisi oleh PT Borneo Iban Jaya Perkasa Waru Sidoarjo. Melayani kontrak industri & custom untuk seluruh Indonesia.", 155),
                    'meta_keywords'       => Str::limit("{$name}, {$item['aliases']}, fabrikasi logam sidoarjo, seluruh indonesia, pt borneo iban jaya perkasa", 250, ''),
                    'search_aliases'      => $item['aliases'],
                    'specifications'      => [
                        ['key' => 'Penyedia Jasa',   'value' => 'PT Borneo Iban Jaya Perkasa'],
                        ['key' => 'Skala Layanan',   'value' => 'Kontrak Industri & Custom'],
                        ['key' => 'Area Layanan',    'value' => 'Seluruh Indonesia'],
                        ['key' => 'Lokasi Workshop', 'value' => 'Jim Ngingas Selatan RT 2 RW 1 No. 29, Waru, Sidoarjo'],
                        ['key' => 'Legalitas Resmi', 'value' => 'NIB 9120206942602'],
                    ],
                    'faqs' => [
                        [
                            'question' => "Apakah {$name} melayani pesanan custom sesuai gambar kerja?",
                            'answer'   => "Ya, kami mengerjakan {$name} sesuai spesifikasi ukuran, gambar kerja, maupun surat kontrak dengan tingkat presisi tinggi.",
                        ],
                        [
                            'question' => "Di mana lokasi workshop {$name} dan apakah melayani luar kota?",
                            'answer'   => "Workshop kami berada di Jim Ngingas Selatan RT 2 RW 1 Nomor 29, Waru, Sidoarjo, Jawa Timur, dan melayani pengerjaan serta pengiriman hasil fabrikasi ke seluruh Indonesia.",
                        ],
                    ],
                ], array_flip($serviceCols));

                Service::create($svcPayload);
            }
        }

        $this->command->info('[OK] PjeProductSeeder: Kategori & data Produk (grosir/satuan) + Jasa PT BIJP berhasil dibuat.');
    }
}
