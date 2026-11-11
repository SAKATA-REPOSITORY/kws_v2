<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

class GalleryItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'title' => 'Makam Karuhun Wiradadaha I (Raden Ngabehi Wirawangsa)',
                'category' => 'situs',
                'category_label' => 'Situs & Kabuyutan',
                'period' => '1632 - 1674',
                'location' => 'Situs Karuhun Sukapura, Situ Sukarame, Tasikmalaya',
                'badge' => 'Situs & Kabuyutan',
                'summary' => 'Kompleks pusara karuhun pendiri dinasti Wiradadaha yang dianugerahi gelar Tumenggung atas keteguhan memimpin tatar Priangan Timur.',
                'description' => 'Raden Ngabehi Wirawangsa (Dalem Sawidak) merupakan bupati pertama Kadipaten Sukapura yang diangkat secara resmi oleh Sultan Agung Mataram pada tanggal 9 Muharram 1042 H (26 Juli 1632). Makam keramat bersejarah ini menjadi pusat ziarah spiritual bagi seluruh keturunan dzuriah Sukapura.',
                'figure' => 'R.N. Wirawangsa (Dalem Sawidak) & Para Sesepuh',
                'image_url' => '/images/hero-poster.jpg',
                'likes_count' => 148,
                'is_featured' => true,
            ],
            [
                'title' => 'Piagam Titimangsa Kasukapuraan (1632 M)',
                'category' => 'naskah',
                'category_label' => 'Naskah & Piagam Kuno',
                'period' => '26 Juli 1632',
                'location' => 'Khazanah Arsip Kasunanan Mataram & Bale Arsip KWS',
                'badge' => 'Naskah & Piagam Kuno',
                'summary' => 'Piagam tembaga kuno penetapan wilayah Sukapura yang menjadi tonggak hari jadi Kabupaten & Kota Tasikmalaya.',
                'description' => 'Naskah bersejarah piagam penetapan wilayah Kadipaten Sukapura oleh Sultan Agung Mataram. Piagam ini menjadi bukti otentik bahwa wilayah Sukapura memiliki otonomi pemerintahan yang sah serta menjadi dasar sejarah resmi berdirinya pemerintahan di Tasikmalaya.',
                'figure' => 'Sultan Agung Hanyakrakusuma & R.N. Wirawangsa',
                'image_url' => '/images/logo-kws.png',
                'likes_count' => 132,
                'is_featured' => true,
            ],
            [
                'title' => 'Masjid Agung Manonjaya (Ibu Kota Sukapura 1832)',
                'category' => 'situs',
                'category_label' => 'Situs & Kabuyutan',
                'period' => '1832 - 1834',
                'location' => 'Kecamatan Manonjaya, Kabupaten Tasikmalaya',
                'badge' => 'Situs Warisan Adat',
                'summary' => 'Masjid bersejarah peninggalan Raden Tumenggung Danuningrat dengan kekhasan 60 tiang saka guru berornamen ukiran Sunda-Islam.',
                'description' => 'Dibangun ketika pusat pemerintahan Kadipaten Sukapura dipindahkan dari Leuwiloa ke Manonjaya oleh Bupati Sukapura ke-VIII (Raden Tumenggung Danuningrat). Arsitektur masjid agung ini memadukan kekayaan filosofi Islam dan Sunda.',
                'figure' => 'R.T. Danuningrat (Bupati Sukapura VIII)',
                'image_url' => '/images/hero-poster.jpg',
                'likes_count' => 165,
                'is_featured' => true,
            ],
            [
                'title' => 'Naskah Asli Buku Silsilah KWS Edisi Perdana (1920)',
                'category' => 'naskah',
                'category_label' => 'Naskah & Piagam Kuno',
                'period' => '1920 Masehi',
                'location' => 'Sekretariat Pusat KWS, Tasikmalaya',
                'badge' => 'Arsip Manuskrip KWS',
                'summary' => 'Manuskrip tulisan tangan Pegon dan Cacarakan Sunda yang mendokumentasikan 7 turunan pertama keluarga besar Wiradadaha.',
                'description' => 'Pada tahun 1920, para sesepuh dzuriah Sukapura bermusyawarah secara resmi mendirikan Kumpulan Wargi Sukapura (KWS) guna mencegah terputusnya mata rantai silsilah (pareumeun obor). Buku naskah perdana ini ditulis dalam aksara Pegon dan Cacarakan Sunda.',
                'figure' => 'Dewan Pendiri & Kasepuhan Trah Wiradadaha (1920)',
                'image_url' => '/images/logo-kws.png',
                'likes_count' => 120,
                'is_featured' => true,
            ],
            [
                'title' => 'Silaturahmi Akbar Mengenang 100 Tahun KWS (1920-2020)',
                'category' => 'silaturahmi',
                'category_label' => 'Silaturahmi Akbar',
                'period' => '1920 - 2020',
                'location' => 'Bale Sawala & Gedung Kesenian Tasikmalaya',
                'badge' => 'Dokumentasi Akbar',
                'summary' => 'Pertemuan akbar satu abad Kumpulan Wargi Sukapura yang mempertemukan ribuan keturunan dzuriah dari seluruh pelosok Nusantara.',
                'description' => 'Dokumentasi bersejarah saat keluarga besar KWS menginjak usia satu abad (100 tahun). Pertemuan akbar ini dihadiri oleh ribuan keluarga dzuriah, menampilkan pagelaran seni Kasukapuraan dan pameran naskah kuno.',
                'figure' => 'Ribuan Dzuriah KWS Lintas Generasi',
                'image_url' => '/images/hero-poster.jpg',
                'likes_count' => 215,
                'is_featured' => false,
            ],
            [
                'title' => 'Pusaka Karuhun: Keris Ki Gajah & Cap Bupati Sukapura',
                'category' => 'pusaka',
                'category_label' => 'Pusaka & Artefak',
                'period' => 'Abad ke-17 & 18',
                'location' => 'Museum Pusaka Sukapura, Tasikmalaya',
                'badge' => 'Pusaka & Artefak',
                'summary' => 'Senjata pusaka berpamor luhur dan stempel tembaga lambang ketetapan hukum para Adipati Sukapura tempo dulu.',
                'description' => 'Pusaka peninggalan leluhur Sukapura bukan untuk tujuan mistis, melainkan menjadi simbol amanah kepemimpinan, perlindungan bagi rakyat, dan kesetiaan pada kebenaran.',
                'figure' => 'Para Dalem Wiradadaha Sukapura',
                'image_url' => '/images/logo-kws.png',
                'likes_count' => 142,
                'is_featured' => false,
            ],
            [
                'title' => 'Potret Raden Adipati Aria Wiratanuningrat',
                'category' => 'foto_lawas',
                'category_label' => 'Foto Lawas Menak',
                'period' => '1893 - 1901',
                'location' => 'Pendopo Kadipaten Sukapura',
                'badge' => 'Foto Lawas Menak',
                'summary' => 'Potret lawas resmi Bupati Sukapura ke-XII yang memimpin pada masa peralihan ke era modern awal abad ke-20.',
                'description' => 'R.A.A. Wiratanuningrat merupakan bupati Sukapura ke-XII yang dikenal bijaksana, peduli pada kemajuan pendidikan, dan gigih merawat kelestarian seni tembang Sunda Kasukapuraan.',
                'figure' => 'R.A.A. Wiratanuningrat (Bupati Sukapura XII)',
                'image_url' => '/images/hero-poster.jpg',
                'likes_count' => 178,
                'is_featured' => false,
            ],
            [
                'title' => 'Napak Tilas Ziarah Karuhun di Kabuyutan Tanjungjaya',
                'category' => 'silaturahmi',
                'category_label' => 'Silaturahmi Akbar',
                'period' => 'Tahun 2024',
                'location' => 'Kabuyutan Tanjungjaya, Tasikmalaya',
                'badge' => 'Silaturahmi Akbar',
                'summary' => 'Kegiatan tahunan ziarah napak tilas ke makam para bupati dan sesepuh Sukapura.',
                'description' => 'Tradisi rutin para pengurus dan wargi KWS membersihkan pusara, mendoakan arwah para karuhun, serta mempererat silaturahmi antar rumpun keluarga.',
                'figure' => 'Wargi Sukapura & Dewan Kasepuhan',
                'image_url' => '/images/logo-kws.png',
                'likes_count' => 95,
                'is_featured' => false,
            ],
        ];

        foreach ($items as $index => $item) {
            $item['sort_order'] = $index + 1;
            $item['is_pinned'] = $index < 4;
            GalleryItem::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
