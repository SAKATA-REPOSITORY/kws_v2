<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SuperadminGalleryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_view_gallery_items_on_dashboard(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        GalleryItem::factory()->create([
            'title' => 'Makam Karuhun Wiradadaha',
            'category' => 'situs',
        ]);

        $response = $this->actingAs($superadmin)->get('/superadmin/dashboard');

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Superadmin/Dashboard')
            ->has('galleryItems', 1)
            ->where('galleryItems.0.title', 'Makam Karuhun Wiradadaha')
        );
    }

    public function test_superadmin_can_create_a_gallery_item(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        $response = $this->actingAs($superadmin)->post('/superadmin/gallery', [
            'title' => 'Naskah Kuno Kasukapuraan 1632',
            'category' => 'naskah',
            'period' => '1632 Masehi',
            'location' => 'Bale Arsip Sukapura',
            'summary' => 'Piagam pendirian Kadipaten Sukapura.',
            'description' => 'Dokumen sejarah bernilai tinggi warisan karuhun.',
            'figure' => 'R.N. Wirawangsa',
            'image_url' => '/images/hero-poster.jpg',
            'is_featured' => true,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('gallery_items', [
            'title' => 'Naskah Kuno Kasukapuraan 1632',
            'category' => 'naskah',
            'category_label' => 'Naskah & Piagam Kuno',
        ]);
    }

    public function test_superadmin_can_update_a_gallery_item(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $item = GalleryItem::factory()->create([
            'title' => 'Judul Lama',
            'category' => 'situs',
        ]);

        $response = $this->actingAs($superadmin)->put("/superadmin/gallery/{$item->id}", [
            'title' => 'Judul Baru Diperbarui',
            'category' => 'pusaka',
            'period' => '1800',
            'location' => 'Tasikmalaya',
            'summary' => 'Ringkasan baru.',
            'description' => 'Deskripsi baru.',
            'figure' => 'Tokoh Sukapura',
            'image_url' => '/images/logo-kws.png',
            'is_featured' => false,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('gallery_items', [
            'id' => $item->id,
            'title' => 'Judul Baru Diperbarui',
            'category' => 'pusaka',
            'category_label' => 'Pusaka & Artefak',
        ]);
    }

    public function test_superadmin_can_upload_image_file_when_creating_gallery_item(): void
    {
        Storage::fake('public');
        $superadmin = User::factory()->superadmin()->create();

        $file = UploadedFile::fake()->image('naskah-babad.png', 800, 600);

        $response = $this->actingAs($superadmin)->post('/superadmin/gallery', [
            'title' => 'Naskah Asli Babad Sukapura',
            'category' => 'naskah',
            'period' => '1632 Masehi',
            'location' => 'Bale Kasepuhan',
            'summary' => 'Naskah kuno asli warisan leluhur.',
            'description' => 'Deskripsi naskah secara rinci.',
            'figure' => 'R.N. Wirawangsa',
            'image' => $file,
            'is_featured' => true,
        ]);

        $response->assertSessionHas('success');

        $created = GalleryItem::where('title', 'Naskah Asli Babad Sukapura')->first();
        $this->assertNotNull($created);
        $this->assertStringStartsWith('/storage/gallery/', $created->image_url);

        $storedPath = str_replace('/storage/', '', $created->image_url);
        Storage::disk('public')->assertExists($storedPath);
    }

    public function test_superadmin_can_upload_image_file_when_updating_gallery_item(): void
    {
        Storage::fake('public');
        $superadmin = User::factory()->superadmin()->create();
        $item = GalleryItem::factory()->create([
            'title' => 'Foto Lawas Lama',
            'image_url' => '/images/hero-poster.jpg',
        ]);

        $newFile = UploadedFile::fake()->image('foto-baru.jpg', 600, 400);

        $response = $this->actingAs($superadmin)->post("/superadmin/gallery/{$item->id}", [
            '_method' => 'put',
            'title' => 'Foto Lawas Diperbarui',
            'category' => 'foto_lawas',
            'image' => $newFile,
        ]);

        $response->assertSessionHas('success');

        $item->refresh();
        $this->assertSame('Foto Lawas Diperbarui', $item->title);
        $this->assertStringStartsWith('/storage/gallery/', $item->image_url);

        $storedPath = str_replace('/storage/', '', $item->image_url);
        Storage::disk('public')->assertExists($storedPath);
    }

    public function test_superadmin_can_delete_a_gallery_item(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $item = GalleryItem::factory()->create([
            'title' => 'Item Yang Akan Dihapus',
        ]);

        $response = $this->actingAs($superadmin)->delete("/superadmin/gallery/{$item->id}");

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('gallery_items', [
            'id' => $item->id,
        ]);
    }

    public function test_non_superadmin_cannot_manage_gallery_items(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post('/superadmin/gallery', [
            'title' => 'Tidak Boleh Dibuat',
            'category' => 'situs',
        ]);

        $response->assertForbidden();
    }

    public function test_superadmin_can_toggle_pin_status(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $item = GalleryItem::factory()->create([
            'title' => 'Item Untuk Di-pin',
            'is_pinned' => false,
        ]);

        $response = $this->actingAs($superadmin)->patch("/superadmin/gallery/{$item->id}/toggle-pin");

        $response->assertSessionHas('success');
        $this->assertTrue($item->fresh()->is_pinned);

        // Unpin
        $response2 = $this->actingAs($superadmin)->patch("/superadmin/gallery/{$item->id}/toggle-pin");
        $response2->assertSessionHas('success');
        $this->assertFalse($item->fresh()->is_pinned);
    }

    public function test_superadmin_cannot_pin_more_than_four_items(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        // Create 4 pinned items
        GalleryItem::factory()->count(4)->create([
            'is_pinned' => true,
        ]);

        $fifthItem = GalleryItem::factory()->create([
            'is_pinned' => false,
            'title' => 'Item Kelima',
        ]);

        $response = $this->actingAs($superadmin)->patch("/superadmin/gallery/{$fifthItem->id}/toggle-pin");

        $response->assertSessionHas('error');
        $this->assertFalse($fifthItem->fresh()->is_pinned);
    }

    public function test_superadmin_can_reorder_gallery_items(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $itemA = GalleryItem::factory()->create(['sort_order' => 1]);
        $itemB = GalleryItem::factory()->create(['sort_order' => 2]);
        $itemC = GalleryItem::factory()->create(['sort_order' => 3]);

        $response = $this->actingAs($superadmin)->post('/superadmin/gallery/reorder', [
            'order' => [$itemC->id, $itemA->id, $itemB->id],
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals(1, $itemC->fresh()->sort_order);
        $this->assertEquals(2, $itemA->fresh()->sort_order);
        $this->assertEquals(3, $itemB->fresh()->sort_order);
    }

    public function test_public_gallery_page_orders_by_pinned_and_sort_order(): void
    {
        GalleryItem::truncate();

        $unpinnedA = GalleryItem::factory()->create([
            'title' => 'Unpinned A',
            'is_pinned' => false,
            'sort_order' => 1,
        ]);
        $pinnedB = GalleryItem::factory()->create([
            'title' => 'Pinned B',
            'is_pinned' => true,
            'sort_order' => 5,
        ]);

        $response = $this->get('/galeri');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Gallery')
            ->has('galleryItems', 2)
            ->where('galleryItems.0.id', $pinnedB->id)
            ->where('galleryItems.1.id', $unpinnedA->id)
        );
    }

    public function test_public_gallery_page_only_shows_approved_items(): void
    {
        GalleryItem::truncate();

        $approved = GalleryItem::factory()->create([
            'title' => 'Foto Terbit',
            'status' => 'approved',
        ]);
        $pending = GalleryItem::factory()->create([
            'title' => 'Foto Pending',
            'status' => 'pending',
        ]);
        $rejected = GalleryItem::factory()->create([
            'title' => 'Foto Ditolak',
            'status' => 'rejected',
        ]);

        $response = $this->get('/galeri');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Gallery')
            ->has('galleryItems', 1)
            ->where('galleryItems.0.id', $approved->id)
        );
    }

    public function test_public_user_can_submit_memory_for_moderation(): void
    {
        $response = $this->post('/galeri/titip', [
            'title' => 'Foto Keluarga Dalem Sawidak',
            'category' => 'foto_lawas',
            'year' => '1920',
            'location' => 'Manonjaya',
            'name' => 'Raden Ahmad',
            'phone' => '081234567890',
            'lineage' => 'Trah Wiradadaha IV',
            'description' => 'Foto bersama keluarga besar di pendopo Manonjaya.',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('gallery_items', [
            'title' => 'Foto Keluarga Dalem Sawidak',
            'category' => 'foto_lawas',
            'period' => '1920',
            'status' => 'pending',
            'submitted_by' => 'Raden Ahmad',
            'submitter_phone' => '081234567890',
            'submitter_lineage' => 'Trah Wiradadaha IV',
        ]);
    }

    public function test_superadmin_can_approve_and_reject_submission(): void
    {
        $superadmin = User::factory()->superadmin()->create();
        $pendingItem = GalleryItem::factory()->create([
            'title' => 'Foto Nenek Moyang',
            'status' => 'pending',
        ]);

        // ACC / Setujui
        $responseApprove = $this->actingAs($superadmin)
            ->patch("/superadmin/gallery/{$pendingItem->id}/status", [
                'status' => 'approved',
            ]);

        $responseApprove->assertSessionHas('success');
        $this->assertEquals('approved', $pendingItem->fresh()->status);

        // Tolak
        $responseReject = $this->actingAs($superadmin)
            ->patch("/superadmin/gallery/{$pendingItem->id}/status", [
                'status' => 'rejected',
                'rejection_reason' => 'Data silsilah belum lengkap.',
            ]);

        $responseReject->assertSessionHas('success');
        $this->assertEquals('rejected', $pendingItem->fresh()->status);
        $this->assertEquals('Data silsilah belum lengkap.', $pendingItem->fresh()->rejection_reason);
    }

    public function test_superadmin_can_view_gallery_index_with_counts(): void
    {
        $superadmin = User::factory()->superadmin()->create();

        GalleryItem::factory()->create(['status' => 'approved']);
        GalleryItem::factory()->create(['status' => 'pending']);

        $response = $this->actingAs($superadmin)->get('/superadmin/gallery');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Superadmin/Gallery/Index')
            ->has('galleryItems')
            ->has('counts')
            ->where('counts.pending', 1)
        );
    }
}
