<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\IssueReport;
use App\Models\SilsilahNode;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\TrahBranch;
use Illuminate\Database\Seeder;

class CmsInitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ==========================================
        // 1. SITE SETTINGS (WEB BUILDER CONFIGURATION)
        // ==========================================
        $settings = [
            // General & Identity
            ['key' => 'site_name', 'group' => 'general', 'value' => 'Kumpulan Wargi Sukapura (KWS)', 'type' => 'text', 'label' => 'Nama Situs Resmi'],
            ['key' => 'site_tagline', 'group' => 'general', 'value' => 'Portal Otoritas Resmi Silsilah Kumpulan Wargi Sukapura', 'type' => 'text', 'label' => 'Tagline / Slogan Subjudul'],
            ['key' => 'site_slogan', 'group' => 'general', 'value' => 'Miara Obor Silsilah Abadi — Nyegah Pareumeun Obor', 'type' => 'text', 'label' => 'Falsafah Utama Sukapura'],
            ['key' => 'site_established_year', 'group' => 'general', 'value' => '1920', 'type' => 'text', 'label' => 'Tahun Pendirian Paguyuban'],
            ['key' => 'site_logo_url', 'group' => 'general', 'value' => '/images/logo-kws.png?v=3', 'type' => 'image', 'label' => 'URL Logo KWS'],

            // Hero Section Builder
            ['key' => 'hero_badge', 'group' => 'hero', 'value' => 'KUMPULAN WARGI SUKAPURA (1920)', 'type' => 'text', 'label' => 'Teks Badge Atas Hero'],
            ['key' => 'hero_title', 'group' => 'hero', 'value' => 'Menelusuri Jejak Luhur Silsilah Sukapura Lintas Generasi', 'type' => 'text', 'label' => 'Judul Utama Hero'],
            ['key' => 'hero_description', 'group' => 'hero', 'value' => 'Dokumentasi digital pohon silsilah keluarga, ikatan garis keturunan, piagam kuno, dan khazanah sejarah agung leluhur Sukapura dari masa ke masa.', 'type' => 'textarea', 'label' => 'Deskripsi Penjelas Hero'],
            ['key' => 'hero_cta_primary_text', 'group' => 'hero', 'value' => 'Jelajahi Pohon Silsilah', 'type' => 'text', 'label' => 'Teks Tombol Aksi Utama'],
            ['key' => 'hero_cta_primary_url', 'group' => 'hero', 'value' => '/#silsilah', 'type' => 'text', 'label' => 'URL Tombol Aksi Utama'],
            ['key' => 'hero_cta_secondary_text', 'group' => 'hero', 'value' => 'Buka Galeri Kenangan', 'type' => 'text', 'label' => 'Teks Tombol Aksi Kedua'],
            ['key' => 'hero_cta_secondary_url', 'group' => 'hero', 'value' => '/galeri', 'type' => 'text', 'label' => 'URL Tombol Aksi Kedua'],

            // Dalem Sawidak Historical Banner
            ['key' => 'dalem_quote_sunda', 'group' => 'dalem', 'value' => 'Miara obor silsilah karuhun, raketkeun tali silaturahmi sakumna wargi dzuriah Sukapura sangkan teu pareumeun obor.', 'type' => 'textarea', 'label' => 'Kutipan Karuhun (Basa Sunda)'],
            ['key' => 'dalem_quote_indo', 'group' => 'dalem', 'value' => 'Merawat pelita silsilah leluhur, mempererat tali silaturahmi seluruh keluarga keturunan Sukapura agar tidak pernah padam obor silsilahnya.', 'type' => 'textarea', 'label' => 'Kutipan Karuhun (Bahasa Indonesia)'],
            ['key' => 'dalem_figure_name', 'group' => 'dalem', 'value' => 'R.N. Wirawangsa (Dalem Sawidak)', 'type' => 'text', 'label' => 'Nama Tokoh Leluhur'],
            ['key' => 'dalem_figure_title', 'group' => 'dalem', 'value' => 'Bupati Sukapura I (Muharram 1042 H / 1632 M)', 'type' => 'text', 'label' => 'Gelar & Jabatan Sejarah'],

            // Stat Counters
            ['key' => 'stat_branches_count', 'group' => 'stats', 'value' => '14', 'type' => 'number', 'label' => 'Jumlah Cabang Trah'],
            ['key' => 'stat_generations_count', 'group' => 'stats', 'value' => '14', 'type' => 'number', 'label' => 'Jumlah Generasi Tercatat'],
            ['key' => 'stat_manuscripts_count', 'group' => 'stats', 'value' => '8', 'type' => 'number', 'label' => 'Arsip Manuskrip Kuno'],
            ['key' => 'stat_verified_wargi', 'group' => 'stats', 'value' => '1.240+', 'type' => 'text', 'label' => 'Total Wargi Terdata'],

            // Contact & Secretariat
            ['key' => 'contact_address', 'group' => 'contact', 'value' => 'Bale Kasepuhan Sukapura, Jl. Mayor Elang Subandar No. 1920, Tasikmalaya, Jawa Barat', 'type' => 'textarea', 'label' => 'Alamat Sekretariat Bale Kasepuhan'],
            ['key' => 'contact_phone', 'group' => 'contact', 'value' => '+62 265 334 1920', 'type' => 'text', 'label' => 'Nomor Telepon Kantor'],
            ['key' => 'contact_whatsapp', 'group' => 'contact', 'value' => '+62 812 1920 1632', 'type' => 'text', 'label' => 'WhatsApp Layanan Wargi'],
            ['key' => 'contact_email', 'group' => 'contact', 'value' => 'sekretariat@kws.id', 'type' => 'text', 'label' => 'Surel Resmi Lembaga'],
            ['key' => 'contact_working_hours', 'group' => 'contact', 'value' => 'Senin - Sabtu: 08.00 - 16.00 WIB', 'type' => 'text', 'label' => 'Jam Operasional'],

            // Social Media
            ['key' => 'social_instagram', 'group' => 'social', 'value' => 'https://instagram.com/wargisukapura', 'type' => 'text', 'label' => 'Tautan Instagram'],
            ['key' => 'social_youtube', 'group' => 'social', 'value' => 'https://youtube.com/@KumpulanWargiSukapura', 'type' => 'text', 'label' => 'Tautan Kanal YouTube'],
            ['key' => 'social_facebook', 'group' => 'social', 'value' => 'https://facebook.com/paguyubansukapura', 'type' => 'text', 'label' => 'Tautan Facebook Group'],

            // Footer & Legal
            ['key' => 'footer_copyright', 'group' => 'footer', 'value' => '© 2026 Kumpulan Wargi Sukapura. Seluruh hak cipta dilindungi undang-undang.', 'type' => 'text', 'label' => 'Teks Hak Cipta'],
            ['key' => 'footer_description', 'group' => 'footer', 'value' => 'Lembaga wadah silaturahmi akbar dzuriah keluarga besar Kasukapuraan Priangan Timur, didirikan sejak 1920 untuk menjaga keaslian silsilah dan muruah leluhur.', 'type' => 'textarea', 'label' => 'Deskripsi Footer'],

            // About Us Complex Sections (JSON)
            [
                'key' => 'about_history_timeline',
                'group' => 'about',
                'type' => 'json',
                'label' => 'Linimasa Sejarah Sukapura',
                'value' => json_encode([
                    ['year' => '1632 M (1042 H)', 'title' => 'Pengukuhan Kadipaten Sukapura', 'desc' => 'Sultan Agung Mataram menganugerahkan piagam pengukuhan kepada R.N. Wirawangsa bergelar Tumenggung Wiradadaha I.'],
                    ['year' => '1674 - 1715 M', 'title' => 'Pemerintahan Sukaraja & Leuwiloa', 'desc' => 'Pusat pemerintahan berkembang menaungi wilayah luas dari Tasikmalaya hingga pesisir selatan Jawa Barat.'],
                    ['year' => '1832 M', 'title' => 'Era Keemasan Ibukota Manonjaya', 'desc' => 'Perpindahan pusat kadipaten ke Manonjaya dipimpin oleh R.T. Danuningrat, ditandai pembangunan Masjid Agung Manonjaya.'],
                    ['year' => '1901 M', 'title' => 'Transisi Menuju Tasikmalaya', 'desc' => 'Pusat pemerintahan dialihkan ke Kota Tasikmalaya modern dan berganti nama resmi menjadi Kabupaten Tasikmalaya.'],
                    ['year' => '1920 M', 'title' => 'Pendirian Resmi Paguyuban KWS', 'desc' => 'Para sepuh dan dzuriah Sukapura bersepakat mendirikan Kumpulan Wargi Sukapura untuk merawat keaslian garis keturunan.'],
                    ['year' => '2026 M', 'title' => 'Silsilah Digital Terpadu KWS', 'desc' => 'Transformasi digital platform silsilah interaktif modern guna menghubungkan ribuan dzuriah di seluruh Nusantara.'],
                ], JSON_UNESCAPED_UNICODE),
            ],
            [
                'key' => 'about_karuhun_sites',
                'group' => 'about',
                'type' => 'json',
                'label' => 'Situs Makam & Peninggalan Karuhun',
                'value' => json_encode([
                    ['title' => 'Makam Dalem Sawidak (Wiradadaha I)', 'location' => 'Situs Sukaraja, Tasikmalaya', 'desc' => 'Peristirahatan bupati pertama pendiri Sukapura yang terkenal dengan julukan Dalem Sawidak.'],
                    ['title' => 'Makam Para Dalem Manonjaya', 'location' => 'Kompleks Pemakaman Dalem Pasirhuni, Manonjaya', 'desc' => 'Kompleks makam bupati-bupati Sukapura era keemasan Manonjaya beserta para sesepuh wargi.'],
                    ['title' => 'Masjid Agung Manonjaya', 'location' => 'Pusat Alun-alun Manonjaya', 'desc' => 'Cagar budaya nasional yang didirikan tahun 1832 sebagai simbol kejayaan peradaban Islam dan Sunda.'],
                ], JSON_UNESCAPED_UNICODE),
            ],
            [
                'key' => 'about_cultural_values',
                'group' => 'about',
                'type' => 'json',
                'label' => 'Falsafah Luhur Sukapura',
                'value' => json_encode([
                    ['title' => 'Inget Ka Purwadaksi', 'desc' => 'Senantiasa mengingat asal-usul diri, jejak leluhur, dan amanah sejarah agar tidak tersesat dalam melangkah.'],
                    ['title' => 'Tri Tangtu di Bumi', 'desc' => 'Keseimbangan tatanan kepemimpinan moral, keilmuan, dan pelayanan tulus bagi kemaslahatan masyarakat luas.'],
                    ['title' => 'Silih Asih, Asah, Asuh, Wawangi', 'desc' => 'Saling mengasihi, mendidik, merawat, dan mengharumkan nama baik keluarga besar dan tanah pusaka Sukapura.'],
                ], JSON_UNESCAPED_UNICODE),
            ],
        ];

        foreach ($settings as $s) {
            SiteSetting::updateOrCreate(['key' => $s['key']], $s);
        }

        // ==========================================
        // 2. FAQS (TANYA JAWAB)
        // ==========================================
        $faqs = [
            [
                'category' => 'Tentang Silsilah',
                'question' => 'Apa itu platform Silsilah Keluarga KWS?',
                'answer' => 'Silsilah Keluarga KWS (Kumpulan Wargi Sukapura) adalah platform digital resmi yang mendokumentasikan pohon silsilah, garis keturunan darah, ikatan kekerabatan, dan catatan riwayat leluhur agung wargi Sukapura lintas generasi.',
                'order' => 1,
            ],
            [
                'category' => 'Tentang Silsilah',
                'question' => 'Siapa saja yang tergolong sebagai Wargi Sukapura?',
                'answer' => 'Wargi Sukapura adalah seluruh keturunan garis darah dari para leluhur perintis dan keluarga besar keadipatian Sukapura, baik yang berdomisili di Tasikmalaya, Priangan, maupun yang telah merantau ke berbagai penjuru Nusantara dan mancanegara.',
                'order' => 2,
            ],
            [
                'category' => 'Pendaftaran Anggota',
                'question' => 'Bagaimana cara mendaftarkan diri atau keluarga ke dalam silsilah?',
                'answer' => 'Anda dapat mendaftar melalui formulir Registrasi Kepala Keluarga di portal resmi dengan melampirkan data nama orang tua, kakek/nenek, serta bukti garis keturunan yang akan diverifikasi oleh Tim Tashih Dewan Kasepuhan KWS.',
                'order' => 3,
            ],
            [
                'category' => 'Pendaftaran Anggota',
                'question' => 'Berapa lama proses verifikasi akun wargi baru?',
                'answer' => 'Proses verifikasi dokumen silsilah biasanya memakan waktu 2 hingga 5 hari kerja oleh tim penashih silsilah KWS untuk memastikan keabsahan riwayat garis keturunan.',
                'order' => 4,
            ],
            [
                'category' => 'Privasi & Keamanan',
                'question' => 'Apakah data silsilah dan kontak wargi aman?',
                'answer' => 'Sangat aman. Sistem kami mematuhi standar UU Pelindungan Data Pribadi (UU PDP). Informasi sensitif seperti nomor kontak dan alamat pribadi dilindungi enkripsi dan hanya dapat diakses oleh admin otoritas terverifikasi.',
                'order' => 5,
            ],
            [
                'category' => 'Membaca Diagram',
                'question' => 'Bagaimana cara menavigasi diagram pohon silsilah interaktif?',
                'answer' => 'Gunakan fitur zoom in/out dan geser kanvas untuk menelusuri dari generasi perintis (Dalem Sawidak) hingga generasi ke-14 masa kini. Anda dapat mengklik setiap node untuk melihat ringkasan riwayat.',
                'order' => 6,
            ],
        ];

        foreach ($faqs as $f) {
            Faq::updateOrCreate(
                ['question' => $f['question']],
                [
                    'category' => $f['category'],
                    'answer' => $f['answer'],
                    'order' => $f['order'],
                    'is_published' => true,
                ]
            );
        }

        // ==========================================
        // 3. TESTIMONIALS (ULASAN WARGI)
        // ==========================================
        $testimonials = [
            [
                'author_name' => 'Drs. H. Raden Agus Wirakusuma',
                'author_role' => 'Dzuriah Cabang Manonjaya (Generasi ke-11)',
                'content' => 'Alhamdulillah, hadirnya portal digital KWS membuat anak cucu kami di perantauan Jakarta dapat dengan mudah mengetahui asal-usul keluarga dan makam para leluhur Sukapura.',
                'rating' => 5,
                'status' => 'approved',
                'is_featured' => true,
            ],
            [
                'author_name' => 'R. Siti Nurjanah Sukapura',
                'author_role' => 'Wargi Cabang Sukaraja (Generasi ke-12)',
                'content' => 'Sangat bangga dan bersyukur. Pohon silsilah interaktifnya sangat jelas dan naskah piagam kuno tersimpan rapi dalam resolusi tinggi.',
                'rating' => 5,
                'status' => 'approved',
                'is_featured' => true,
            ],
            [
                'author_name' => 'Ir. Raden Dedi Gandasubrata',
                'author_role' => 'Pemerhati Sejarah Priangan & Dzuriah Sukapura',
                'content' => 'Inisiatif luar biasa dari Dewan Kasepuhan KWS dalam melestarikan muruah Kasukapuraan. Pelita silsilah abadi benar-benar terjaga dengan teknologi masa kini.',
                'rating' => 5,
                'status' => 'approved',
                'is_featured' => true,
            ],
            [
                'author_name' => 'R. Ahmad Fauzi Sukakerta',
                'author_role' => 'Wargi Muda Bandung (Generasi ke-13)',
                'content' => 'Mohon bantuan untuk menghubungkan ranting silsilah keluarga kami dari cabang Singaparna ke bagan utama.',
                'rating' => 5,
                'status' => 'pending',
                'is_featured' => false,
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(
                ['author_name' => $t['author_name']],
                $t
            );
        }

        // ==========================================
        // 4. TRAH BRANCHES (CABANG KETURUNAN)
        // ==========================================
        $branches = [
            [
                'name' => 'Trah Wiradadaha (Pusat Sukapura)',
                'slug' => 'trah-wiradadaha',
                'founder' => 'R.N. Wirawangsa (Tumenggung Wiradadaha I)',
                'generation_era' => 'Generasi 1 (1632 M)',
                'location' => 'Sukaraja & Manonjaya',
                'descendant_count' => 450,
                'description' => 'Garis keturunan utama pendiri Kadipaten Sukapura pembawa pusaka keadipatian.',
                'status' => 'aktif',
            ],
            [
                'name' => 'Trah Sukakerta & Singaparna',
                'slug' => 'trah-sukakerta',
                'founder' => 'Raden Tumenggung Danuningrat',
                'generation_era' => 'Generasi 5 (1790 M)',
                'location' => 'Singaparna & Tasikmalaya Barat',
                'descendant_count' => 310,
                'description' => 'Cabang keturunan yang mengayomi wilayah barat dan sentra keagamaan Sukapura.',
                'status' => 'aktif',
            ],
            [
                'name' => 'Trah Manonjaya Ibukota',
                'slug' => 'trah-manonjaya',
                'founder' => 'Raden Adipati Wiradadaha VIII',
                'generation_era' => 'Generasi 8 (1832 M)',
                'location' => 'Manonjaya & Ciamis',
                'descendant_count' => 280,
                'description' => 'Keturunan era keemasan pusat pemerintahan Manonjaya pembangun Masjid Agung.',
                'status' => 'aktif',
            ],
            [
                'name' => 'Trah Leuwiloa & Garut',
                'slug' => 'trah-leuwiloa',
                'founder' => 'Raden Subamanggala',
                'generation_era' => 'Generasi 4 (1740 M)',
                'location' => 'Leuwiloa, Malangbong & Garut',
                'descendant_count' => 190,
                'description' => 'Cabang keturunan yang bermukim di perbatasan Priangan Barat dan Garut.',
                'status' => 'aktif',
            ],
        ];

        foreach ($branches as $b) {
            TrahBranch::updateOrCreate(
                ['slug' => $b['slug']],
                $b
            );
        }

        // ==========================================
        // 5. SILSILAH NODES (POHON KELUARGA)
        // ==========================================
        $nodes = [
            [
                'name' => 'R.N. Wirawangsa',
                'title_honorific' => 'Raden Ngabehi / Tumenggung Wiradadaha I (Dalem Sawidak)',
                'generation' => 1,
                'era_period' => '1632 - 1674 M',
                'parent_name' => 'Prabu Dimuntur (Kanduruan)',
                'trah_name' => 'Trah Wiradadaha',
                'birth_death_years' => 'wafat 1674 M',
                'brief_history' => 'Bupati pertama Sukapura penerima piagam pengukuhan Mataram 1632.',
                'photo_url' => '/images/hero-poster.jpg',
                'order' => 1,
            ],
            [
                'name' => 'R.T. Wiradadaha II',
                'title_honorific' => 'Raden Tumenggung Wiradadaha II (Dalem Tambela)',
                'generation' => 2,
                'era_period' => '1674 - 1715 M',
                'parent_name' => 'R.N. Wirawangsa (Dalem Sawidak)',
                'trah_name' => 'Trah Wiradadaha',
                'birth_death_years' => '1650 - 1715 M',
                'brief_history' => 'Memimpin pada masa transisi Sukapura dan menjaga stabilitas wilayah Priangan.',
                'photo_url' => '/images/logo-kws.png',
                'order' => 2,
            ],
            [
                'name' => 'R.T. Wiradadaha III',
                'title_honorific' => 'Raden Tumenggung Wiradadaha III (Dalem Bojong)',
                'generation' => 3,
                'era_period' => '1715 - 1765 M',
                'parent_name' => 'R.T. Wiradadaha II',
                'trah_name' => 'Trah Wiradadaha',
                'birth_death_years' => '1690 - 1765 M',
                'brief_history' => 'Dikenal bijaksana dalam pengembangan pertanian rakyat dan hukum adat Sukapura.',
                'photo_url' => '/images/logo.png',
                'order' => 3,
            ],
            [
                'name' => 'R.T. Danuningrat',
                'title_honorific' => 'Raden Tumenggung Danuningrat (Bupati Manonjaya)',
                'generation' => 8,
                'era_period' => '1832 - 1870 M',
                'parent_name' => 'R.T. Wiradadaha VII',
                'trah_name' => 'Trah Manonjaya',
                'birth_death_years' => '1805 - 1870 M',
                'brief_history' => 'Pemrakarsa pemindahan ibukota ke Manonjaya dan pendiri Masjid Agung Manonjaya 1832.',
                'photo_url' => '/images/hero-poster.jpg',
                'order' => 4,
            ],
        ];

        foreach ($nodes as $n) {
            SilsilahNode::updateOrCreate(
                ['name' => $n['name']],
                $n
            );
        }

        // ==========================================
        // 6. ISSUE REPORTS (LOG MASALAH)
        // ==========================================
        $issues = [
            [
                'reporter_name' => 'R. Kurnia Wiradadaha',
                'reporter_email' => 'kurnia@gmail.com',
                'page_url' => '/#silsilah',
                'issue_type' => 'akurasi_silsilah',
                'severity' => 'normal',
                'description' => 'Ada pembaharuan gelar keturunan generasi ke-11 cabang Manonjaya yang perlu disesuaikan.',
                'status' => 'proses',
                'admin_notes' => 'Sedang diverifikasi dengan naskah babad cabang Manonjaya.',
            ],
            [
                'reporter_name' => 'Siti Rohayati',
                'reporter_email' => 'siti.r@yahoo.com',
                'page_url' => '/galeri',
                'issue_type' => 'foto_arsip',
                'severity' => 'rendah',
                'description' => 'Resolusi foto naskah kuno piagam 1920 mohon diperjelas bagian stempel segelnya.',
                'status' => 'baru',
                'admin_notes' => null,
            ],
        ];

        foreach ($issues as $i) {
            IssueReport::updateOrCreate(
                ['reporter_name' => $i['reporter_name'], 'description' => $i['description']],
                $i
            );
        }
    }
}
