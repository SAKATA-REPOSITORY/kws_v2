<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SuperadminCmsWebBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_access_web_builder_cms(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)->get(route('superadmin.cms.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Superadmin/Cms/Index')
            ->has('settings')
        );
    }

    public function test_superadmin_can_update_cms_site_settings(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)->put(route('superadmin.cms.update'), [
            'settings' => [
                'hero_badge' => 'Warisan Karuhun Sukapura 1632',
                'hero_title_1' => 'Pusat Silsilah Abadi',
                'hero_title_accent' => 'Wargi Sukapura',
                'quote_content' => 'Miara obor silsilah, nyegah pareumeun obor.',
                'quote_source' => 'Dalem Sawidak',
                'contact_phone' => '+62 811-2233-4455',
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('Warisan Karuhun Sukapura 1632', SiteSetting::get('hero_badge'));
        $this->assertEquals('Pusat Silsilah Abadi', SiteSetting::get('hero_title_1'));
        $this->assertEquals('Dalem Sawidak', SiteSetting::get('quote_source'));
    }

    public function test_superadmin_can_update_intro_and_pillar_cards_settings(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)->put(route('superadmin.cms.update'), [
            'settings' => [
                'intro_title' => 'Menjaga Marwah',
                'intro_title_sub' => 'Menjadi',
                'intro_title_accent' => 'Lestari!',
                'intro_description' => 'Narasi pelestarian silsilah agung keluarga Sukapura.',
                'intro_card1_icon' => 'tree',
                'intro_card1_title' => 'Pohon Digital Terpadu',
                'intro_card1_desc' => 'Menelusuri garis silsilah secara presisi.',
            ],
        ]);

        $response->assertRedirect();
        $this->assertEquals('Menjaga Marwah', SiteSetting::get('intro_title'));
        $this->assertEquals('Lestari!', SiteSetting::get('intro_title_accent'));
        $this->assertEquals('Pohon Digital Terpadu', SiteSetting::get('intro_card1_title'));
        $this->assertEquals('intro', SiteSetting::where('key', 'intro_title')->value('group'));
    }

    public function test_superadmin_can_update_tree_diagram_and_guide_settings(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)->put(route('superadmin.cms.update'), [
            'settings' => [
                'tree_badge' => 'Bagan Silsilah Karuhun',
                'tree_title' => 'Pohon Keluarga Sukapura Pusaka',
                'tree_subtitle' => 'Pilih kotak tokoh untuk membaca catatan lengkap.',
                'tree_tab_interactive' => 'Bagan Interaktif',
                'tree_guide_title' => 'Petunjuk Membaca Silsilah',
                'tree_step1_label' => '1. Arah Garis:',
                'tree_step1_desc' => 'Dari leluhur pendiri menurun ke generasi cucu dan cicit.',
                'tree_root_name' => 'Kanjeng Dalem Sawidak',
                'tree_root_spouse' => 'Nyai Mas Raden',
                'tree_gen2_c1_name' => 'R. Tumenggung Wiradadaha II',
                'tree_gen2_c1_alias' => 'Putra Mahkota',
            ],
        ]);

        $response->assertRedirect();
        $this->assertEquals('Bagan Silsilah Karuhun', SiteSetting::get('tree_badge'));
        $this->assertEquals('Pohon Keluarga Sukapura Pusaka', SiteSetting::get('tree_title'));
        $this->assertEquals('Kanjeng Dalem Sawidak', SiteSetting::get('tree_root_name'));
        $this->assertEquals('tree', SiteSetting::where('key', 'tree_badge')->value('group'));
        $this->assertEquals('tree', SiteSetting::where('key', 'tree_root_name')->value('group'));
    }

    public function test_superadmin_can_manage_faqs(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        // 1. Create FAQ
        $response = $this->actingAs($superadmin)->post(route('superadmin.faq.store'), [
            'category' => 'Tentang Silsilah',
            'question' => 'Bagaimana cara menambahkan nama saya ke silsilah?',
            'answer' => 'Silakan hubungi admin atau gunakan fitur chat di portal resmi.',
            'order' => 1,
            'is_published' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('faqs', [
            'question' => 'Bagaimana cara menambahkan nama saya ke silsilah?',
            'is_published' => true,
        ]);

        // 2. Public /faq displays this question
        $publicResponse = $this->get('/faq');
        $publicResponse->assertStatus(200);
        $publicResponse->assertInertia(fn ($page) => $page
            ->component('Faq')
            ->has('dbFaqs', 1)
            ->where('dbFaqs.0.q', 'Bagaimana cara menambahkan nama saya ke silsilah?')
        );
    }

    public function test_superadmin_can_manage_testimonials(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $testimonial = Testimonial::create([
            'author_name' => 'Raden H. Asep Sukapura',
            'author_branch' => 'Trah Sukakerta Cabang Tasikmalaya',
            'content' => 'Sistem silsilah ini sangat membantu generasi muda mengenal para karuhun.',
            'rating' => 5,
            'status' => 'pending',
        ]);

        // Update status to approved
        $response = $this->actingAs($superadmin)->patch(
            route('superadmin.testimonials.update-status', $testimonial->id),
            ['status' => 'approved']
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('testimonials', [
            'id' => $testimonial->id,
            'status' => 'approved',
        ]);
    }

    public function test_superadmin_can_manage_trah_branches(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)->post(route('superadmin.trah.store'), [
            'name' => 'Trah Manonjaya',
            'founder' => 'R.T. Danuningrat (Dalem Wiradadaha VIII)',
            'location' => 'Manonjaya, Priangan Timur',
            'description' => 'Cabang trah keadipatian Sukapura era perpindahan ibukota ke Manonjaya 1832.',
            'descendant_count' => 840,
            'status' => 'aktif',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('trah_branches', [
            'name' => 'Trah Manonjaya',
            'location' => 'Manonjaya, Priangan Timur',
            'status' => 'aktif',
        ]);
    }

    public function test_superadmin_can_manage_silsilah_nodes(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)->post(route('superadmin.silsilah.store'), [
            'name' => 'Raden Ngabehi Wirawangsa',
            'title' => 'Raden Tumenggung Wiradadaha I (Dalem Sawidak)',
            'generation' => 1,
            'era' => '1632 - 1674 Masehi',
            'birth_year' => '1590',
            'death_year' => '1674',
            'tomb_location' => 'Makam Pasir Baganjing, Sukaraja',
            'bio' => 'Bupati pertama Sukapura pendiri dinasti Wiradadaha.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('silsilah_nodes', [
            'name' => 'Raden Ngabehi Wirawangsa',
            'generation' => 1,
        ]);
    }

    public function test_public_home_renders_successfully_with_approved_testimonials(): void
    {
        Testimonial::create([
            'author_name' => 'Raden H. Asep',
            'author_role' => 'Sesepuh Sukapura',
            'content' => 'Alhamdulillah silsilah wargi katingal jelas.',
            'rating' => 5,
            'status' => 'approved',
            'is_featured' => true,
        ]);

        Faq::create([
            'category' => 'Tentang Silsilah',
            'question' => 'Saha bae wargi Sukapura?',
            'answer' => 'Sakumna dzuriah turunan Dalem Sawidak.',
            'order' => 1,
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Welcome')
            ->has('testimonials', 1)
            ->has('homeFaqs', 1)
        );
    }

    public function test_superadmin_can_upload_media_file(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $file = UploadedFile::fake()->create('hero-test.mp4', 1024, 'video/mp4');

        $response = $this->actingAs($superadmin)->postJson(route('superadmin.cms.uploadMedia'), [
            'file' => $file,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'url',
            'filename',
            'message',
        ]);
        $this->assertTrue($response->json('success'));

        $filename = $response->json('filename');
        $uploadedPath = public_path('uploads/cms/'.$filename);
        if (file_exists($uploadedPath)) {
            @unlink($uploadedPath);
        }
    }

    public function test_upload_media_rejects_php_script(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $file = UploadedFile::fake()->create('shell.php', 100, 'application/x-php');

        $response = $this->actingAs($superadmin)->postJson(route('superadmin.cms.uploadMedia'), [
            'file' => $file,
        ]);

        $response->assertStatus(422);
    }

    public function test_upload_media_rejects_double_extension_webshell(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $file = UploadedFile::fake()->create('backdoor.php.jpg', 1024, 'image/jpeg');

        $response = $this->actingAs($superadmin)->postJson(route('superadmin.cms.uploadMedia'), [
            'file' => $file,
        ]);

        $response->assertStatus(422);
    }

    public function test_upload_media_rejects_embedded_php_code(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $file = UploadedFile::fake()->createWithContent('malicious.jpg', "GIF89a<?php system(\$_GET['cmd']); ?>");

        $response = $this->actingAs($superadmin)->postJson(route('superadmin.cms.uploadMedia'), [
            'file' => $file,
        ]);

        $response->assertStatus(422);
    }

    public function test_upload_media_rejects_malicious_svg(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $svgPayload = '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>';
        $file = UploadedFile::fake()->createWithContent('exploit.svg', $svgPayload);

        $response = $this->actingAs($superadmin)->postJson(route('superadmin.cms.uploadMedia'), [
            'file' => $file,
        ]);

        $response->assertStatus(422);
    }

    public function test_superadmin_can_update_about_organization_structure_settings(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $puserPayload = [
            [
                'id' => 'wakil-puser',
                'role' => 'Wakil Ketua Umum Puser',
                'name' => 'R.H. Ahmad Sukapura',
                'period' => '2024 - 2029',
                'bio' => 'Mengawal koordinasi program puser.',
                'photo' => '',
                'is_highlight' => false,
            ],
            [
                'id' => 'ketua-puser',
                'role' => 'Ketua Umum Puser',
                'name' => 'R.A. Wiradadaha',
                'period' => '2024 - 2029',
                'bio' => 'Pimpinan utama tingkat Puser.',
                'photo' => '/uploads/cms/ketua-puser.jpg',
                'is_highlight' => true,
                'detail_bio' => 'Profil lengkap Ketua Umum Puser periode 2024 - 2029.',
                'duties' => 'Memimpin paguyuban tingkat Puser dan menjaga amanah AD/ART.',
                'origin' => 'Sukaraja, Tasikmalaya',
                'contact' => 'puser@kws.test',
            ],
            [
                'id' => 'sekretaris-puser',
                'role' => 'Sekretaris Utama Puser',
                'name' => 'R. Siti Aminah',
                'period' => '2024 - 2029',
                'bio' => 'Koordinator kesekretariatan Puser.',
                'photo' => '',
                'is_highlight' => false,
            ],
        ];

        $pusatItemsPayload = [
            [
                'role' => 'Dewan Sesepuh',
                'note' => 'Terdiri dari sebanyak-banyaknya 5 (lima) orang',
                'holder' => 'Para Sesepuh KWS',
                'photo' => '/uploads/cms/dewan-sesepuh.jpg',
                'authority' => 'Memberikan pertimbangan luhur adat Kasukapuraan.',
                'term' => 'Maksimal 5 orang sesuai AD Pasal 9.',
                'members' => [
                    [
                        'id' => 'sesepuh-1',
                        'role' => 'Anggota Dewan Sesepuh',
                        'name' => 'R.H. Euis Kusumah',
                        'period' => '2024 - 2029',
                        'bio' => 'Sesepuh trah Manonjaya.',
                        'photo' => '/uploads/cms/sesepuh-1.jpg',
                        'origin' => 'Manonjaya',
                        'contact' => '',
                    ],
                ],
            ],
            ['role' => 'Ketua Umum', 'note' => 'Pimpinan Pusat', 'holder' => 'R.B. Surya Sukapura'],
        ];

        $korwilItemsPayload = [
            [
                'role' => 'Dewan Sesepuh',
                'note' => 'Terdiri dari sebanyak-banyaknya 5 (lima) orang',
                'holder' => 'Sesepuh Korwil',
                'authority' => 'Penasihat adat tingkat wilayah Korwil.',
                'term' => 'Maksimal 5 orang tingkat Korwil.',
                'members' => [],
            ],
            ['role' => 'Ketua, Wakil Ketua', 'note' => 'Pimpinan wilayah', 'holder' => 'Koordinator Wilayah'],
        ];

        $provisionsPayload = [
            [
                'title' => 'Pengisian Lowongan Pengurus',
                'text' => 'Pengisian lowongan pengurus dilakukan oleh Pengurus Harian K.W.S Pusat.',
                'basis' => 'Ketentuan AD Pasal 9 · Butir 1',
                'detail' => 'Diputuskan melalui rapat Pengurus Harian K.W.S Pusat.',
            ],
        ];

        $response = $this->actingAs($superadmin)->put(route('superadmin.cms.update'), [
            'settings' => [
                'about_org_title' => 'Struktur Resmi KWS (AD Pasal 9)',
                'about_org_puser' => $puserPayload,
                'about_org_pusat_items' => $pusatItemsPayload,
                'about_org_korwil_items' => $korwilItemsPayload,
                'about_org_provisions' => $provisionsPayload,
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('Struktur Resmi KWS (AD Pasal 9)', SiteSetting::get('about_org_title'));
        $this->assertEquals($puserPayload, SiteSetting::get('about_org_puser'));
        $this->assertEquals($pusatItemsPayload, SiteSetting::get('about_org_pusat_items'));
        $this->assertEquals($korwilItemsPayload, SiteSetting::get('about_org_korwil_items'));
        $this->assertEquals($provisionsPayload, SiteSetting::get('about_org_provisions'));
        $this->assertEquals('about', SiteSetting::where('key', 'about_org_puser')->value('group'));

        $aboutResponse = $this->get('/tentang-kami');
        $aboutResponse->assertStatus(200);
        $aboutResponse->assertInertia(fn ($page) => $page
            ->component('About')
            ->where('siteSettings.about_org_title', 'Struktur Resmi KWS (AD Pasal 9)')
            ->where('siteSettings.about_org_puser.1.name', 'R.A. Wiradadaha')
            ->where('siteSettings.about_org_puser.1.photo', '/uploads/cms/ketua-puser.jpg')
            ->where('siteSettings.about_org_puser.1.detail_bio', 'Profil lengkap Ketua Umum Puser periode 2024 - 2029.')
            ->where('siteSettings.about_org_puser.1.duties', 'Memimpin paguyuban tingkat Puser dan menjaga amanah AD/ART.')
            ->where('siteSettings.about_org_pusat_items.0.role', 'Dewan Sesepuh')
            ->where('siteSettings.about_org_pusat_items.0.photo', '/uploads/cms/dewan-sesepuh.jpg')
            ->where('siteSettings.about_org_pusat_items.0.members.0.name', 'R.H. Euis Kusumah')
            ->where('siteSettings.about_org_provisions.0.title', 'Pengisian Lowongan Pengurus')
        );
    }

    public function test_guest_cannot_upload_media(): void
    {
        $file = UploadedFile::fake()->create('sample.mp4', 1024, 'video/mp4');

        $response = $this->post(route('superadmin.cms.uploadMedia'), [
            'file' => $file,
        ]);

        $response->assertRedirect(route('superadmin.login'));
    }

    public function test_superadmin_can_upload_mov_video_for_landing_page(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $quicktimeHeader = "\x00\x00\x00\x14ftypqt  \x00\x00\x02\x00qt  \x00\x00\x00\x08free";
        $file = UploadedFile::fake()->createWithContent('landing-hero.mov', $quicktimeHeader);

        $uploadResponse = $this->actingAs($superadmin)->postJson(route('superadmin.cms.uploadMedia'), [
            'file' => $file,
        ]);

        $uploadResponse->assertStatus(200)
            ->assertJson(['success' => true]);

        $filename = $uploadResponse->json('filename');
        $url = $uploadResponse->json('url');
        $this->assertStringEndsWith('.mov', $filename);

        $updateResponse = $this->actingAs($superadmin)->putJson(route('superadmin.cms.update'), [
            'settings' => [
                'hero_video_url' => $url,
            ],
        ]);

        $updateResponse->assertStatus(200);
        $this->assertSame($url, SiteSetting::get('hero_video_url'));

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200)
            ->assertInertia(fn ($page) => $page
                ->component('Welcome')
                ->where('siteSettings.hero_video_url', $url)
            );

        $uploadedPath = public_path('uploads/cms/'.$filename);
        if (file_exists($uploadedPath)) {
            @unlink($uploadedPath);
        }
    }

    public function test_superadmin_can_sync_tree_custom_nodes_spouses_and_positions(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $customNodes = [
            [
                'id' => 'custom_1730000000000',
                'name' => 'R. Bagus Custom',
                'alias' => 'Cicit Sukapura',
                'gender' => 'male',
                'generation' => 4,
                'photo' => '/uploads/cms/custom-member.jpg',
                'spouse' => 'Ny. Rani',
                'parentId' => 5,
                'notes' => 'Anggota tambahan dari editor.',
                'x' => 540,
                'y' => 700,
                'width' => 170,
                'height' => 160,
                'isCustom' => true,
            ],
        ];

        $nodePositions = [
            '1' => ['x' => 630, 'y' => 50],
            'custom_1730000000000' => ['x' => 540, 'y' => 700],
        ];

        $response = $this->actingAs($superadmin)->putJson(route('superadmin.cms.update'), [
            'settings' => [
                'tree_gen2_c1_spouse' => 'Hj. Aminah Baru',
                'tree_gen3_c1_spouse' => 'Neng Sinta',
                'tree_custom_nodes' => $customNodes,
                'tree_node_positions' => $nodePositions,
            ],
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $cmsResponse = $this->actingAs($superadmin)->get(route('superadmin.cms.index'));
        $cmsResponse->assertStatus(200)
            ->assertInertia(fn ($page) => $page
                ->component('Superadmin/Cms/Index')
                ->where('settings.tree_gen2_c1_spouse', 'Hj. Aminah Baru')
                ->where('settings.tree_gen3_c1_spouse', 'Neng Sinta')
                ->where('settings.tree_custom_nodes.0.name', 'R. Bagus Custom')
                ->where('settings.tree_node_positions.1.x', 630)
            );

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200)
            ->assertInertia(fn ($page) => $page
                ->component('Welcome')
                ->where('siteSettings.tree_gen2_c1_spouse', 'Hj. Aminah Baru')
                ->where('siteSettings.tree_gen3_c1_spouse', 'Neng Sinta')
                ->where('siteSettings.tree_custom_nodes.0.id', 'custom_1730000000000')
                ->where('siteSettings.tree_node_positions.1.y', 50)
            );
    }
}
