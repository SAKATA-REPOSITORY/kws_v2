<?php

namespace Tests\Feature;

use App\Models\IssueReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IssueReportSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_submit_issue_report_with_screenshot(): void
    {
        Storage::fake('public');

        $screenshot = UploadedFile::fake()->image('error-page.png', 800, 600);

        $response = $this->post('/laporkan-masalah', [
            'category' => 'Teks & Ukuran Huruf',
            'page_url' => 'Halaman Saat Ini: Tanya Jawab (FAQ)',
            'description' => 'Teks pada bagian FAQ baris 3 tidak responsif pada layar ponsel.',
            'reporter_name' => 'Wargi Sukapura',
            'reporter_email' => '08123456789',
            'screenshot' => $screenshot,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('issue_reports', [
            'issue_type' => 'Teks & Ukuran Huruf',
            'page_url' => 'Halaman Saat Ini: Tanya Jawab (FAQ)',
            'description' => 'Teks pada bagian FAQ baris 3 tidak responsif pada layar ponsel.',
            'reporter_name' => 'Wargi Sukapura',
        ]);

        $report = IssueReport::first();
        $this->assertNotNull($report->screenshot_path);
        $this->assertNotNull($report->screenshot_url);
        Storage::disk('public')->assertExists($report->screenshot_path);
    }

    public function test_superadmin_can_view_report_with_screenshot_and_delete_it(): void
    {
        Storage::fake('public');

        $screenshot = UploadedFile::fake()->image('broken-button.jpg', 640, 480);
        $path = $screenshot->store('issue-reports', 'public');

        $report = IssueReport::create([
            'reporter_name' => 'Wargi Uji',
            'reporter_email' => 'test@sukapura.id',
            'page_url' => 'Bagan Pohon Silsilah',
            'issue_type' => 'Bagan Pohon Silsilah Digital',
            'severity' => 'normal',
            'description' => 'Tombol perbesar tidak merespons.',
            'screenshot_path' => $path,
            'status' => 'baru',
        ]);

        $superadmin = User::factory()->superadmin()->create();

        // Superadmin views reports index
        $indexResponse = $this->actingAs($superadmin)->get(route('superadmin.reports.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertInertia(fn ($page) => $page
            ->component('Superadmin/Reports/Index')
            ->has('reports', 1)
            ->where('reports.0.screenshot_path', $path)
        );

        // Superadmin deletes the report
        $deleteResponse = $this->actingAs($superadmin)->delete(route('superadmin.reports.destroy', $report->id));
        $deleteResponse->assertRedirect();
        $deleteResponse->assertSessionHas('success');

        $this->assertDatabaseMissing('issue_reports', ['id' => $report->id]);
        Storage::disk('public')->assertMissing($path);
    }
}
