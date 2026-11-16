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
            ['key' => 'hero_badge', 'group' => 'hero', 'value' => '', 'type' => 'text', 'label' => 'Teks Badge Atas Hero'],
            ['key' => 'hero_title', 'group' => 'hero', 'value' => 'Jelajahi Sejarah dan Silsilah Sukapura', 'type' => 'text', 'label' => 'Judul Utama Hero'],
            ['key' => 'hero_title_accent', 'group' => 'hero', 'value' => '', 'type' => 'text', 'label' => 'Aksen Judul Hero'],
            ['key' => 'hero_description', 'group' => 'hero', 'value' => 'Dokumentasi Digital Sejarah Sukapura dan Silsilah Keturunan Bupati Sukapura. Mempersatukan garis keturunan Sukapura yang dihimpun oleh Kumpulan Wargi Sukapura.', 'type' => 'textarea', 'label' => 'Deskripsi Penjelas Hero'],
            ['key' => 'hero_cta_primary_text', 'group' => 'hero', 'value' => 'Jelajahi Pohon Silsilah', 'type' => 'text', 'label' => 'Teks Tombol Aksi Utama'],
            ['key' => 'hero_cta_primary_url', 'group' => 'hero', 'value' => '/#silsilah', 'type' => 'text', 'label' => 'URL Tombol Aksi Utama'],
            ['key' => 'hero_cta_secondary_text', 'group' => 'hero', 'value' => 'Buka Galeri Kenangan', 'type' => 'text', 'label' => 'Teks Tombol Aksi Kedua'],
            ['key' => 'hero_cta_secondary_url', 'group' => 'hero', 'value' => '/galeri', 'type' => 'text', 'label' => 'URL Tombol Aksi Kedua'],
            ['key' => 'hero_card_title', 'group' => 'hero', 'value' => 'Kumpulan Wargi Sukapura', 'type' => 'text', 'label' => 'Judul Kartu Kanan Hero'],
            ['key' => 'hero_card_subtitle', 'group' => 'hero', 'value' => 'Terdata & Terverifikasi', 'type' => 'text', 'label' => 'Subjudul Kartu Kanan Hero'],
            ['key' => 'hero_card_desc', 'group' => 'hero', 'value' => 'Melestarikan kisah leluhur serta menghubungkan dan mempererat tali silaturahmi antar generasi dalam arsip silsilah terdigitalisasi.', 'type' => 'textarea', 'label' => 'Deskripsi Kartu Kanan Hero'],

            // Pohon Silsilah & Diagram
            ['key' => 'tree_badge', 'group' => 'tree', 'value' => 'DIAGRAM SILSILAH', 'type' => 'text', 'label' => 'Badge Pohon Silsilah'],
            ['key' => 'tree_title', 'group' => 'tree', 'value' => 'POHON SILSILAH KELUARGA', 'type' => 'text', 'label' => 'Judul Pohon Silsilah'],
            ['key' => 'tree_subtitle', 'group' => 'tree', 'value' => 'Klik pada salah satu kotak anggota keluarga untuk melihat garis keturunan rinci serta biodata lengkap (Fitur ini tidak tersedia publik namun dapat diakses oleh keluarga yang terdaftar)', 'type' => 'textarea', 'label' => 'Subjudul Pohon Silsilah'],
            ['key' => 'tree_tab_interactive', 'group' => 'tree', 'value' => 'Diagram Interaktif', 'type' => 'text', 'label' => 'Label Tab Interaktif'],
            ['key' => 'tree_tab_empty', 'group' => 'tree', 'value' => 'Status Kosong', 'type' => 'text', 'label' => 'Label Tab Kosong'],
            ['key' => 'tree_empty_title', 'group' => 'tree', 'value' => 'Belum ada data anggota keluarga yang aktif.', 'type' => 'text', 'label' => 'Judul Status Kosong'],
            ['key' => 'tree_empty_subtitle', 'group' => 'tree', 'value' => 'Silakan beralih ke tab "Diagram Interaktif" untuk melihat contoh silsilah.', 'type' => 'textarea', 'label' => 'Subjudul Status Kosong'],
            ['key' => 'tree_guide_title', 'group' => 'tree', 'value' => 'Panduan Membaca Pohon Silsilah', 'type' => 'text', 'label' => 'Judul Kotak Panduan'],
            ['key' => 'tree_step1_label', 'group' => 'tree', 'value' => 'Arah Vertikal :', 'type' => 'text', 'label' => 'Panduan 1 Label'],
            ['key' => 'tree_step1_desc', 'group' => 'tree', 'value' => 'Generasi awal ditempatkan paling atas, garis anak atau keturunan digambarkan dengan panah dibawahnya.', 'type' => 'textarea', 'label' => 'Panduan 1 Deskripsi'],
            ['key' => 'tree_step2_label', 'group' => 'tree', 'value' => 'Kotak Simbol :', 'type' => 'text', 'label' => 'Panduan 2 Label'],
            ['key' => 'tree_step2_desc', 'group' => 'tree', 'value' => 'Simbol Orang tua digambarkan dengan Kotak Biru simbol ayah kandung dan Kotak Merah Simbol Ibu kandung.', 'type' => 'textarea', 'label' => 'Panduan 2 Deskripsi'],
            ['key' => 'tree_step3_label', 'group' => 'tree', 'value' => 'Garis Keturunan :', 'type' => 'text', 'label' => 'Panduan 3 Label'],
            ['key' => 'tree_step3_desc', 'group' => 'tree', 'value' => 'Garis Keturunan langsung dari orang tua kandung digambarkan dengan garis tebal berwarna biru gelap.', 'type' => 'textarea', 'label' => 'Panduan 3 Deskripsi'],
            ['key' => 'tree_step4_label', 'group' => 'tree', 'value' => 'Klik Kartu :', 'type' => 'text', 'label' => 'Panduan 4 Label'],
            ['key' => 'tree_step4_desc', 'group' => 'tree', 'value' => 'Klik Kotak pada nama keturunan Inti, kemudian masukan id keanggotaan KWS untuk memperoleh riwayat silsilah.', 'type' => 'textarea', 'label' => 'Panduan 4 Deskripsi'],
            ['key' => 'tree_root_badge', 'group' => 'tree', 'value' => 'Generasi 1 • Akar', 'type' => 'text', 'label' => 'Badge Generasi 1'],
            ['key' => 'tree_root_name', 'group' => 'tree', 'value' => 'Mbah Sukapura', 'type' => 'text', 'label' => 'Nama Generasi 1 (Akar)'],
            ['key' => 'tree_root_alias', 'group' => 'tree', 'value' => 'Generasi Pertama (Pendiri)', 'type' => 'text', 'label' => 'Gelar Generasi 1'],
            ['key' => 'tree_root_spouse', 'group' => 'tree', 'value' => 'Ny. Sukapura', 'type' => 'text', 'label' => 'Pasangan Generasi 1'],
            ['key' => 'tree_gen2_c1_name', 'group' => 'tree', 'value' => 'H. Ahmad Sukapura', 'type' => 'text', 'label' => 'Nama Anak 1 (Gen 2)'],
            ['key' => 'tree_gen2_c1_alias', 'group' => 'tree', 'value' => 'Putra Sulung', 'type' => 'text', 'label' => 'Alias Anak 1 (Gen 2)'],
            ['key' => 'tree_gen2_c2_name', 'group' => 'tree', 'value' => 'Hj. Fatimah', 'type' => 'text', 'label' => 'Nama Anak 2 (Gen 2)'],
            ['key' => 'tree_gen2_c2_alias', 'group' => 'tree', 'value' => 'Putri Kedua', 'type' => 'text', 'label' => 'Alias Anak 2 (Gen 2)'],
            ['key' => 'tree_gen2_c3_name', 'group' => 'tree', 'value' => 'Drs. Bambang', 'type' => 'text', 'label' => 'Nama Anak 3 (Gen 2)'],
            ['key' => 'tree_gen2_c3_alias', 'group' => 'tree', 'value' => 'Putra Bungsu', 'type' => 'text', 'label' => 'Alias Anak 3 (Gen 2)'],
            ['key' => 'tree_gen3_c1_name', 'group' => 'tree', 'value' => 'Fikri Haikal', 'type' => 'text', 'label' => 'Nama Cucu 1 (Gen 3)'],
            ['key' => 'tree_gen3_c1_alias', 'group' => 'tree', 'value' => 'Cucu Pertama', 'type' => 'text', 'label' => 'Alias Cucu 1 (Gen 3)'],
            ['key' => 'tree_gen3_c2_name', 'group' => 'tree', 'value' => 'Aisyah Putri', 'type' => 'text', 'label' => 'Nama Cucu 2 (Gen 3)'],
            ['key' => 'tree_gen3_c2_alias', 'group' => 'tree', 'value' => 'Cucu Kedua', 'type' => 'text', 'label' => 'Alias Cucu 2 (Gen 3)'],
            ['key' => 'tree_gen3_c3_name', 'group' => 'tree', 'value' => 'Rizky Ramadhan', 'type' => 'text', 'label' => 'Nama Cucu 3 (Gen 3)'],
            ['key' => 'tree_gen3_c3_alias', 'group' => 'tree', 'value' => 'Cucu Ketiga', 'type' => 'text', 'label' => 'Alias Cucu 3 (Gen 3)'],
            ['key' => 'tree_gen3_c4_name', 'group' => 'tree', 'value' => 'Dimas Kurnia', 'type' => 'text', 'label' => 'Nama Cucu 4 (Gen 3)'],
            ['key' => 'tree_gen3_c4_alias', 'group' => 'tree', 'value' => 'Cucu Keempat', 'type' => 'text', 'label' => 'Alias Cucu 4 (Gen 3)'],

            // FAQ & Layanan Anggota (Tanya Jawab)
            ['key' => 'faq_badge', 'group' => 'faq', 'value' => 'TANYA JAWAB', 'type' => 'text', 'label' => 'Badge Tanya Jawab'],
            ['key' => 'faq_title', 'group' => 'faq', 'value' => 'Pertanyaan yang Sering Diajukan', 'type' => 'text', 'label' => 'Judul Seksi Tanya Jawab'],
            ['key' => 'faq_description', 'group' => 'faq', 'value' => 'Temukan jawaban seputar pendaftaran keanggotaan keluarga, penelusuran garis keturunan dan silsilah keluarga besar sukapura.', 'type' => 'textarea', 'label' => 'Deskripsi Tanya Jawab'],
            ['key' => 'faq_btn_text', 'group' => 'faq', 'value' => 'Lihat Semua Tanya Jawab (FAQ) Lengkap', 'type' => 'text', 'label' => 'Teks Tombol Lihat Semua FAQ'],
            ['key' => 'faq_btn_url', 'group' => 'faq', 'value' => '/faq', 'type' => 'text', 'label' => 'Tautan Tombol FAQ'],
            ['key' => 'faq_item_1_q', 'group' => 'faq', 'value' => 'Apa Itu Silsilah Keluarga Besar Sukapura?', 'type' => 'text', 'label' => 'Butir FAQ 1 Pertanyaan'],
            ['key' => 'faq_item_1_a', 'group' => 'faq', 'value' => 'Silsilah keluarga besar sukapura yang dimaksud adalah keturunan Bupati Sukapura I sampai dengan Bupati Sukapura XVI, yang memiliki silsilah keluarga yang telah diverifikasi oleh Tim yang ditunjuk oleh pengurus Kumpulan Wargi Sukapura atau yang disingkat dengan K.W.S, Tim tersebut bertugas untuk melakukan verifikasi garis silsilah yang dimiliki oleh keluarga sukapura yang belum didaftarkan untuk selanjutnya didata, diverifikasi, dan diarsipkan.', 'type' => 'textarea', 'label' => 'Butir FAQ 1 Jawaban'],
            ['key' => 'faq_item_2_q', 'group' => 'faq', 'value' => 'Bagaimana Organisasi Kumpulan Wargi Sukapura dibentuk?', 'type' => 'text', 'label' => 'Butir FAQ 2 Pertanyaan'],
            ['key' => 'faq_item_2_a', 'group' => 'faq', 'value' => 'Kumpulan organisasi kawargian ini didirikan pada tanggal 1 Juli 1920 di Tasikmalaya atas jasa almarhum Raden Arya Adipati Wiratanuningrat yaitu Bupati Sukupura XIV. Kumpulan Wargi Sukapura yang disingkat K.W.S yang merupakan suatu ikatan kekeluargaan bagi seluruh wargi rundayan Dalem Wirawangsa atau Bupati Sukapura Pertama atau Wiradadaha Pertama dengan tujuan membina, memelihara, dan memupuk kerukunan hidup wargi (keluarga) Sukapura dimanapun berada.', 'type' => 'textarea', 'label' => 'Butir FAQ 2 Jawaban'],
            ['key' => 'faq_item_3_q', 'group' => 'faq', 'value' => 'Siapa Saja Anggota Organisasi Kumpulan Wargi Sukapura?', 'type' => 'text', 'label' => 'Butir FAQ 3 Pertanyaan'],
            ['key' => 'faq_item_3_a', 'group' => 'faq', 'value' => 'Keanggotaan bersifat perorangan yang terdiri dari (1). Keturunan Bupati Sukapura I sampai dengan Bupati Sukapura XVI (Keanggotaan berdasarkan Nasab) (2). Hasil perkawinan dari keturunan Bupati Sukapura (Keangotaan keluarga berdasarkan pernikahan) (3). Perorangan yang memiliki hubungan kekeluargaan dengan keturunan bupati sukapura (4). Warga Negara Indonesia lainnya yang bersimpati dan berjasa pada Organisasi.', 'type' => 'textarea', 'label' => 'Butir FAQ 3 Jawaban'],
            ['key' => 'faq_item_4_q', 'group' => 'faq', 'value' => 'Mengapa Website Resmi sukapura.id ini dibuat?', 'type' => 'text', 'label' => 'Butir FAQ 4 Pertanyaan'],
            ['key' => 'faq_item_4_a', 'group' => 'faq', 'value' => 'Website ini dibuat sebagai sistem informasi dan digitalisasi kawargian sukapura, website ini merupakan satu-satunya website resmi kumpulan wargi sukapura dengan nama domain sukapura.id, sebagai wadah bagi K.W.S yang merupakan satu satunya Organisasi Kawargian keturunan bupati sukapura I sampai dengan bupati Sukapura XVI.', 'type' => 'textarea', 'label' => 'Butir FAQ 4 Jawaban'],
            ['key' => 'faq_item_5_q', 'group' => 'faq', 'value' => 'Bagaimana mencari anggota keluarga?', 'type' => 'text', 'label' => 'Butir FAQ 5 Pertanyaan'],
            ['key' => 'faq_item_5_a', 'group' => 'faq', 'value' => 'Saat ini pencarian anggota keluarga dapat dilihat pada saat sudah terdaftar sebagai anggota keluarga sukapura, dengan menu yang disediakan setelah login maka terdapat fitur yang memungkinkan anda mencari anggota keluarga yang dicari dengan mengetikan nama pada bagian pencarian.', 'type' => 'textarea', 'label' => 'Butir FAQ 5 Jawaban'],
            ['key' => 'faq_item_6_q', 'group' => 'faq', 'value' => 'Bagaimana Cara agar saya bisa terdaftar dalam pohon keluarga?', 'type' => 'text', 'label' => 'Butir FAQ 6 Pertanyaan'],
            ['key' => 'faq_item_6_a', 'group' => 'faq', 'value' => 'Saat ini anda dapat mendaftar pada website ini untuk selanjutnya dilakukan verifikasi data terlebih dahulu, pihak pengelola website akan segera menghubungi anda untuk memberikan beberapa pertanyaan konfirmasi untuk selanjutnya data akan dikirimkan kepada bagian tim verifikator yang ditunjuk oleh pengurus kumpulan wargi Sukapura.', 'type' => 'textarea', 'label' => 'Butir FAQ 6 Jawaban'],
            ['key' => 'faq_cta_badge', 'group' => 'faq', 'value' => 'Layanan Anggota', 'type' => 'text', 'label' => 'Badge Kartu Layanan Anggota'],
            ['key' => 'faq_cta_title', 'group' => 'faq', 'value' => 'Tambahkan Anggota Keluarga Anda!', 'type' => 'text', 'label' => 'Judul Kartu Layanan Anggota'],
            ['key' => 'faq_cta_desc', 'group' => 'faq', 'value' => 'Nama Anda atau keluarga belum tercatat dalam diagram pohon silsilah? Hubungi admin utama kami untuk proses verifikasi dan penambahan nama secara resmi.', 'type' => 'textarea', 'label' => 'Deskripsi Kartu Layanan Anggota'],
            ['key' => 'faq_cta_btn1_text', 'group' => 'faq', 'value' => 'Chat WhatsApp Admin', 'type' => 'text', 'label' => 'Teks Tombol WhatsApp'],
            ['key' => 'faq_cta_btn1_url', 'group' => 'faq', 'value' => '', 'type' => 'text', 'label' => 'URL/Nomor Khusus WhatsApp'],
            ['key' => 'faq_cta_btn2_text', 'group' => 'faq', 'value' => 'Kirim Arsip via Email', 'type' => 'text', 'label' => 'Teks Tombol Email'],
            ['key' => 'faq_cta_btn2_url', 'group' => 'faq', 'value' => '', 'type' => 'text', 'label' => 'Surel Khusus Layanan'],
            ['key' => 'faq_cta_note', 'group' => 'faq', 'value' => 'Verifikasi dilakukan bersama pengurus paguyuban KWS.', 'type' => 'text', 'label' => 'Catatan Verifikasi'],

            // Dalem Sawidak Historical Banner
            ['key' => 'dalem_quote_sunda', 'group' => 'dalem', 'value' => 'Miara obor silsilah karuhun, raketkeun tali silaturahmi sakumna wargi dzuriah Sukapura sangkan teu pareumeun obor.', 'type' => 'textarea', 'label' => 'Kutipan Karuhun (Basa Sunda)'],
            ['key' => 'dalem_quote_indo', 'group' => 'dalem', 'value' => 'Merawat pelita silsilah leluhur, mempererat tali silaturahmi seluruh keluarga keturunan Sukapura agar tidak pernah padam obor silsilahnya.', 'type' => 'textarea', 'label' => 'Kutipan Karuhun (Bahasa Indonesia)'],
            ['key' => 'dalem_figure_name', 'group' => 'dalem', 'value' => 'R.N. Wirawangsa (Dalem Sawidak)', 'type' => 'text', 'label' => 'Nama Tokoh Leluhur'],
            ['key' => 'dalem_figure_title', 'group' => 'dalem', 'value' => 'Bupati Sukapura I (Muharram 1042 H / 1632 M)', 'type' => 'text', 'label' => 'Gelar & Jabatan Sejarah'],

            // Stat Counters
            ['key' => 'stat_branches_count', 'group' => 'stats', 'value' => '1920', 'type' => 'text', 'label' => 'Jumlah Cabang / Tahun Pendirian'],
            ['key' => 'stat_branches_label', 'group' => 'stats', 'value' => 'Tahun Pendirian Bersejarah', 'type' => 'text', 'label' => 'Label Tahun Pendirian'],
            ['key' => 'stat_generations_count', 'group' => 'stats', 'value' => '14', 'type' => 'number', 'label' => 'Jumlah Generasi Tercatat'],
            ['key' => 'stat_generations_label', 'group' => 'stats', 'value' => 'Tingkatan Generasi', 'type' => 'text', 'label' => 'Label Tingkatan Generasi'],
            ['key' => 'stat_records_percent', 'group' => 'stats', 'value' => '100%', 'type' => 'text', 'label' => 'Persentase Verifikasi'],
            ['key' => 'stat_records_label', 'group' => 'stats', 'value' => 'Data Terverifikasi', 'type' => 'text', 'label' => 'Label Data Terverifikasi'],
            ['key' => 'stat_manuscripts_count', 'group' => 'stats', 'value' => '8', 'type' => 'number', 'label' => 'Arsip Manuskrip Kuno'],
            ['key' => 'stat_verified_wargi', 'group' => 'stats', 'value' => '1.240+', 'type' => 'text', 'label' => 'Total Wargi Terdata'],
            ['key' => 'stat_members_label', 'group' => 'stats', 'value' => 'Anggota Keluarga', 'type' => 'text', 'label' => 'Label Anggota Keluarga'],

            // Editorial Intro (Section Merawat Ikatan)
            ['key' => 'intro_title', 'group' => 'general', 'value' => 'Menjaga dan Menguatkan Silaturahmi', 'type' => 'text', 'label' => 'Judul Bagian Pengantar'],
            ['key' => 'intro_title_sub', 'group' => 'general', 'value' => 'melalui Ikatan', 'type' => 'text', 'label' => 'Subjudul Bagian Pengantar'],
            ['key' => 'intro_title_accent', 'group' => 'general', 'value' => 'Silsilah Keluarga', 'type' => 'text', 'label' => 'Aksen Judul Bagian Pengantar'],
            ['key' => 'intro_description', 'group' => 'general', 'value' => 'Kumpulan Wargi Sukapura (K.W.S) adalah satu-satunya organisasi ikatan kekeluargaan bagi seluruh wargi rundayan (keluarga keturunan) Dalem Wirawangsa atau Bupati Sukapura Pertama atau Wiradadaha pertama. Kami tidak hanya mencatat nama tetapi merangkum dan menyatukan sejarah setiap garis keturunan dalam pohon silsilah keluarga besar sukapura.', 'type' => 'textarea', 'label' => 'Deskripsi Bagian Pengantar'],
            ['key' => 'intro_card1_title', 'group' => 'general', 'value' => 'Struktur Silsilah Terorganisir', 'type' => 'text', 'label' => 'Judul Kartu 1 Pengantar'],
            ['key' => 'intro_card1_desc', 'group' => 'general', 'value' => 'Navigasi vertikal mempermudah melihat jalur keturunan setiap anggota keluarga, fitur rinci ini tidak terbuka untuk umum namun hanya bisa dilihat oleh perwakilan keluarga yang terdaftar.', 'type' => 'textarea', 'label' => 'Deskripsi Kartu 1 Pengantar'],
            ['key' => 'intro_card2_title', 'group' => 'general', 'value' => 'Arsip Kisah dan Cerita', 'type' => 'text', 'label' => 'Judul Kartu 2 Pengantar'],
            ['key' => 'intro_card2_desc', 'group' => 'general', 'value' => 'Simpan memori dan kenangan yang indah dari setiap keluarga melalui catatan kisah dan cerita perjuangan keluarga besar sukapura', 'type' => 'textarea', 'label' => 'Deskripsi Kartu 2 Pengantar'],
            ['key' => 'intro_card3_title', 'group' => 'general', 'value' => 'Ruang Silaturahmi Digital', 'type' => 'text', 'label' => 'Judul Kartu 3 Pengantar'],
            ['key' => 'intro_card3_desc', 'group' => 'general', 'value' => 'Memudahkan anggota keluarga terhubung dan saling mengenal antar keluarga dalam satu garis keturunan', 'type' => 'textarea', 'label' => 'Deskripsi Kartu 3 Pengantar'],

            // Contact & Secretariat
            ['key' => 'contact_address', 'group' => 'contact', 'value' => 'Pendopo Kabupaten Tasikmalaya, Jalan RAA Wiratanuningrat No. 1, Kelurahan Empangsari, Kecamatan Tawang, Kota Tasikmalaya, Jawa Barat 46113', 'type' => 'textarea', 'label' => 'Alamat Sekretariat Bale Kasepuhan'],
            ['key' => 'contact_phone', 'group' => 'contact', 'value' => '08xx-xxx-xxx', 'type' => 'text', 'label' => 'Nomor Telepon Kantor'],
            ['key' => 'contact_whatsapp', 'group' => 'contact', 'value' => '08xx-xxx-xxx', 'type' => 'text', 'label' => 'WhatsApp Layanan Wargi'],
            ['key' => 'contact_email', 'group' => 'contact', 'value' => 'sekretariat@sukapura.id', 'type' => 'text', 'label' => 'Surel Resmi Lembaga'],
            ['key' => 'contact_working_hours', 'group' => 'contact', 'value' => 'Senin - Sabtu: 08.00 - 16.00 WIB', 'type' => 'text', 'label' => 'Jam Operasional'],

            // Social Media
            ['key' => 'social_instagram', 'group' => 'social', 'value' => 'https://instagram.com/wargisukapura', 'type' => 'text', 'label' => 'Tautan Instagram'],
            ['key' => 'social_youtube', 'group' => 'social', 'value' => 'https://youtube.com/@KumpulanWargiSukapura', 'type' => 'text', 'label' => 'Tautan Kanal YouTube'],
            ['key' => 'social_facebook', 'group' => 'social', 'value' => 'https://facebook.com/paguyubansukapura', 'type' => 'text', 'label' => 'Tautan Facebook Group'],

            // Footer & Legal
            ['key' => 'footer_brand_title', 'group' => 'footer', 'value' => 'KWS', 'type' => 'text', 'label' => 'Judul Brand Footer'],
            ['key' => 'footer_description', 'group' => 'footer', 'value' => 'Dokumentasi resmi garis keturunan Kumpulan Wargi Sukapura. Merawat ikatan leluhur, mempererat silaturahmi antar generasi melalui arsip silsilah digital.', 'type' => 'textarea', 'label' => 'Deskripsi Footer'],
            ['key' => 'footer_nav_title', 'group' => 'footer', 'value' => 'Navigasi Cepat', 'type' => 'text', 'label' => 'Judul Kolom Navigasi'],
            ['key' => 'footer_nav_home_label', 'group' => 'footer', 'value' => 'Beranda', 'type' => 'text', 'label' => 'Label Link Beranda'],
            ['key' => 'footer_nav_about_label', 'group' => 'footer', 'value' => 'Tentang Kami', 'type' => 'text', 'label' => 'Label Link Tentang Kami'],
            ['key' => 'footer_nav_gallery_label', 'group' => 'footer', 'value' => 'Galeri', 'type' => 'text', 'label' => 'Label Link Galeri'],
            ['key' => 'footer_nav_faq_label', 'group' => 'footer', 'value' => 'FAQ', 'type' => 'text', 'label' => 'Label Link FAQ'],
            ['key' => 'footer_contact_title', 'group' => 'footer', 'value' => 'Hubungi Kami', 'type' => 'text', 'label' => 'Judul Kolom Kontak'],
            ['key' => 'footer_phone', 'group' => 'footer', 'value' => '08xx-xxx-xxx', 'type' => 'text', 'label' => 'Nomor Telepon Footer'],
            ['key' => 'footer_email', 'group' => 'footer', 'value' => 'sekretariat@sukapura.id', 'type' => 'text', 'label' => 'Surel Resmi Footer'],
            ['key' => 'footer_address', 'group' => 'footer', 'value' => 'Pendopo Kabupaten Tasikmalaya, Jalan RAA Wiratanuningrat No. 1, Kelurahan Empangsari, Kecamatan Tawang, Kota Tasikmalaya, Jawa Barat 46113', 'type' => 'textarea', 'label' => 'Alamat Sekretariat Footer'],
            ['key' => 'footer_copyright', 'group' => 'footer', 'value' => '© 2026 Kumpulan Wargi Sukapura. Seluruh hak cipta dilindungi undang-undang.', 'type' => 'text', 'label' => 'Teks Hak Cipta'],
            ['key' => 'footer_privacy_label', 'group' => 'footer', 'value' => 'Kebijakan Privasi', 'type' => 'text', 'label' => 'Teks Kebijakan Privasi'],
            ['key' => 'footer_terms_label', 'group' => 'footer', 'value' => 'Ketentuan Layanan', 'type' => 'text', 'label' => 'Teks Ketentuan Layanan'],

            // Halaman Galeri Kenangan
            ['key' => 'gallery_title', 'group' => 'gallery', 'value' => 'Galeri Kenangan Sukapura', 'type' => 'text', 'label' => 'Judul Halaman Galeri'],
            ['key' => 'gallery_subtitle', 'group' => 'gallery', 'value' => 'Khazanah Leluhur & Memori Paguyuban — Cikal Bakal Sejarah Sukapura & Tasikmalaya Sejak 1632', 'type' => 'text', 'label' => 'Subjudul Halaman Galeri'],
            ['key' => 'gallery_description', 'group' => 'gallery', 'value' => 'Ruang arsip digital untuk merawat dan melestarikan setiap memori, potret makam leluhur, naskah piagam bupati, artefak pusaka Wiradadaha, serta momen silaturahmi akbar dzuriah KWS lintas generasi.', 'type' => 'textarea', 'label' => 'Deskripsi Halaman Galeri'],
            ['key' => 'gallery_btn1_text', 'group' => 'gallery', 'value' => '+ Titipkan Kenangan', 'type' => 'text', 'label' => 'Teks Tombol Aksi 1'],
            ['key' => 'gallery_btn2_text', 'group' => 'gallery', 'value' => 'Konsultasi WA', 'type' => 'text', 'label' => 'Teks Tombol Aksi 2'],
            ['key' => 'gallery_wa_url', 'group' => 'gallery', 'value' => 'https://wa.me/6281234567890?text=Halo%20Pengurus%20KWS,%20saya%20ingin%20mengirimkan%20arsip%20foto%20leluhur%20Sukapura.', 'type' => 'text', 'label' => 'Link WhatsApp Konsultasi'],

            // 4 Sorotan Statistik Galeri
            ['key' => 'gallery_meta1_val', 'group' => 'gallery', 'value' => '4 Abad', 'type' => 'text', 'label' => 'Statistik 1 Angka'],
            ['key' => 'gallery_meta1_label', 'group' => 'gallery', 'value' => 'Warisan Silsilah', 'type' => 'text', 'label' => 'Statistik 1 Keterangan'],
            ['key' => 'gallery_meta1_icon', 'group' => 'gallery', 'value' => 'Clock', 'type' => 'text', 'label' => 'Statistik 1 Ikon'],

            ['key' => 'gallery_meta2_val', 'group' => 'gallery', 'value' => 'Tahun 1920', 'type' => 'text', 'label' => 'Statistik 2 Angka'],
            ['key' => 'gallery_meta2_label', 'group' => 'gallery', 'value' => 'Paguyuban Didirikan', 'type' => 'text', 'label' => 'Statistik 2 Keterangan'],
            ['key' => 'gallery_meta2_icon', 'group' => 'gallery', 'value' => 'Calendar', 'type' => 'text', 'label' => 'Statistik 2 Ikon'],

            ['key' => 'gallery_meta3_val', 'group' => 'gallery', 'value' => 'Sukapura, Tasik', 'type' => 'text', 'label' => 'Statistik 3 Angka'],
            ['key' => 'gallery_meta3_label', 'group' => 'gallery', 'value' => 'Pusat Arsip Sejarah', 'type' => 'text', 'label' => 'Statistik 3 Keterangan'],
            ['key' => 'gallery_meta3_icon', 'group' => 'gallery', 'value' => 'Landmark', 'type' => 'text', 'label' => 'Statistik 3 Ikon'],

            ['key' => 'gallery_meta4_val', 'group' => 'gallery', 'value' => 'Lintas Generasi', 'type' => 'text', 'label' => 'Statistik 4 Angka'],
            ['key' => 'gallery_meta4_label', 'group' => 'gallery', 'value' => 'Ribuan Dzuriah Wargi', 'type' => 'text', 'label' => 'Statistik 4 Keterangan'],
            ['key' => 'gallery_meta4_icon', 'group' => 'gallery', 'value' => 'TreeDeciduous', 'type' => 'text', 'label' => 'Statistik 4 Ikon'],

            // Banner Ajakan Titip Kenangan Galeri (CTA)
            ['key' => 'gallery_cta_title', 'group' => 'gallery', 'value' => 'Apakah Anda Memiliki Foto Leluhur atau Dokumen Silsilah?', 'type' => 'text', 'label' => 'Judul Banner Ajakan Titip Kenangan'],
            ['key' => 'gallery_cta_description', 'group' => 'gallery', 'value' => 'Jangan biarkan kisah dan potret leluhur kita hilang ditelan zaman (ulah pareumeun obor). Wargi keluarga besar Sukapura dapat menitipkan foto makam leluhur, naskah piagam kuno, pohon silsilah keluarga, maupun foto pertemuan wargi agar tersimpan aman dalam khazanah arsip digital KWS.', 'type' => 'textarea', 'label' => 'Deskripsi Banner Ajakan Titip Kenangan'],
            ['key' => 'gallery_cta_badge1', 'group' => 'gallery', 'value' => 'Kurasi resmi oleh Dewan Arsiparis KWS', 'type' => 'text', 'label' => 'Keunggulan 1 Banner Titip Kenangan'],
            ['key' => 'gallery_cta_badge2', 'group' => 'gallery', 'value' => 'Aman & terlindungi hak cipta keluarga', 'type' => 'text', 'label' => 'Keunggulan 2 Banner Titip Kenangan'],
            ['key' => 'gallery_cta_btn1_text', 'group' => 'gallery', 'value' => 'Titipkan Kenangan Sekarang', 'type' => 'text', 'label' => 'Teks Tombol 1 Titip Kenangan'],
            ['key' => 'gallery_cta_btn2_text', 'group' => 'gallery', 'value' => 'Kirim Melalui WhatsApp Sekretariat', 'type' => 'text', 'label' => 'Teks Tombol 2 WhatsApp Sekretariat'],
            ['key' => 'gallery_cta_wa_url', 'group' => 'gallery', 'value' => 'https://wa.me/6281234567890?text=Halo%20Pengurus%20KWS,%20saya%20ingin%20mengirimkan%20arsip%20foto%20leluhur%20Sukapura.', 'type' => 'text', 'label' => 'Link WhatsApp Titip Kenangan'],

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
                    [
                        'name' => 'Makam Dalem Sawidak (Wiradadaha I)',
                        'title' => 'Makam Dalem Sawidak (Wiradadaha I)',
                        'subtitle' => 'Peristirahatan Dalem Sukapura Periode Perintis',
                        'location' => 'Situs Sukaraja, Tasikmalaya',
                        'desc' => 'Peristirahatan bupati pertama pendiri Sukapura yang terkenal dengan julukan Dalem Sawidak.',
                    ],
                    [
                        'name' => 'Makam Para Dalem Manonjaya',
                        'title' => 'Makam Para Dalem Manonjaya',
                        'subtitle' => 'Kompleks Pemakaman Dalem Pasirhuni',
                        'location' => 'Kompleks Pemakaman Dalem Pasirhuni, Manonjaya',
                        'desc' => 'Kompleks makam bupati-bupati Sukapura era keemasan Manonjaya beserta para sesepuh wargi.',
                    ],
                    [
                        'name' => 'Masjid Agung Manonjaya',
                        'title' => 'Masjid Agung Manonjaya',
                        'subtitle' => 'Cagar Budaya Nasional Warisan Kasukapuraan',
                        'location' => 'Pusat Alun-alun Manonjaya',
                        'desc' => 'Cagar budaya nasional yang didirikan tahun 1832 sebagai simbol kejayaan peradaban Islam dan Sunda.',
                    ],
                    [
                        'name' => 'Kompleks Makam Keramat Pamijahan',
                        'title' => 'Kompleks Makam Keramat Pamijahan',
                        'subtitle' => 'Situs Bersejarah & Wisata Religi Karuhun',
                        'location' => 'Kecamatan Bantarkalong, Kab. Tasikmalaya',
                        'desc' => 'Kompleks ziarah makam Syekh Abdul Muhyi di selatan Tasikmalaya yang memiliki keterkaitan spiritual, riwayat dakwah Islam, dan pertalian nasab yang sangat erat dengan para leluhur Sukapura.',
                    ],
                ], JSON_UNESCAPED_UNICODE),
            ],
            [
                'key' => 'about_cultural_values',
                'group' => 'about',
                'type' => 'json',
                'label' => 'Falsafah Luhur Sukapura',
                'value' => json_encode([
                    [
                        'title' => 'Inget Ka Purwadaksi',
                        'tagline' => 'Falsafah Luhur Kasukapuraan',
                        'desc' => 'Senantiasa mengingat asal-usul diri, jejak leluhur, dan amanah sejarah agar tidak tersesat dalam melangkah.',
                    ],
                    [
                        'title' => 'Tri Tangtu di Bumi',
                        'tagline' => 'Falsafah Luhur Kasukapuraan',
                        'desc' => 'Keseimbangan tatanan kepemimpinan moral, keilmuan, dan pelayanan tulus bagi kemaslahatan masyarakat luas.',
                    ],
                    [
                        'title' => 'Silih Asih, Asah, Asuh, Wawangi',
                        'tagline' => 'Falsafah Luhur Kasukapuraan',
                        'desc' => 'Saling mengasihi, mendidik, merawat, dan mengharumkan nama baik keluarga besar dan tanah pusaka Sukapura.',
                    ],
                    [
                        'title' => 'Kasukapuraan & Handap Asor',
                        'tagline' => 'Falsafah Luhur Kasukapuraan',
                        'desc' => 'Keteladanan para Dalem Sukapura dalam kesederhanaan, kejujuran (leuleus jeujeur liat tali), pantang adigung adiguna, serta mengutamakan manfaat bagi sesama.',
                    ],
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
                'question' => 'Apa Itu Silsilah Keluarga Besar Sukapura?',
                'answer' => 'Silsilah keluarga besar sukapura yang dimaksud adalah keturunan Bupati Sukapura I sampai dengan Bupati Sukapura XVI, yang memiliki silsilah keluarga yang telah diverifikasi oleh Tim yang ditunjuk oleh pengurus Kumpulan Wargi Sukapura atau yang disingkat dengan K.W.S, Tim tersebut bertugas untuk melakukan verifikasi garis silsilah yang dimiliki oleh keluarga sukapura yang belum didaftarkan untuk selanjutnya didata, diverifikasi, dan diarsipkan.',
                'order' => 1,
            ],
            [
                'category' => 'Tentang Silsilah',
                'question' => 'Bagaimana Organisasi Kumpulan Wargi Sukapura dibentuk?',
                'answer' => 'Kumpulan organisasi kawargian ini didirikan pada tanggal 1 Juli 1920 di Tasikmalaya atas jasa almarhum Raden Arya Adipati Wiratanuningrat yaitu Bupati Sukupura XIV. Kumpulan Wargi Sukapura yang disingkat K.W.S yang merupakan suatu ikatan kekeluargaan bagi seluruh wargi rundayan Dalem Wirawangsa atau Bupati Sukapura Pertama atau Wiradadaha Pertama dengan tujuan membina, memelihara, dan memupuk kerukunan hidup wargi (keluarga) Sukapura dimanapun berada.',
                'order' => 2,
            ],
            [
                'category' => 'Tentang Silsilah',
                'question' => 'Siapa Saja Anggota Organisasi Kumpulan Wargi Sukapura?',
                'answer' => 'Keanggotaan bersifat perorangan yang terdiri dari (1). Keturunan Bupati Sukapura I sampai dengan Bupati Sukapura XVI (Keanggotaan berdasarkan Nasab) (2). Hasil perkawinan dari keturunan Bupati Sukapura (Keangotaan keluarga berdasarkan pernikahan) (3). Perorangan yang memiliki hubungan kekeluargaan dengan keturunan bupati sukapura (4). Warga Negara Indonesia lainnya yang bersimpati dan berjasa pada Organisasi.',
                'order' => 3,
            ],
            [
                'category' => 'Layanan & Digital',
                'question' => 'Mengapa Website Resmi sukapura.id ini dibuat?',
                'answer' => 'Website ini dibuat sebagai sistem informasi dan digitalisasi kawargian sukapura, website ini merupakan satu-satunya website resmi kumpulan wargi sukapura dengan nama domain sukapura.id, sebagai wadah bagi K.W.S yang merupakan satu satunya Organisasi Kawargian keturunan bupati sukapura I sampai dengan bupati Sukapura XVI.',
                'order' => 4,
            ],
            [
                'category' => 'Membaca Diagram',
                'question' => 'Bagaimana mencari anggota keluarga?',
                'answer' => 'Saat ini pencarian anggota keluarga dapat dilihat pada saat sudah terdaftar sebagai anggota keluarga sukapura, dengan menu yang disediakan setelah login maka terdapat fitur yang memungkinkan anda mencari anggota keluarga yang dicari dengan mengetikan nama pada bagian pencarian.',
                'order' => 5,
            ],
            [
                'category' => 'Pendaftaran Anggota',
                'question' => 'Bagaimana Cara agar saya bisa terdaftar dalam pohon keluarga?',
                'answer' => 'Saat ini anda dapat mendaftar pada website ini untuk selanjutnya dilakukan verifikasi data terlebih dahulu, pihak pengelola website akan segera menghubungi anda untuk memberikan beberapa pertanyaan konfirmasi untuk selanjutnya data akan dikirimkan kepada bagian tim verifikator yang ditunjuk oleh pengurus kumpulan wargi Sukapura.',
                'order' => 6,
            ],
        ];

        foreach ($faqs as $f) {
            Faq::updateOrCreate(
                ['order' => $f['order']],
                [
                    'question' => $f['question'],
                    'category' => $f['category'],
                    'answer' => $f['answer'],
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
