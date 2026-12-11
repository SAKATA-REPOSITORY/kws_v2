# Kumpulan Wargi Sukapura (KWS) — Portal Digital Sejarah & Silsilah (`kws_v2`)

Portal digital resmi paguyuban **Kumpulan Wargi Sukapura (KWS)** (berdiri sejak 1 Juli 1920) untuk dokumentasi sejarah Sukapura sejak 1632 M, pengelolaan silsilah keturunan **Rundayan Dalem Wirawangsa** (Bupati Sukapura I), galeri arsip keluarga besar, serta sistem **CMS Web Builder** bagi pengurus dan Superadmin.

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-%5E8.3%20(diuji%208.5)-777BB4?style=flat-square&logo=php&logoColor=white)
![Vue.js](https://img.shields.io/badge/Vue-3.4%2B-4FC08D?style=flat-square&logo=vuedotjs&logoColor=white)
![Inertia.js](https://img.shields.io/badge/Inertia.js-2.0-9553E9?style=flat-square&logo=inertia&logoColor=white)
![TypeScript](https://img.shields.io/badge/TypeScript-5.6-3178C6?style=flat-square&logo=typescript&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-8.0-646CFF?style=flat-square&logo=vite&logoColor=white)
![PHPUnit](https://img.shields.io/badge/PHPUnit-12.5-3776AB?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Tumpukan Teknologi](#tumpukan-teknologi)
- [Struktur Direktori](#struktur-direktori)
- [Prasyarat Sistem](#prasyarat-sistem)
- [Instalasi & Menjalankan Secara Lokal](#instalasi--menjalankan-secara-lokal)
  - [Panduan Instalasi Lengkap di macOS (termasuk macOS Tahoe)](#panduan-instalasi-lengkap-di-macos-termasuk-macos-tahoe)
  - [Studi Kasus Error / Galat di macOS & Cara Mengatasinya](#studi-kasus-error--galat-di-macos--cara-mengatasinya)
  - [Panduan Instalasi Lengkap di Windows (Windows 10 / 11 dengan Laragon)](#panduan-instalasi-lengkap-di-windows-windows-10--11-dengan-laragon)
  - [Studi Kasus Error / Galat di Windows & Cara Mengatasinya](#studi-kasus-error--galat-di-windows--cara-mengatasinya)
- [Konfigurasi Lingkungan (`.env`)](#konfigurasi-lingkungan-env)
- [Peran Pengguna, Seeder, & Perintah Artisan](#peran-pengguna-seeder--perintah-artisan)
- [Skema Basis Data](#skema-basis-data)
- [Referensi Rute & Endpoint](#referensi-rute--endpoint)
- [Keamanan & Pengerasan Sistem](#keamanan--pengerasan-sistem)
- [Pengujian, Linting, & Kualitas Kode](#pengujian-linting--kualitas-kode)
- [Panduan Deployment Produksi](#panduan-deployment-produksi)
- [Pemecahan Masalah](#pemecahan-masalah)
- [Kontribusi & Lisensi](#kontribusi--lisensi)

---

## Fitur Utama

### Portal Publik

1. **Beranda & Hero Video Bersuara Tersinkronisasi Scroll (`/`)**
   - Komponen `HeroVideoBackground.vue` memutar video latar (mendukung `.mp4`, `.mov`, `.webm`, `.ogg`) dengan audio aktif saat bagian hero berada di viewport (`>= 75%` terlihat pada volume `1.0`).
   - Saat halaman di-*scroll* turun melewati hero, volume turun bertahap melalui `requestAnimationFrame` lalu dibisukan dan dijeda secara otomatis ketika rasio keterlihatan `<= 0.1` atau tab browser tidak aktif; suara menyala kembali ketika pengunjung kembali ke atas hero.
   - Jika browser memblokir *autoplay* bersuara sebelum interaksi pengguna, pemutaran tetap berjalan senyap dan otomatis membuka kunci audio pada interaksi pertama (`pointerdown`, `touchstart`, `keydown`), disertai tombol kontrol putar/jeda dan bisu/suarakan (`data-video-audio-toggle="true"`) di tampilan desktop maupun mobile.
   - Menampilkan **Pohon Silsilah Interaktif** (`FamilyTreeDrawio.vue`) yang tersinkronisasi dengan CMS, daftar cabang trah, cuplikan FAQ terpublikasi, serta ulasan testimoni wargi yang telah disetujui.

2. **Profil Paguyuban & Struktur Kepengurusan (`/tentang-kami`)**
   - Memuat sejarah Sukapura sejak 1632 M, visi misi paguyuban sejak 1920, serta **Struktur Kepengurusan KWS** dinamis untuk tingkat **Puser** (Ketua Umum, Wakil Ketua Umum, Sekretaris Utama), cabang **Pusat** terpisah di bawah Puser, serta kelengkapan **Tingkat Pusat & Korwil sesuai AD/ART Pasal 9**.
   - Setiap kartu dan butir struktur pengurus dilengkapi modal detail lengkap (foto, tahun jabatan, bio, dan rincian tugas) serta dapat disunting satuan melalui mode Customizer CMS.

3. **Galeri Kenangan & Moderasi Kontribusi Publik (`/galeri`)**
   - Katalog arsip foto bersejarah dan dokumentasi silaturahmi dengan kategori, periode, lokasi, pengurutan (`sort_order`), sematan prioritas (`is_pinned`), dan penanda unggulan (`is_featured`).
   - Menyediakan formulir publik **Titip Kenangan** (`POST /galeri/titip`, dibatasi `throttle:10,1`) agar wargi dapat mengirim foto beserta informasi pengirim dan garis keturunan (*lineage*) ke antrean moderasi admin (`pending` -> `approved` / `rejected`).

4. **Tanya Jawab, Legal, & Aksesibilitas**
   - Halaman **FAQ (`/faq`)** terkelompok per kategori dengan mode pratinjau draf khusus untuk Superadmin.
   - Halaman legal dan keterbukaan: **Kebijakan Privasi (`/kebijakan-privasi`)**, **Ketentuan Layanan (`/ketentuan-layanan`)**, dan **Pernyataan Aksesibilitas (`/pernyataan-aksesibilitas`)**.
   - Kanal **Laporkan Masalah (`/laporkan-masalah`)** (`POST /laporkan-masalah`, `throttle:10,1`) dengan dukungan unggah tangkapan layar (`screenshot_path`), klasifikasi tingkat keparahan (`rendah`, `normal`, `tinggi`, `darurat`), dan pelacakan status oleh admin.

5. **Multibahasa, Tema, & Aksesibilitas Inklusif**
   - Pergantian bahasa antarmuka **Indonesia (`id`)**, **Inggris (`en`)**, dan **Sunda (`su`)** melalui `lang/{id,en,su}.json` dan `laravel-vue-i18n`.
   - Mode tampilan Terang/Gelap (`ThemeToggle.vue`), widget aksesibilitas (`AccessibilityWidget.vue`), preloader (`AppPreloader.vue`), serta navigasi bawah khusus mobile (`MobileBottomNav.vue`).

6. **SEO Server-Side, Open Graph, Sitemap, & Robots**
   - Kelas `App\Support\SeoMeta` menyuntikkan meta tag Open Graph, Twitter Card, `canonical` URL, dan direktif `robots` langsung pada HTML SSR (`resources/views/app.blade.php`) sebelum JavaScript dieksekusi.
   - Gambar pratinjau tautan default menggunakan `public/images/og-kws.png` (1200x630) dan dapat diganti melalui pengaturan `og_image_url` di CMS.
   - Endpoint dinamis **`/sitemap.xml`** dan **`/robots.txt`** secara otomatis memetakan halaman publik kanonik dan mengecualikan rute privat (`/superadmin/`, `/dashboard`, `/profile`, `/login`, `/register`, `/api/`, dll.).

### Portal Superadmin (`/superadmin/*`)

Seluruh panel pengelolaan berada di bawah prefiks `/superadmin` dengan proteksi middleware `superadmin` (`EnsureUserIsSuperadmin`):

1. **Dashboard & Telemetri Pengunjung Real-Time (`/superadmin/dashboard`, `/superadmin/live-metrics`)**
   - Visualisasi metrik menggunakan Chart.js, jumlah kunjungan publik unik harian (`public_visits`), dan daftar tab pengunjung yang sedang aktif secara *real-time* via `/api/visitor-ping` dan `/api/visitor-leave`.
2. **CMS Live Web Builder (`/superadmin/cms`)**
   - Antarmuka *live preview* bergaya customizer yang terhubung ke halaman publik lewat token HMAC `kws_sec`. Mendukung penyuntingan per bagian langsung pada pratinjau, editor teks kaya **TipTap v3**, serta unggah media (`POST /superadmin/cms/upload-media`, hingga `102400 KB` / 100 MB untuk format video dan gambar yang diizinkan).
3. **Manajemen Silsilah (`/superadmin/silsilah`) & Trah (`/superadmin/trah`)**
   - Operasi CRUD penuh untuk node silsilah (`silsilah_nodes`) dan cabang trah keturunan (`trah_branches`), terhubung langsung dengan visualisasi pohon keluarga di Beranda.
4. **Manajemen Galeri (`/superadmin/gallery`)**
   - Unggah, sunting, hapus, ubah status moderasi (`approved`/`pending`/`rejected`), atur urutan (`reorder`), sematkan (`toggle-pin`), dan tandai unggulan (`toggle-featured`).
5. **Moderasi Testimoni (`/superadmin/testimonials`) & FAQ (`/superadmin/faq`)**
   - Moderasi ulasan wargi serta CRUD dan pengurutan item FAQ.
6. **Manajemen Halaman Tentang Kami (`/superadmin/about`)**
   - Pengelolaan konten dinamis profil paguyuban, kepengurusan tingkat Puser, cabang Pusat, kelengkapan Pusat & Korwil AD/ART Pasal 9, beserta biodata dan foto pengurus.
7. **Log Aktivitas & Laporan Masalah (`/superadmin/reports`)**
   - Peninjauan laporan kendala dari publik serta pencatatan aktivitas admin (`admin_activity_logs`) yang merekam alamat IP, perkiraan lokasi/ISP, browser, OS, dan perangkat.

---

## Arsitektur Sistem

```mermaid
flowchart LR
    Browser["Browser / Klien (Vue 3 + Inertia.js 2 + TypeScript)"] -->|HTTP Request| WebRoute["Laravel Router (routes/web.php & auth.php)"]
    WebRoute --> Middleware["Middleware: TrackPublicVisitor, HandleInertiaRequests, EnsureUserIsSuperadmin"]
    Middleware --> SSR["SSR Root & SEO (app.blade.php + SeoMeta)"]
    Middleware --> Controllers["Controllers (Public & Superadmin)"]
    Controllers --> Security["Services (FileSecurityValidator, AdminSessionManager, AdminActivityLogger)"]
    Controllers --> Models["Eloquent Models (User, SiteSetting, SilsilahNode, GalleryItem, dll.)"]
    Security --> Cache[(Cache / Sesi Admin 1 Jam)]
    Models --> DB[(MySQL / SQLite Database)]
    Controllers --> Storage["Public Uploads (public/uploads/ & storage/)"]
```

Setiap respons Inertia membagikan data global melalui [`HandleInertiaRequests`](app/Http/Middleware/HandleInertiaRequests.php):
- `auth.user`: Data pengguna yang terotentikasi.
- `auth.cmsPreviewToken`: Token HMAC-SHA256 16 karakter per sesi untuk otorisasi pratinjau *Live Customizer* Superadmin.
- `auth.adminSession`: Sisa waktu dan masa berlaku sesi admin (batas absolut 3600 detik).
- `siteSettings`: Seluruh pasangan kunci-nilai konfigurasi Web Builder dari tabel `site_settings`.
- `cmsCounts`: Hitungan antrean moderasi (`pendingGallery`, `pendingTestimonials`, `openIssues`).

---

## Tumpukan Teknologi

| Lapisan | Teknologi / Paket | Versi (`composer.json` / `package.json`) | Keterangan |
| :--- | :--- | :--- | :--- |
| **Runtime Server** | PHP | `^8.3` (teruji di `8.5.12`) | Ketik ketat & dukungan fitur PHP 8 modern |
| **Backend Framework** | Laravel Framework | `^13.17` (`13.46.0`) | Routing, Eloquent ORM, Validation, Session, Cache |
| **Bridge SPA** | `inertiajs/inertia-laravel` | `^2.0` (`2.0.28`) | Penghubung controller Laravel ke komponen Vue |
| **Autentikasi & Route JS** | Laravel Breeze, Sanctum, Ziggy | `^2.4`, `^4.0`, `^2.0` | Scaffolding auth & generator rute Laravel di klien |
| **Frontend Core** | Vue 3 & `@inertiajs/vue3` | `^3.4.0`, `^2.0.0` | Composition API dengan `<script setup lang="ts">` |
| **Bahasa & Bundler** | TypeScript, Vite, `laravel-vite-plugin` | `^5.6.3`, `^8.0.0`, `^3.1` | Type-checking via `vue-tsc` dan bundling Vite 8 |
| **Styling UI** | Tailwind CSS, `@tailwindcss/forms`, `@tailwindcss/vite` | `^3.2.1`, `^0.5.3`, `^4.0.0` | Desain utilitas responsif & mode gelap |
| **Komponen & Utilitas UI** | TipTap v3, Chart.js, `@vueuse/core`, `lucide-vue-next` | `^3.33.0`, `^4.6.1`, `^15.0.0`, `^1.0.0` | Editor rich-text, grafik dashboard, observer, ikon |
| **Lokalisasi Frontend** | `laravel-vue-i18n` | `^2.9.0` | Dukungan terjemahan `id`, `en`, dan `su` |
| **Pengujian & Pemformatan** | PHPUnit, Laravel Pint, ESLint, Prettier | `^12.5.12`, `^1.27`, `^10.16.0`, `^3.3.0` | Uji fitur/unit, format PHP, dan flat config ESLint 10 |

---

## Struktur Direktori

```text
kws_v2/
├── app/
│   ├── Console/Commands/
│   │   └── CreateSuperadminCommand.php   # Perintah artisan `php artisan kws:superadmin`
│   ├── Enums/
│   │   └── UserRole.php                  # Enum peran `superadmin` dan `admin`
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                     # Autentikasi user, registrasi kepala keluarga & Superadmin
│   │   │   ├── Superadmin/               # 8 controller modul CMS, Silsilah, Trah, Galeri, FAQ, About, Testimoni, Laporan
│   │   │   ├── GalleryPublicSubmissionController.php
│   │   │   ├── IssueReportPublicSubmissionController.php
│   │   │   └── ProfileController.php
│   │   ├── Middleware/
│   │   │   ├── EnsureUserIsSuperadmin.php # Validasi role + batas sesi admin 1 jam
│   │   │   ├── HandleInertiaRequests.php  # Shared props global Inertia
│   │   │   └── TrackPublicVisitor.php     # Pencatatan kunjungan publik & cookie `kws_vid`
│   │   └── Requests/                      # Form Request validasi auth & profil
│   ├── Models/                            # User, SiteSetting, SilsilahNode, TrahBranch, GalleryItem, Faq, Testimonial, IssueReport, AdminActivityLog, PublicVisit
│   ├── Providers/AppServiceProvider.php   # Konfigurasi Vite::prefetch(concurrency: 3)
│   ├── Services/
│   │   ├── AdminActivityLogger.php        # Logging aktivitas + IP, lokasi, ISP, browser/OS/device
│   │   ├── AdminSessionManager.php        # Pengelola masa berlaku sesi admin (3600 detik)
│   │   └── FileSecurityValidator.php      # Inspeksi anti-shell, MIME, null byte, path traversal
│   └── Support/
│       └── SeoMeta.php                    # Generator metadata OG/Twitter/canonical & entri sitemap XML
├── bootstrap/
│   └── app.php                            # Konfigurasi routing, middleware, CSRF exception, & Inertia Error handler
├── config/                                # Konfigurasi standar Laravel (app, auth, cache, database, filesystems, dll.)
├── database/
│   ├── factories/                         # UserFactory, GalleryItemFactory
│   ├── migrations/                        # 14 file migrasi tabel sistem & domain KWS
│   └── seeders/                           # DatabaseSeeder, SuperadminSeeder, GalleryItemSeeder, CmsInitialDataSeeder, AdminActivityLogSeeder
├── lang/
│   ├── en.json, id.json, su.json          # Kamus multibahasa Indonesia, Inggris, Sunda
│   └── en/                                # Pesan validasi/auth/pagination standar Laravel
├── public/
│   ├── images/                            # Aset gambar statis termasuk `og-kws.png` (1200x630)
│   ├── videos/                            # Video latar default hero (`hero-bg.mp4`)
│   └── uploads/                           # Direktori target unggahan media terproteksi (dibentuk saat upload)
├── resources/
│   ├── css/                               # Entrypoint CSS Tailwind
│   ├── js/
│   │   ├── Components/                    # Navbar, Sidebar, HeroVideoBackground, FamilyTreeDrawio, TipTapRichEditor, IconPicker, dll.
│   │   ├── composables/                   # `useLocale.ts`, `usePreloader.ts`, `useVirtualKeyboard.ts`
│   │   ├── data/                          # Data bawaan `aboutOrgDefaults.ts`, `familyData.ts`
│   │   ├── Layouts/                       # `PublicLayout.vue`, `GuestLayout.vue`
│   │   ├── Pages/                         # Halaman publik, Auth, Profile, Error, & Pages/Superadmin/*
│   │   ├── types/                         # Deklarasi TypeScript global & Inertia
│   │   └── app.ts                         # Entrypoint Vite & inisialisasi Inertia + i18n
│   └── views/app.blade.php                # Root Blade template dengan injeksi SSR SeoMeta
├── routes/
│   ├── web.php                            # Rute publik, SEO, telemetri pengunjung, & grup `/superadmin`
│   ├── auth.php                           # Rute login, registrasi wargi/kepala keluarga, verifikasi email, reset sandi
│   └── console.php                        # Rute perintah Artisan
├── tests/
│   ├── Feature/                           # 18 file Feature Test (auth, CMS, galeri, SEO, keamanan, telemetri, dll.)
│   └── Unit/                              # Unit Test
├── eslint.config.js                       # Flat config ESLint 10 untuk Vue 3 + TypeScript + Prettier
├── package.json                           # Daftar paket JS & skrip `dev`, `build`, `lint`
├── phpunit.xml                            # Konfigurasi PHPUnit (SQLite `:memory:` saat testing)
├── tailwind.config.js                     # Konfigurasi tema Tailwind CSS
└── vite.config.js                         # Konfigurasi Vite + Laravel + Vue + i18n
```

---

## Prasyarat Sistem

Pastikan perangkat lunak berikut sudah terpasang pada mesin pengembangan atau server:

- **PHP `>= 8.3`** (ekstensi `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd` atau `imagick`, `json`, `mbstring`, `openssl`, `pdo`, `pdo_mysql`/`pdo_sqlite`, `tokenizer`, `xml`, `zip`)
- **Composer `>= 2.x`**
- **Node.js `>= 20.x`** dan **npm `>= 10.x`**
- **Database**: MySQL `>= 8.0` / MariaDB `>= 10.4` (atau SQLite untuk pengujian ringan)
- **Web Server / Environment** (opsional di lokal): Laragon, Laravel Herd, Valet, Nginx, atau PHP built-in server via `php artisan serve`

---

## Instalasi & Menjalankan Secara Lokal

### Opsi 1: Instalasi Langkah demi Langkah

1. **Kloning repositori**
   ```bash
   git clone https://github.com/SAKATA-PKL-2025/kws_v2.git
   cd kws_v2
   ```

2. **Pasang dependensi PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan berkas konfigurasi `.env` dan kunci aplikasi**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan variabel `DB_*` dan `APP_URL` pada `.env` (contoh: buat database `kws_v2` di MySQL/Laragon).

4. **Jalankan migrasi dan seeder awal**
   ```bash
   php artisan migrate --seed
   ```
   Perintah ini akan membuat seluruh tabel sekaligus mengisi akun Superadmin bawaan, item galeri awal, serta data awal CMS Web Builder.

5. **Tautkan direktori penyimpanan publik dan bangun aset frontend**
   ```bash
   php artisan storage:link
   npm run build
   ```

6. **Jalankan server pengembangan**
   - Mode serba cepat (menggunakan runner `artisan dev`):
     ```bash
     composer run dev
     ```
   - Atau jalankan terpisah di dua terminal:
     ```bash
     php artisan serve
     npm run dev
     ```
   Buka `http://127.0.0.1:8000` (atau sesuai `APP_URL`) di browser.

### Opsi 2: Skrip Setup Otomatis (`composer.json`)

Repositori menyediakan skrip pintas di `composer.json` yang menjalankan instalasi Composer, penyalinan `.env`, pembuatan kunci, migrasi `--force`, instalasi npm, dan build Vite sekaligus (pastikan database target pada `.env` sudah dibuat terlebih dahulu):

```bash
composer run setup
```

### Panduan Instalasi Lengkap di macOS (termasuk macOS Tahoe)

Bagian ini disusun khusus untuk pengguna **macOS** (termasuk **macOS Tahoe**, baik chip **Apple Silicon M1–M4** maupun **Intel**) agar seluruh prasyarat siap sebelum melakukan `git clone`.

> **Catatan Arsitektur & Shell macOS:**
> - **Apple Silicon (M1/M2/M3/M4)** meletakkan direktori Homebrew di `/opt/homebrew`.
> - **Mac Intel** meletakkan direktori Homebrew di `/usr/local`.
> - Shell bawaan macOS modern adalah **`zsh`** dengan berkas profil di `~/.zshrc`.

---

#### Tahap 1: Persiapan Alat Sebelum Clone (Prasyarat macOS)

Siapkan seluruh komponen berikut terlebih dahulu secara berurutan di aplikasi **Terminal** (atau iTerm2 / Warp):

##### 1. Xcode Command Line Tools
Komponen dasar agar `git`, compiler C, dan dependensi Homebrew/PHP dapat berjalan di macOS:

```bash
xcode-select --install
```

Klik **Install** pada dialog macOS yang muncul. Pastikan pemasangan berhasil dengan memeriksa path aktif:

```bash
xcode-select -p
```

*(Keluaran normal mengarah ke `/Library/Developer/CommandLineTools` atau `/Applications/Xcode.app/...`)*

##### 2. Homebrew (Package Manager macOS)
Pasang Homebrew menggunakan skrip resmi di Terminal:

```bash
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
```

Setelah instalasi selesai, tambahkan Homebrew ke `PATH` sesuai jenis prosesor Mac Anda:

- **Untuk Apple Silicon (M1/M2/M3/M4):**
  ```bash
  echo 'eval "$(/opt/homebrew/bin/brew shellenv)"' >> ~/.zshrc
  source ~/.zshrc
  ```
- **Untuk Mac Intel:**
  ```bash
  echo 'eval "$(/usr/local/bin/brew shellenv)"' >> ~/.zshrc
  source ~/.zshrc
  ```

Pastikan Homebrew terdeteksi dan diperbarui:

```bash
brew --version
brew update
```

##### 3. Git & Identitas Kontributor
Pasang Git versi terbaru melalui Homebrew (disarankan dibanding bawaan sistem agar pembaruan lebih mudah) dan atur identitas commit:

```bash
brew install git
git --version

git config --global user.name "Nama Lengkap Anda"
git config --global user.email "email@domain.com"
```

##### 4. PHP `>= 8.3` beserta Ekstensi Wajib
Pilih **salah satu** dari dua cara berikut:

- **Opsi A — Homebrew PHP (CLI & Built-in Server):**
  ```bash
  brew install php
  php -v
  ```
  Verifikasi ekstensi wajib Laravel & aplikasi `kws_v2`:
  ```bash
  php -m | grep -iE 'bcmath|ctype|curl|dom|fileinfo|gd|mbstring|openssl|pdo_mysql|pdo_sqlite|tokenizer|xml|zip'
  ```

- **Opsi B — Laravel Herd (Alternatif GUI Praktis di macOS):**
  Laravel Herd sudah membundel **PHP, Composer, dan Nginx lokal (`*.test`)** dalam satu aplikasi:
  ```bash
  brew install --cask herd
  ```
  Buka aplikasi **Herd**, aktifkan PHP `8.3+`, dan pastikan layanan berjalan pada menu bar macOS.

##### 5. Composer `>= 2.x`
*(Jika menggunakan **Laravel Herd**, Composer sudah otomatis tersedia di `PATH`. Jika memakai Homebrew PHP, pasang melalui command di bawah)*:

```bash
brew install composer
composer -V
```

##### 6. Node.js `>= 20.x` & npm `>= 10.x`
Pilih **salah satu** cara berikut untuk menjalankan Vite 8, TypeScript (`vue-tsc`), dan ESLint 10:

- **Opsi A — Langsung via Homebrew (Paling Cepat):**
  ```bash
  brew install node
  node -v
  npm -v
  ```

- **Opsi B — Menggunakan NVM (Disarankan jika mengelola banyak versi Node):**
  ```bash
  brew install nvm
  mkdir -p ~/.nvm
  ```
  Tambahkan konfigurasi NVM ke `~/.zshrc`:
  ```bash
  cat << 'EOF' >> ~/.zshrc
  export NVM_DIR="$HOME/.nvm"
  [ -s "/opt/homebrew/opt/nvm/nvm.sh" ] && \. "/opt/homebrew/opt/nvm/nvm.sh"
  EOF
  source ~/.zshrc

  nvm install --lts
  nvm use --lts
  node -v
  npm -v
  ```
  *(Untuk Mac Intel, ganti `/opt/homebrew/opt/nvm/nvm.sh` menjadi `/usr/local/opt/nvm/nvm.sh`)*

##### 7. Database Server MySQL — DBngin (Rekomendasi) atau Homebrew MySQL

- **Opsi A — DBngin + TablePlus (Rekomendasi untuk macOS):**
  1. Pasang **DBngin** dan **TablePlus** (GUI manajemen database opsional namun sangat membantu):
     ```bash
     brew install --cask dbngin
     brew install --cask tableplus
     ```
  2. Buka aplikasi **DBngin** dari folder Applications (atau Spotlight).
  3. Klik tombol **+ New Service** (atau **Create**):
     - **Service**: pilih **MySQL** (versi `8.x`).
     - **Name**: misalnya `kws-mysql`.
     - **Port**: `3306`.
     - **Database username**: `root`, **Password**: biarkan kosong untuk lokal (atau catat jika Anda mengisinya).
  4. Klik **Create**, lalu klik **Start** hingga indikator layanan berwarna hijau/berjalan.
  5. Buat database bernama `kws_v2` lewat **TablePlus** (*Open in TablePlus* -> buat schema `kws_v2`) **atau** langsung dari Terminal memakai biner MySQL bawaan DBngin:
     ```bash
     /Users/Shared/DBngin/mysql/*/bin/mysql -u root -h 127.0.0.1 -P 3306 -e "CREATE DATABASE IF NOT EXISTS kws_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
     ```

- **Opsi B — MySQL langsung via Homebrew (Tanpa DBngin):**
  ```bash
  brew install mysql
  brew services start mysql
  mysql -u root -e "CREATE DATABASE IF NOT EXISTS kws_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
  ```

##### 8. Checklist Verifikasi Sebelum Clone
Jalankan seluruh perintah di bawah sekaligus sebelum melakukan `git clone` untuk memastikan lingkungan macOS Anda siap:

```bash
git --version && php -v && composer -V && node -v && npm -v && lsof -i :3306
```

Pastikan tidak ada `command not found`, versi **PHP `>= 8.3`**, **Node `>= 20.x`**, dan `lsof -i :3306` menampilkan proses `mysqld` dari DBngin atau Homebrew MySQL yang sedang `LISTEN`.

---

#### Tahap 2: Cloning, Konfigurasi `.env`, & Menjalankan Proyek di macOS

1. **Siapkan folder kerja & clone repositori:**
   *(Jika menggunakan Laravel Herd, arahkan direktori kerja ke `~/Herd` agar situs otomatis dapat diakses lewat `http://kws_v2.test`)*:
   ```bash
   mkdir -p ~/Projects
   cd ~/Projects
   git clone https://github.com/SAKATA-PKL-2025/kws_v2.git
   cd kws_v2
   ```

2. **Pasang seluruh dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Buat berkas `.env` dan generate kunci aplikasi:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Sesuaikan konfigurasi database `.env` untuk macOS + DBngin:**
   Pastikan bagian database pada `.env` memakai host **`127.0.0.1`** (bukan `localhost`):
   ```env
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kws_v2
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   > **Mengapa wajib `127.0.0.1`?** Di macOS, `DB_HOST=localhost` memaksa PHP/PDO mencari file Unix socket (`/tmp/mysql.sock`) yang sering berbeda lokasinya pada DBngin. Memakai `127.0.0.1` memaksa koneksi lewat jaringan TCP lokal port `3306` yang langsung tersambung ke DBngin.

5. **Jalankan migrasi, seeder awal, storage link, dan build frontend:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```

6. **Pastikan izin direktori unggahan & cache dapat ditulis:**
   ```bash
   mkdir -p public/uploads
   chmod -R ug+rwx storage bootstrap/cache public/uploads
   ```

7. **Atur batas ukuran upload PHP di macOS (untuk upload video Hero CMS hingga 100 MB):**
   CMS Web Builder mendukung video hero hingga `102400 KB` (`100 MB`). Secara default, beberapa instalasi PHP di macOS memiliki `upload_max_filesize = 2M` dan `post_max_size = 8M`. Cek lokasi berkas konfigurasi PHP aktif Anda:
   ```bash
   php --ini
   ```
   Buka file `php.ini` yang tertera pada baris `Loaded Configuration File` (contoh: `/opt/homebrew/etc/php/8.4/php.ini`), lalu ubah/tambahkan baris berikut:
   ```ini
   upload_max_filesize = 128M
   post_max_size = 128M
   memory_limit = 512M
   ```
   *(Jika memakai Laravel Herd, atur nilai **Max Upload Size** langsung dari menu **Herd > Settings > PHP**).*

8. **Jalankan server lokal & verifikasi pengujian:**
   - **Cara cepat (1 terminal):**
     ```bash
     composer run dev
     ```
   - **Atau 2 tab terminal terpisah (lebih mudah memantau log Vite & Laravel):**
     ```bash
     # Tab 1:
     php artisan serve

     # Tab 2:
     npm run dev
     ```
   Akses portal di browser melalui **`http://127.0.0.1:8000`** (atau `http://kws_v2.test` jika memakai Laravel Herd). Untuk memastikan seluruh suite pengujian berjalan normal pada perangkat Mac Anda:
   ```bash
   php artisan test --compact
   ```

---

### Studi Kasus Error / Galat di macOS & Cara Mengatasinya

Berikut daftar galat yang paling sering terjadi saat memasang dan menjalankan `kws_v2` di macOS Tahoe maupun versi macOS lainnya beserta langkah penyelesaiannya:

#### Case 1: `zsh: command not found: brew` / `php` / `composer` / `node`
- **Penyebab:** Direktori biner Homebrew (`/opt/homebrew/bin` untuk Apple Silicon atau `/usr/local/bin` untuk Intel) belum ditambahkan ke berkas `~/.zshrc` atau terminal belum dimuat ulang.
- **Cara Mengatasi:**
  ```bash
  # Untuk Apple Silicon (M1–M4):
  echo 'eval "$(/opt/homebrew/bin/brew shellenv)"' >> ~/.zshrc

  # Untuk Mac Intel (jalankan ini saja jika memakai Intel):
  # echo 'eval "$(/usr/local/bin/brew shellenv)"' >> ~/.zshrc

  source ~/.zshrc
  which brew php composer node
  ```

#### Case 2: `xcrun: error: invalid active developer path (/Library/Developer/CommandLineTools)`
- **Penyebab:** Terjadi sesudah pembaruan sistem operasi macOS (misalnya upgrade ke macOS Tahoe) yang mereset path Xcode Command Line Tools.
- **Cara Mengatasi:**
  ```bash
  sudo xcode-select --reset
  xcode-select --install
  ```
  Setelah proses instalasi selesai, muat ulang Terminal dan cek dengan `git --version`.

#### Case 3: `SQLSTATE[HY000] [2002] No such file or directory` saat `php artisan migrate`
- **Penyebab:** `DB_HOST` di `.env` masih disetel ke `localhost`, sehingga PHP mencari Unix socket `/tmp/mysql.sock`, sedangkan DBngin melayani MySQL lewat TCP atau socket pada path berbeda.
- **Cara Mengatasi:**
  1. Ubah baris berikut di `.env`:
     ```env
     DB_HOST=127.0.0.1
     DB_PORT=3306
     ```
  2. Bersihkan cache konfigurasi dan jalankan ulang migrasi:
     ```bash
     php artisan config:clear
     php artisan migrate --seed
     ```

#### Case 4: `SQLSTATE[HY000] [2002] Connection refused` atau port `3306` bentrok (`Address already in use`)
- **Penyebab:** Layanan MySQL di DBngin belum dijalankan (`Start`), atau ada layanan MySQL lain (misalnya MySQL bawaan Homebrew) yang sudah memakai port `3306`.
- **Cara Mengatasi:**
  ```bash
  # Periksa proses apa yang memakai port 3306
  lsof -i :3306
  ```
  - Jika **kosong**: buka aplikasi **DBngin** dan klik **Start** pada layanan MySQL Anda.
  - Jika yang berjalan adalah MySQL Homebrew sementara Anda ingin memakai DBngin, hentikan MySQL Homebrew lalu jalankan ulang DBngin:
    ```bash
    brew services stop mysql
    ```
  - Atau jika ingin tetap menjalankan keduanya berdampingan, ubah port service di DBngin (misal `3307`) dan sesuaikan `DB_PORT=3307` di `.env` lalu jalankan `php artisan config:clear`.

#### Case 5: `SQLSTATE[HY000] [1049] Unknown database 'kws_v2'`
- **Penyebab:** Server MySQL di DBngin sudah berjalan, tetapi schema/database `kws_v2` belum dibuat.
- **Cara Mengatasi:**
  Buat database melalui **TablePlus** atau via Terminal:
  ```bash
  /Users/Shared/DBngin/mysql/*/bin/mysql -u root -h 127.0.0.1 -P 3306 -e "CREATE DATABASE IF NOT EXISTS kws_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
  php artisan migrate --seed
  ```

#### Case 6: `SQLSTATE[HY000] [1045] Access denied for user 'root'@'127.0.0.1'`
- **Penyebab:** Kata sandi `DB_PASSWORD` pada `.env` tidak cocok dengan akun `root` yang diatur saat membuat layanan di DBngin/MySQL, atau plugin autentikasi user MySQL perlu diselaraskan.
- **Cara Mengatasi:**
  1. Cek pengaturan user/password layanan di DBngin (secara default kosong; samakan `DB_PASSWORD=` di `.env`, lalu jalankan `php artisan config:clear`).
  2. Jika tetap ditolak saat login lokal, atur ulang kredensial `root@127.0.0.1` dari konsol MySQL DBngin:
     ```bash
     /Users/Shared/DBngin/mysql/*/bin/mysql -u root -h 127.0.0.1 -P 3306 -p
     ```
     ```sql
     ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '';
     CREATE USER IF NOT EXISTS 'root'@'127.0.0.1' IDENTIFIED WITH mysql_native_password BY '';
     GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION;
     FLUSH PRIVILEGES;
     ```

#### Case 7: Bentrok Versi PHP (`Your PHP version (8.x.x) does not satisfy that requirement`)
- **Penyebab:** macOS memiliki beberapa instalasi PHP sekaligus (bawaan sistem lama, Homebrew PHP, atau Laravel Herd), dan yang terpanggil di `PATH` bukan PHP `>= 8.3`.
- **Cara Mengatasi:**
  ```bash
  which -a php
  php -v
  ```
  Paksa tautan ke PHP Homebrew terbaru dan pastikan prioritas `PATH` berada di baris paling atas `~/.zshrc`:
  ```bash
  brew install php
  brew link --force --overwrite php
  echo 'export PATH="/opt/homebrew/opt/php/bin:/opt/homebrew/opt/php/sbin:$PATH"' >> ~/.zshrc
  source ~/.zshrc
  php -v
  ```
  *(Jika memakai Herd, jalankan `herd php` atau pastikan `$HOME/Library/Application Support/Herd/bin` berada di `PATH`).*

#### Case 8: `composer install` Gagal karena Ekstensi Hilang atau Memori Habis (`Allowed memory size exhausted`)
- **Penyebab:** Ekstensi PHP (`intl`, `gd`, `zip`, `pdo_mysql`) belum aktif atau batas memori PHP CLI terlalu kecil saat resolving dependensi Composer.
- **Cara Mengatasi:**
  ```bash
  # Jalankan composer tanpa batas memori PHP sementara
  COMPOSER_MEMORY_LIMIT=-1 composer install

  # Jika ekstensi bawaan Homebrew bermasalah, pasang ulang PHP
  brew reinstall php
  ```

#### Case 9: DBngin / TablePlus Diblokir oleh Gatekeeper macOS Tahoe (*"App can't be opened because Apple cannot check it for malicious software"*)
- **Penyebab:** Kebijakan keamanan **Gatekeeper** di macOS Tahoe memblokir biner pihak ketiga yang diunduh dari internet saat pertama kali dijalankan.
- **Cara Mengatasi:**
  - **Cara GUI:** Buka **System Settings > Privacy & Security**, gulir ke bagian **Security**, lalu klik **Open Anyway** di samping nama DBngin / TablePlus.
  - **Cara Terminal (menghapus atribut karantina pada aplikasi terkait):**
    ```bash
    xattr -dr com.apple.quarantine /Applications/DBngin.app
    xattr -dr com.apple.quarantine /Applications/TablePlus.app
    ```

#### Case 10: `Permission denied` pada `storage/logs/laravel.log`, `bootstrap/cache`, atau `public/uploads`
- **Penyebab:** Folder cache atau unggahan media dibuat oleh proses atau user berbeda (misalnya pernah menjalankan perintah dengan `sudo`), sehingga Laravel tidak dapat menulis log/session/gambar baru.
- **Cara Mengatasi:**
  ```bash
  sudo chown -R $(whoami):staff storage bootstrap/cache public/uploads
  chmod -R 775 storage bootstrap/cache public/uploads
  php artisan optimize:clear
  ```

#### Case 11: `Unable to locate file in Vite manifest`, `public/hot` Tertinggal, atau `EACCES` saat `npm install`
- **Penyebab:**
  1. `npm run dev` dimatikan mendadak sehingga file `public/hot` tertinggal dan Laravel terus mengarah ke server dev yang sudah mati alih-alih aset hasil `npm run build`.
  2. Versi Node terlalu lama (`< 20.x`) untuk Vite 8, atau kepemilikan folder cache `~/.npm` rusak karena pernah menjalankan `sudo npm`.
- **Cara Mengatasi:**
  ```bash
  # 1. Hapus sisa file hot dev server & bangun ulang aset Vite
  rm -f public/hot
  npm run build

  # 2. Jika muncul EACCES saat `npm install`, perbaiki izin cache npm (JANGAN pakai sudo npm!)
  sudo chown -R $(whoami) ~/.npm
  rm -rf node_modules
  npm install
  ```

#### Case 12: Port `8000` atau `5173` Sudah Dipakai Proses Lain (`Failed to listen on 127.0.0.1:8000`)
- **Penyebab:** Ada instance `php artisan serve` atau Vite dev server dari sesi Terminal sebelumnya yang masih berjalan di latar belakang, atau aplikasi lain memakai port `8000`/`5173`.
- **Cara Mengatasi:**
  ```bash
  # Cek dan hentikan proses yang mengunci port 8000 atau 5173
  lsof -i :8000
  lsof -i :5173
  kill -9 <PID>

  # Atau jalankan Artisan Serve pada port alternatif
  php artisan serve --port=8001
  ```

#### Case 13: Upload Video Hero CMS Gagal (`413 Content Too Large` atau `POST Content-Length exceeds the limit`)
- **Penyebab:** CMS Web Builder memperbolehkan video hingga `100 MB` (`102400 KB`), sementara `php.ini` bawaan di macOS membatasi `upload_max_filesize` (biasanya `2M`) dan `post_max_size` (`8M`).
- **Cara Mengatasi:**
  ```bash
  # Temukan file php.ini aktif
  php --ini
  ```
  Edit file `php.ini` tersebut (atau pengaturan PHP di **Laravel Herd > Settings > PHP**), atur:
  ```ini
  upload_max_filesize = 128M
  post_max_size = 128M
  max_execution_time = 180
  ```
  Setelah disimpan, muat ulang server (`Ctrl+C` lalu jalankan ulang `php artisan serve` atau restart Herd) dan bersihkan cache Laravel (`php artisan config:clear`).

---

### Panduan Instalasi Lengkap di Windows (Windows 10 / 11 dengan Laragon)

Bagian ini disusun khusus untuk pengguna **Windows 10 / 11** menggunakan **Laragon** agar seluruh komponen runtime dan database siap sebelum melakukan `git clone`.

> **Catatan Lingkungan Windows & Laragon:**
> - **Direktori Standar Laragon:** Letakkan proyek di `C:\laragon\www\kws_v2` agar Laragon otomatis membuat *virtual host* lokal `http://kws_v2.test`.
> - **Bundel Laragon:** Menyediakan Apache/Nginx, MySQL, PHP, Composer, Cmder (Terminal Laragon), serta **HeidiSQL** dalam satu paket terisolasi tanpa mengotori sistem Windows.
> - **Perbedaan Operator Shell:** **Windows PowerShell 5.1** (bawaan Windows) menggunakan pemisah `;` untuk merangkai perintah, sedangkan **PowerShell 7 (`pwsh`)** dan **Git Bash** mendukung operator `&&`.

---

#### Tahap 1: Persiapan Alat Sebelum Clone (Prasyarat Windows)

Siapkan seluruh alat berikut secara berurutan sebelum mengkloning repositori:

##### 1. Visual C++ Redistributable (x64)
PHP 8.3–8.5 di Windows bergantung pada library runtime Visual C++. Pasang terlebih dahulu melalui `winget` (atau unduh installer resmi *Microsoft Visual C++ Redistributable x64*):

```powershell
winget install Microsoft.VCRedist.2015+.x64
```

##### 2. Laragon (Rekomendasi Utama di Windows)
1. Unduh dan pasang **Laragon** (Full Edition) melalui situs resmi Laragon atau lewat `winget`:
   ```powershell
   winget install LeNgocKhoa.Laragon
   ```
   *(Alternatif: Anda juga dapat memakai **Laravel Herd for Windows** bila terbiasa dengan ekosistem Herd).*
2. Buka aplikasi **Laragon**, lalu klik ikon gerigi / menu **Menu > Tools > Path > Add Laragon to Path** agar perintah `php`, `composer`, `mysql`, dan `git` dapat dipanggil dari Windows PowerShell maupun Terminal VS Code.
3. Klik tombol **Start All** pada jendela utama Laragon untuk menyalakan Apache/Nginx dan MySQL (port `3306`).

##### 3. PHP `>= 8.3` (Disarankan PHP 8.4 / 8.5) & Ekstensi Wajib di Laragon
Jika Laragon bawaan Anda masih memakai PHP `< 8.3`:
1. Unduh arsip **PHP 8.4 atau 8.5 VS17 x64 Thread Safe (ZIP)** dari `windows.php.net/download`.
2. Ekstrak folder ZIP tersebut ke dalam `C:\laragon\bin\php\php-8.x.x-Win32-vs17-x64\`.
3. Di Laragon, klik kanan -> **PHP > Version > pilih php-8.x.x**.
4. Aktifkan ekstensi wajib lewat klik kanan **PHP > Extensions** (atau buka **PHP > php.ini**) dan pastikan ekstensi berikut aktif (tanpa tanda `;` di awal baris): `bcmath`, `curl`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `pdo_sqlite`, `zip`.
5. Buka jendela **PowerShell baru** dan verifikasi versi serta ekstensi aktif:
   ```powershell
   php -v
   php -m | Select-String -Pattern "bcmath|ctype|curl|dom|fileinfo|gd|mbstring|openssl|pdo_mysql|pdo_sqlite|tokenizer|xml|zip"
   ```

##### 4. Composer `>= 2.x`
Laragon umumnya sudah menyertakan Composer. Perbarui ke versi terbaru atau pasang melalui `winget` jika belum tersedia:

```powershell
composer self-update
composer -V
```

*(Jika belum ada di sistem: `winget install Composer.Composer`, lalu buka ulang PowerShell).*

##### 5. Git for Windows
Jika Git belum terpasang atau ingin versi terbaru, instal via `winget`, lalu atur identitas dan pengaturan kompatibilitas path/line-ending Windows:

```powershell
winget install Git.Git
git --version

git config --global user.name "Nama Lengkap Anda"
git config --global user.email "email@domain.com"
git config --global core.autocrlf false
git config --global core.longpaths true
```

##### 6. Node.js `>= 20.x` & npm `>= 10.x`
Pilih **salah satu** metode pemasangan berikut untuk menjalankan Vite 8, TypeScript (`vue-tsc`), dan ESLint 10:

- **Opsi A — Langsung via `winget` (Paling Praktis):**
  ```powershell
  winget install OpenJS.NodeJS.LTS
  ```
  Tutup lalu buka ulang Terminal, kemudian cek versi:
  ```powershell
  node -v ; npm -v
  ```

- **Opsi B — Menggunakan `nvm-windows` (Jika mengelola banyak versi Node):**
  ```powershell
  winget install CoreyButler.NVMforWindows
  ```
  Tutup lalu buka ulang Terminal, pasang versi LTS:
  ```powershell
  nvm install lts
  nvm use lts
  node -v ; npm -v
  ```

##### 7. Database MySQL di Laragon (HeidiSQL atau CLI)
Pastikan layanan **MySQL** di Laragon sedang berjalan (**Start All**, port `3306`, username `root`, password kosong):

- **Cara GUI (HeidiSQL):**
  1. Klik tombol **Database** pada jendela Laragon untuk membuka **HeidiSQL**, lalu klik **Open**.
  2. Klik kanan nama koneksi di panel kiri -> **Create new > Database**.
  3. Isi nama **`kws_v2`** dan pilih collation **`utf8mb4_unicode_ci`**, lalu klik **OK**.
- **Cara CLI (PowerShell atau Terminal Laragon):**
  ```powershell
  mysql -u root -e "CREATE DATABASE IF NOT EXISTS kws_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
  ```

##### 8. Checklist Verifikasi Sebelum Clone (PowerShell)
Jalankan baris berikut di PowerShell untuk memastikan seluruh alat dan port MySQL siap sebelum kloning:

```powershell
git --version ; php -v ; composer -V ; node -v ; npm -v ; Test-NetConnection -ComputerName 127.0.0.1 -Port 3306 -InformationLevel Quiet
```

Pastikan semua perintah terbaca tanpa error, **PHP `>= 8.3`**, **Node `>= 20.x`**, dan hasil `Test-NetConnection` mencetak **`True`**.

---

#### Tahap 2: Cloning, Konfigurasi `.env`, & Menjalankan Proyek di Windows (Laragon)

1. **Masuk ke direktori web Laragon & clone repositori:**
   ```powershell
   cd C:\laragon\www
   git clone https://github.com/SAKATA-PKL-2025/kws_v2.git
   cd C:\laragon\www\kws_v2
   ```

2. **Pasang seluruh dependensi PHP dan JavaScript:**
   ```powershell
   composer install
   npm install
   ```

3. **Salin konfigurasi `.env` dan generate kunci aplikasi:**
   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

4. **Sesuaikan konfigurasi `.env` untuk Windows + Laragon:**
   ```env
   # Gunakan http://kws_v2.test jika memakai auto virtual host Laragon,
   # atau http://127.0.0.1:8000 jika memakai `php artisan serve`
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kws_v2
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi, seeder awal, storage link, dan build frontend:**
   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```
   > **Catatan Symlink Windows:** Jika `php artisan storage:link` ditolak karena hak akses symlink, jalankan PowerShell dengan **Run as Administrator** atau aktifkan **Settings > System > For developers > Developer Mode** di Windows 10/11.

6. **Atur batas ukuran upload PHP di Laragon (untuk video Hero CMS hingga 100 MB):**
   CMS Web Builder mengizinkan unggahan video hingga `102400 KB` (`100 MB`). Klik kanan ikon sistem tray Laragon (atau menu **PHP > php.ini**) lalu sesuaikan baris berikut:
   ```ini
   upload_max_filesize = 128M
   post_max_size = 128M
   memory_limit = 512M
   max_execution_time = 180
   ```
   Setelah menyimpan `php.ini`, klik **Stop** lalu **Start All** (atau **Reload**) di Laragon.

7. **Jalankan aplikasi secara lokal:**
   - **Opsi A — Auto Virtual Host Laragon (`http://kws_v2.test`):**
     Klik **Stop** lalu **Start All** di Laragon agar Apache/Nginx membaca folder baru `C:\laragon\www\kws_v2\public`, lalu akses **`http://kws_v2.test`**. Saat mengembangkan frontend, jalankan `npm run dev` di PowerShell.
   - **Opsi B — Artisan Serve + Vite Dev (`http://127.0.0.1:8000`):**
     Jalankan:
     ```powershell
     composer run dev
     ```
     atau buka dua tab PowerShell terpisah:
     ```powershell
     # Tab 1:
     php artisan serve

     # Tab 2:
     npm run dev
     ```
     Kemudian buka **`http://127.0.0.1:8000`** di browser.

8. **Verifikasi akhir dengan pengujian PHPUnit:**
   ```powershell
   php artisan test --compact
   ```

---

### Studi Kasus Error / Galat di Windows & Cara Mengatasinya

Berikut daftar galat yang paling sering terjadi saat memasang dan menjalankan `kws_v2` di Windows 10/11 dengan Laragon beserta cara menanganinya:

#### Case 1: `'php' / 'composer' / 'node' / 'npm' is not recognized as the name of a cmdlet`
- **Penyebab:** Direktori biner Laragon atau Node.js belum masuk ke Environment Variable `PATH` Windows, atau Terminal dibuka sebelum pemasangan selesai.
- **Cara Mengatasi:**
  1. Di Laragon, klik **Menu > Tools > Path > Add Laragon to Path**.
  2. Tutup seluruh jendela Terminal / VS Code, lalu buka jendela PowerShell baru dan cek ulang:
     ```powershell
     where.exe php ; where.exe composer ; where.exe node ; where.exe npm
     ```

#### Case 2: `npm.ps1 cannot be loaded because running scripts is disabled on this system` (`PSSecurityException`)
- **Penyebab:** Kebijakan eksekusi skrip PowerShell bawaan Windows memblokir skrip `npm.ps1` / `npx.ps1`.
- **Cara Mengatasi:**
  Izinkan eksekusi skrip lokal untuk user saat ini di PowerShell:
  ```powershell
  Set-ExecutionPolicy -Scope CurrentUser -ExecutionPolicy RemoteSigned
  ```
  *(Alternatif sementara tanpa mengubah policy: panggil `npm.cmd` atau `npx.cmd`, misalnya `npm.cmd run build`).*

#### Case 3: `VCRUNTIME140.dll` atau `MSVCP140.dll was not found`
- **Penyebab:** Paket *Microsoft Visual C++ Redistributable (x64)* belum terpasang atau versinya terlalu lama untuk biner PHP 8.3–8.5.
- **Cara Mengatasi:**
  ```powershell
  winget install Microsoft.VCRedist.2015+.x64
  ```
  Setelah selesai, tutup Laragon sepenuhnya dan buka ulang.

#### Case 4: Versi PHP Tidak Sesuai (`Your PHP version (8.1.x / 8.2.x) does not satisfy that requirement`)
- **Penyebab:** Ada lebih dari satu instalasi PHP di `PATH` Windows (misal PHP lama dari XAMPP di `C:\xampp\php` berada di urutan lebih atas dibanding Laragon).
- **Cara Mengatasi:**
  ```powershell
  where.exe php
  php -v
  ```
  - Pilih PHP `>= 8.3` di Laragon (**Klik kanan > PHP > Version > php-8.x.x**).
  - Hapus path PHP lama (`C:\xampp\php`) dari **Edit the system environment variables > Environment Variables > Path**, atau jalankan **Menu > Tools > Path > Add Laragon to Path** ulang lalu restart Terminal.

#### Case 5: `cURL error 60: SSL certificate problem: unable to get local issuer certificate`
- **Penyebab:** PHP di Windows belum diarahkan ke bundel sertifikat root SSL (`cacert.pem`), sehingga `composer install` atau permintaan HTTPS keluar (`Http::get(...)`) ditolak.
- **Cara Mengatasi:**
  1. Unduh `cacert.pem` resmi dari `https://curl.se/ca/cacert.pem` dan simpan ke `C:\laragon\etc\ssl\cacert.pem`.
  2. Buka `php.ini` Laragon dan arahkan dua baris berikut ke file tersebut:
     ```ini
     curl.cainfo = "C:\laragon\etc\ssl\cacert.pem"
     openssl.cafile = "C:\laragon\etc\ssl\cacert.pem"
     ```
  3. Simpan berkas lalu muat ulang Laragon.

#### Case 6: `SQLSTATE[HY000] [2002] No connection could be made because the target machine actively refused it` atau Port `3306` Bentrok
- **Penyebab:** MySQL Laragon belum dijalankan (**Start All**), atau ada service MySQL lain (XAMPP / MySQL Server Windows Service) yang menguasai port `3306`.
- **Cara Mengatasi:**
  ```powershell
  netstat -ano | findstr :3306
  ```
  - Jika tidak ada output: buka **Laragon** lalu klik **Start All**.
  - Jika port `3306` dipakai layanan MySQL lain, cek nama service via Task Manager (`PID` dari hasil `netstat`) atau hentikan service MySQL non-Laragon lewat PowerShell Administrator (`Stop-Service MySQL80` / matikan dari panel XAMPP), lalu klik **Start All** di Laragon.

#### Case 7: `SQLSTATE[HY000] [1049] Unknown database 'kws_v2'`
- **Penyebab:** Layanan MySQL Laragon sudah aktif, namun database `kws_v2` belum dibuat.
- **Cara Mengatasi:**
  Buat database melalui **HeidiSQL** atau PowerShell:
  ```powershell
  mysql -u root -e "CREATE DATABASE IF NOT EXISTS kws_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
  php artisan migrate --seed
  ```

#### Case 8: `php artisan storage:link` Gagal (`Privilege not held` / `error code(1314)`)
- **Penyebab:** Akun Windows standar tidak memiliki izin membuat symbolic link tanpa hak Administrator atau tanpa mengaktifkan Developer Mode.
- **Cara Mengatasi:**
  - **Cara 1:** Klik kanan **PowerShell / Windows Terminal > Run as Administrator**, masuk ke `C:\laragon\www\kws_v2`, lalu jalankan `php artisan storage:link`.
  - **Cara 2 (Permanen tanpa Admin):** Aktifkan **Windows Settings > System > For developers > Developer Mode**, lalu jalankan ulang `php artisan storage:link`.

#### Case 9: Error `The token '&&' is not a valid statement separator in this version`
- **Penyebab:** Menjalankan perintah dengan `&&` di **Windows PowerShell 5.1** (bawaan Windows 10/11), yang belum mendukung operator rantai `&&`.
- **Cara Mengatasi:**
  Ganti `&&` dengan titik koma `;` di PowerShell 5.1, atau gunakan **Git Bash** / **PowerShell 7 (`pwsh`)**:
  ```powershell
  # Contoh benar di Windows PowerShell 5.1:
  composer install ; npm install ; npm run build
  ```

#### Case 10: `Filename too long` saat `git clone` atau `EPERM: operation not permitted` saat `npm install`
- **Penyebab:** Batas panjang path 260 karakter pada API Windows lama, atau folder `node_modules` sedang dikunci oleh proses `node`/`vite` atau pemindaian Windows Defender.
- **Cara Mengatasi:**
  ```powershell
  # 1. Aktifkan dukungan long paths di Git
  git config --global core.longpaths true

  # 2. Hentikan proses node yang masih mengunci file sebelum instal ulang
  Get-Process node -ErrorAction SilentlyContinue | Stop-Process -Force
  Remove-Item -Recurse -Force node_modules -ErrorAction SilentlyContinue
  npm install
  ```
  *(Disarankan selalu menyimpan proyek di path pendek seperti `C:\laragon\www\kws_v2`, bukan di dalam folder Desktop/OneDrive yang panjang).*

#### Case 11: `Unable to locate file in Vite manifest` atau File `public\hot` Tertinggal
- **Penyebab:** Server dev Vite (`npm run dev`) tertutup mendadak sehingga file `public\hot` masih ada, memaksa Laravel mencari aset ke dev server yang tidak aktif.
- **Cara Mengatasi:**
  ```powershell
  Remove-Item -Force -ErrorAction SilentlyContinue public\hot
  npm run build
  ```

#### Case 12: Port `8000`, `5173`, atau `80` (Apache Laragon) Sudah Dipakai Proses Lain
- **Penyebab:** Proses `php`/`node` lama belum berhenti, atau service **IIS / World Wide Web Publishing Service (`W3SVC`) / Skype / VMware** mengunci port `80` sehingga Apache Laragon gagal Start.
- **Cara Mengatasi:**
  ```powershell
  # Cek PID pengguna port (contoh: port 8000 atau 80)
  netstat -ano | findstr :8000
  netstat -ano | findstr :80

  # Hentikan proses berdasarkan PID yang ditemukan
  taskkill /PID <PID> /F

  # Atau jalankan Artisan Serve di port lain
  php artisan serve --port=8001
  ```
  *(Untuk port `80` yang terkunci `PID 4` / `System`, buka `services.msc` lalu hentikan & setel `Manual`/`Disabled` pada **World Wide Web Publishing Service**).*

#### Case 13: Upload Video Hero CMS Gagal (`413 Content Too Large` atau `POST Content-Length exceeds the limit`)
- **Penyebab:** CMS menerima video hingga `100 MB` (`102400 KB`), sementara konfigurasi default `php.ini` Laragon (atau `client_max_body_size` bila memakai Nginx Laragon) masih lebih kecil dari ukuran berkas yang diunggah.
- **Cara Mengatasi:**
  1. Buka `php.ini` dari menu **Laragon > PHP > php.ini** dan pastikan nilainya minimal:
     ```ini
     upload_max_filesize = 128M
     post_max_size = 128M
     max_execution_time = 180
     ```
  2. Jika memakai **Nginx** di Laragon (`C:\laragon\etc\nginx\nginx.conf`), pastikan blok `http` / `server` memiliki `client_max_body_size 128M;`.
  3. Klik **Stop** lalu **Start All** pada Laragon dan jalankan `php artisan config:clear`.

---

## Konfigurasi Lingkungan (`.env`)

Variabel utama yang digunakan oleh aplikasi berdasarkan [`.env.example`](.env.example):

| Variabel | Nilai Default (`.env.example`) | Fungsi |
| :--- | :--- | :--- |
| `APP_NAME` | `"Kumpulan Wargi Sukapura"` | Nama aplikasi di judul halaman, email, dan `VITE_APP_NAME` |
| `APP_ENV` | `local` | Lingkungan eksekusi (`local`, `staging`, `production`) |
| `APP_KEY` | *(kosong)* | Kunci enkripsi aplikasi & pembentuk tanda tangan HMAC `kws_sec` CMS |
| `APP_DEBUG` | `true` | Menampilkan debug trace untuk error 500 jika `true` (wajib `false` di produksi) |
| `APP_URL` | `http://localhost:8000` | URL dasar untuk canonical SEO, sitemap XML, dan `robots.txt` |
| `DB_CONNECTION` | `mysql` | Driver database (`mysql`, `mariadb`, `sqlite`, `pgsql`) |
| `DB_HOST` / `DB_PORT` | `127.0.0.1` / `3306` | Host dan port server database |
| `DB_DATABASE` | `kws_v2` | Nama basis data aplikasi |
| `DB_USERNAME` / `DB_PASSWORD` | `root` / *(kosong)* | Kredensial koneksi database |
| `SESSION_DRIVER` | `database` | Penyimpanan sesi pengguna (`database` sesuai tabel `sessions`) |
| `SESSION_LIFETIME` | `60` | Durasi sesi umum Laravel dalam menit |
| `CACHE_STORE` | `database` | Backend cache (digunakan untuk telemetri pengunjung & sesi admin) |
| `QUEUE_CONNECTION` | `database` | Driver antrean pekerjaan latar |
| `FILESYSTEM_DISK` | `local` | Disk penyimpanan berkas unggahan (`public` / `local`) |
| `MAIL_MAILER` | `log` | Pengirim email reset sandi & verifikasi (atur ke `smtp` di produksi) |
| `VITE_APP_NAME` | `"${APP_NAME}"` | Nama aplikasi yang diteruskan ke frontend Vite |

---

## Peran Pengguna, Seeder, & Perintah Artisan

### Peran Pengguna (`App\Enums\UserRole`)

| Nilai Enum | Label | Akses Utama |
| :--- | :--- | :--- |
| `superadmin` | `Superadmin` | Akses penuh portal `/superadmin/*`, dashboard analitik, Live CMS Builder, dan seluruh manajemen konten/laporan. |
| `admin` | `Admin Pengurus` | Role standar bagi akun pendaftar baru (`RegisteredUserController`) di luar konsol Superadmin. |

### Daftar Seeder (`DatabaseSeeder`)

Ketika `php artisan db:seed` (atau `php artisan migrate --seed`) dijalankan, kelas berikut dieksekusi berurutan:
1. `SuperadminSeeder` — Membuat/memperbarui 2 akun Superadmin awal terverifikasi.
2. `GalleryItemSeeder` — Mengisi koleksi awal dokumentasi galeri Sukapura.
3. `CmsInitialDataSeeder` — Mengisi pengaturan awal `site_settings`, cabang trah (`trah_branches`), dan node pohon silsilah (`silsilah_nodes`).
4. *(Opsional)* `AdminActivityLogSeeder` — Tersedia untuk mengisi contoh log aktivitas admin (`php artisan db:seed --class=AdminActivityLogSeeder`).

### Akun Superadmin Default (Lingkungan Lokal)

| Nama | Email | Kata Sandi Default | Role |
| :--- | :--- | :--- | :--- |
| Superadmin KWS | `superadmin@kws.id` | `PasswordKWS1920!` | `superadmin` |
| Admin Pengurus KWS | `admin@kws.id` | `PasswordKWS1920!` | `superadmin` |

> **Peringatan Keamanan:** Kredensial di atas hanya ditujukan untuk lingkungan pengembangan/lokal. Segera ubah kata sandi atau buat akun Superadmin baru sebelum menayangkan aplikasi ke server produksi.

### Perintah Artisan Kustom

Untuk membuat atau memperbarui akun Superadmin secara cepat dari CLI (terdefinisi di [`CreateSuperadminCommand`](app/Console/Commands/CreateSuperadminCommand.php)):

```bash
php artisan kws:superadmin \
  --email=pengurus@kws.id \
  --password="KataSandiKuatAnda!" \
  --name="Pengurus Utama KWS"
```

---

## Skema Basis Data

Berikut ringkasan tabel utama aplikasi hasil dari 14 file migrasi di `database/migrations/`:

| Tabel | Fungsi & Kolom Kunci |
| :--- | :--- |
| `users` | Akun pengguna (`name`, `email`, `password`, `role`, `family_branch`, `phone`, `email_verified_at`) |
| `site_settings` | Konfigurasi Web Builder berbasis kunci-nilai (`key` unik, `group`, `value`, `type`, `label`, `description`) |
| `silsilah_nodes` | Node entri pohon silsilah (`name`, `title_honorific`, `generation`, `era_period`, `parent_name`, `trah_name`, `birth_death_years`, `brief_history`, `photo_url`, `order`) |
| `trah_branches` | Data cabang trah Sukapura (`name`, `slug` unik, `founder`, `generation_era`, `location`, `descendant_count`, `description`, `status`) |
| `gallery_items` | Arsip foto galeri & kiriman publik (`title`, `category`, `period`, `location`, `image_url`, `likes_count`, `is_featured`, `is_pinned`, `sort_order`, `status`, `submitted_by`, `submitter_phone`, `submitter_lineage`, `rejection_reason`) |
| `faqs` | Daftar tanya jawab (`category`, `question`, `answer`, `order`, `is_published`) |
| `testimonials` | Ulasan testimoni wargi (`author_name`, `author_role`, `content`, `rating`, `status`, `is_featured`, `avatar_url`) |
| `issue_reports` | Laporan kendala & aksesibilitas (`reporter_name`, `reporter_email`, `page_url`, `issue_type`, `severity`, `description`, `screenshot_path`, `status`, `admin_notes`) |
| `admin_activity_logs` | Log audit aktivitas Superadmin (`user_id`, `admin_name`, `admin_email`, `action`, `description`, `ip_address`, `public_ip`, `location`, `city`, `region`, `country`, `isp`, `latitude`, `longitude`, `accuracy`, `browser`, `os`, `device`, `status`) |
| `public_visits` | Pencatatan agregat kunjungan publik unik per hari (`visit_date`, `visitor_hash`, `first_path`, `last_path`, `device`, `hits_count`; unik per `['visit_date', 'visitor_hash']`) |
| `sessions`, `cache`, `jobs`, `password_reset_tokens` | Tabel infrastruktur sesi, cache, antrean, dan reset kata sandi Laravel |

---

## Referensi Rute & Endpoint

### Rute Publik, SEO, & Telemetri (`routes/web.php`)

| Method | URI | Nama Rute | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | — | Beranda, hero video, pohon silsilah, ringkasan FAQ & testimoni |
| `GET` | `/tentang-kami` *(alias `/about`)* | `about` | Profil paguyuban, sejarah, dan struktur kepengurusan |
| `GET` | `/galeri` *(alias `/gallery`, `/kontak`, `/contact`)* | `gallery` | Galeri kenangan Sukapura |
| `POST` | `/galeri/titip` | `gallery.public-submit` | Pengiriman foto kenangan oleh publik (`throttle:10,1`) |
| `GET` | `/faq` | `faq` | Daftar Tanya Jawab (mendukung draf dalam mode Customizer) |
| `GET` | `/kebijakan-privasi` *(alias `/privacy-policy`)* | `privacy.policy` | Halaman Kebijakan Privasi |
| `GET` | `/ketentuan-layanan` *(alias `/terms-of-service`)* | `terms.service` | Halaman Ketentuan Layanan |
| `GET` | `/pernyataan-aksesibilitas` | `accessibility.statement` | Pernyataan komitmen aksesibilitas |
| `GET` | `/laporkan-masalah` | `accessibility.report` | Formulir pelaporan masalah teknis & aksesibilitas |
| `POST` | `/laporkan-masalah` | `accessibility.report.store` | Pengiriman laporan masalah (`throttle:10,1`) |
| `GET` | `/sitemap.xml` | `sitemap` | Sitemap XML publik dinamis |
| `GET` | `/robots.txt` | `robots` | Aturan perayapan mesin pencari dinamis |
| `GET` | `/error/{status?}` | `error.preview` | Pratinjau halaman error Inertia (`403`, `404`, `419`, `500`, `503`) |
| `GET` | `/up` | — | Health-check aplikasi Laravel (`bootstrap/app.php`) |
| `GET`/`POST` | `/api/visitor-ping` | `visitor.ping` | Heartbeat pengunjung aktif per tab (`throttle:60,1`) |
| `GET`/`POST` | `/api/visitor-leave` | `visitor.leave` | Penghapusan status aktif saat tab ditutup (`throttle:60,1`) |

### Rute Autentikasi, Profil, & Superadmin (`routes/auth.php`, `routes/web.php`)

- **Autentikasi Publik (`routes/auth.php`)**: `/register`, `/register/kepala-keluarga`, `/login`, `/forgot-password`, `/reset-password/{token}`, `/verify-email`, `/confirm-password`, `/logout`.
- **Profil Terotentikasi (`middleware: auth`)**: `GET/PATCH/DELETE /profile`, `POST /profile/sync-location`.
- **Portal Superadmin (`/superadmin/*`, `middleware: superadmin`)**:
  - `GET/POST /superadmin/login` & `POST /superadmin/logout`
  - `GET /superadmin/dashboard` *(alias `/dashboard`)* & `GET /superadmin/live-metrics`
  - `GET/PUT /superadmin/cms`, `POST /superadmin/cms/upload-media`
  - `GET/POST/PUT/DELETE /superadmin/silsilah`
  - `GET/POST/PUT/DELETE /superadmin/trah`
  - `GET/POST/PUT/PATCH/DELETE /superadmin/gallery` (termasuk `reorder`, `status`, `toggle-featured`, `toggle-pin`)
  - `GET/POST/PUT/PATCH/DELETE /superadmin/testimonials`
  - `GET/POST/PUT/DELETE /superadmin/faq` (termasuk `reorder`)
  - `GET/PUT /superadmin/about`
  - `GET/PUT/DELETE /superadmin/reports`

---

## Keamanan & Pengerasan Sistem

1. **Validasi Unggahan Anti-Web Shell (`App\Services\FileSecurityValidator`)**
   - Menolak karakter null byte (`%00`, `\x00-\x1f`), *path traversal* (`..`, `/`, `\`), serta ekstensi ganda berbahaya seperti `.php.jpg`, `.phtml.png`, `.phar`, `.sh`, `.js`, dan lainnya.
   - Memverifikasi kesesuaian ekstensi klien dengan hasil tebakan MIME server (`guessExtension()`), memindai signature berbahaya PHP/Node.js (`<?php`, `<?=`, `eval(`, `shell_exec(`, `child_process`, dll.), mengacak nama berkas keluaran, serta menempatkan berkas pelindung (*shield files*) pada direktori unggahan.

2. **Batas Masa Sesi Superadmin 1 Jam (`App\Services\AdminSessionManager` & `EnsureUserIsSuperadmin`)**
   - Setiap sesi Superadmin diberi batas absolut **3600 detik (1 jam)** sejak login dan dicatat di Cache (`admin_active_session:{sessionId}`). Saat masa berlaku habis, sesi, autentikasi guard, cache, dan token CSRF langsung dibersihkan (`terminateSession`).

3. **Log Audit Aktivitas Admin (`App\Services\AdminActivityLogger`)**
   - Mencatat tindakan penting admin beserta IP klien, deteksi IP publik, perkiraan kota/wilayah/ISP, serta detail User-Agent.

4. **Otorisasi Token Pratinjau CMS (`kws_sec`)**
   - Mode pratinjau/customizer pada halaman publik hanya terbuka jika pengguna memiliki peran Superadmin **dan** menyertakan token HMAC-SHA256 `kws_sec` yang valid terhadap `user_id` dan `session_id` aktif.

5. **Rate Limiting, Enkripsi Cookie, & Penanganan Error**
   - Pembatasan laju permintaan (`throttle:10,1`) diterapkan pada kiriman formulir galeri dan laporan masalah publik, serta `throttle:60,1` pada endpoint ping telemetri.
   - Cookie pengenal anonim pengunjung publik (`kws_vid`) dikecualikan dari enkripsi standar agar kompatibel dengan pelacakan `TrackPublicVisitor`, sedangkan halaman error HTTP (`403`, `404`, `419`, `500`, `503`) ditangani melalui komponen Inertia `Error.vue`.

---

## Pengujian, Linting, & Kualitas Kode

### 1. Pengujian PHPUnit (`tests/Feature` & `tests/Unit`)

Konfigurasi [`phpunit.xml`](phpunit.xml) menjalankan pengujian secara terisolasi di atas database SQLite `:memory:`:

```bash
# Menjalankan seluruh test suite dengan output ringkas
php artisan test --compact

# Menjalankan langsung melalui biner PHPUnit
vendor/bin/phpunit

# Menjalankan file atau test spesifik
php artisan test tests/Feature/SecurityHardeningTest.php
php artisan test --filter=SeoMetadataTest
```

Cakupan pengujian saat ini (`108` tests, `641` assertions) meliputi:
- Autentikasi pengguna, registrasi kepala keluarga (`AdminRegistrationTest`), profil, verifikasi email, reset sandi, dan otentikasi Superadmin (`SuperadminAuthenticationTest`).
- Pengerasan keamanan unggahan, batas sesi admin 1 jam, proteksi akses role (`SecurityHardeningTest`).
- Fungsi CMS Web Builder (`SuperadminCmsWebBuilderTest`), galeri & moderasi (`SuperadminGalleryManagementTest`), halaman Tentang Kami & Kontak (`AboutAndContactPagesTest`), laporan masalah publik (`IssueReportSubmissionTest`).
- Metadata SEO, Open Graph, `/sitemap.xml`, dan `/robots.txt` (`SeoMetadataTest`), telemetri pengunjung (`VisitorLiveTelemetryTest`), serta rendering halaman error (`ErrorPagesTest`).

### 2. Linting, Type-Checking, & Build Frontend

Konfigurasi ESLint menggunakan format flat config ESLint 10 pada [`eslint.config.js`](eslint.config.js):

```bash
# Jalankan ESLint dan perbaiki otomatis masalah yang dapat diperbaiki
npm run lint

# Cek lint tanpa mengubah berkas pada folder tertentu
npx eslint resources/js/Components/HeroVideoBackground.vue resources/js/Pages/Welcome.vue

# Jalankan pengecekan tipe TypeScript (vue-tsc) + production build Vite
npm run build
```

### 3. Pemformatan Kode PHP (Laravel Pint)

```bash
# Memformat berkas PHP yang dimodifikasi sesuai konvensi proyek
vendor/bin/pint --dirty --format agent
```

---

## Panduan Deployment Produksi

Ikuti urutan langkah berikut saat menayangkan aplikasi ke server produksi:

1. **Siapkan `.env` produksi**:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-resmi-anda.id
   ```
   Konfigurasikan koneksi `DB_*`, `MAIL_*`, serta pastikan `SESSION_DRIVER` dan `CACHE_STORE` sesuai infrastruktur server (misalnya `database` atau `redis`).

2. **Pasang dependensi & bangun aset produksi**:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```

3. **Migrasi database & tautan storage**:
   ```bash
   php artisan migrate --force
   php artisan storage:link
   ```
   Jika melakukan instalasi baru di produksi, buat akun Superadmin khusus melalui `php artisan kws:superadmin --email=... --password=... --name=...` alih-alih memakai kredensial seeder lokal.

4. **Optimasi cache Laravel**:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan event:cache
   ```

5. **Izin Direktori & Queue Worker**:
   - Pastikan direktori `storage/`, `bootstrap/cache/`, dan `public/uploads/` dapat ditulis oleh user web server (`www-data` / `nginx`).
   - Jalankan supervisor/service untuk `php artisan queue:work --tries=3` jika `QUEUE_CONNECTION` memakai `database` atau `redis`.

---

## Pemecahan Masalah

- **Error `Unable to locate file in Vite manifest`**
  Pastikan proses dev server berjalan (`npm run dev`) atau hasil build produksi tersedia di `public/build/` dengan menjalankan `npm run build`.
- **Halaman beranda lambat atau gagal terhubung ke database saat dijalankan lokal**
  Periksa apakah layanan MySQL (DBngin/Homebrew MySQL di macOS atau Laragon/XAMPP/Docker di Windows/Linux) sudah aktif, `DB_HOST` bernilai `127.0.0.1`, dan nama database pada `DB_DATABASE` di `.env` sudah dibuat. Untuk galat khusus lingkungan **macOS Tahoe**, Homebrew, DBngin, atau Gatekeeper, lihat bagian [Studi Kasus Error / Galat di macOS & Cara Mengatasinya](#studi-kasus-error--galat-di-macos--cara-mengatasinya); sedangkan untuk **Windows & Laragon**, lihat [Studi Kasus Error / Galat di Windows & Cara Mengatasinya](#studi-kasus-error--galat-di-windows--cara-mengatasinya).
- **Gambar/foto unggahan galeri atau lampiran laporan tidak muncul**
  Pastikan symlink `public/storage` sudah dibuat melalui `php artisan storage:link` dan izin baca folder `storage/app/public` serta `public/uploads` sudah sesuai.
- **Error `419 Page Expired` saat mengirim formulir atau mengakses dari domain/proxy berbeda**
  Periksa kesesuaian `APP_URL`, `SESSION_DOMAIN`, dan konfigurasi `TrustProxies` jika aplikasi berada di balik reverse proxy / HTTPS terminator (misal Cloudflare atau Nginx).
- **Audio video hero di Beranda tidak langsung terdengar saat halaman pertama kali dimuat**
  Sebagian browser (Chrome/Safari) memblokir *autoplay* bersuara sebelum ada interaksi pengguna. Pada kondisi tersebut video tetap berjalan senyap dan audio otomatis aktif pada klik/sentuhan/penekanan tombol pertama, atau melalui tombol kontrol suara di sudut kartu hero.

---

## Kontribusi & Lisensi

### Panduan Singkat Kontribusi

1. Buat cabang (*branch*) baru untuk setiap fitur atau perbaikan bug.
2. Pastikan setiap perubahan mematuhi standar kode proyek:
   - Jalankan `vendor/bin/pint --dirty --format agent` untuk berkas PHP.
   - Jalankan `npm run lint` dan `npm run build` (`vue-tsc && vite build`) tanpa error.
   - Pastikan seluruh pengujian lulus melalui `php artisan test --compact`.
   - Tambahkan atau perbarui pengujian fitur pada `tests/Feature/` jika menambah endpoint atau alur bisnis baru.
3. Kirim *Pull Request* dengan ringkasan perubahan yang jelas dan hasil uji terkait.

### Lisensi

Proyek ini dirilis dengan lisensi [MIT License](https://opensource.org/licenses/MIT).
