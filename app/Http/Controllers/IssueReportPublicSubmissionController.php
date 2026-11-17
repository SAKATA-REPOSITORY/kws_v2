<?php

namespace App\Http\Controllers;

use App\Models\IssueReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IssueReportPublicSubmissionController extends Controller
{
    /**
     * Store a newly created issue / accessibility report from wargi.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'category' => ['nullable', 'string', 'max:255'],
            'issue_type' => ['nullable', 'string', 'max:255'],
            'page_url' => ['nullable', 'string', 'max:500'],
            'location' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:5000'],
            'reporter_name' => ['nullable', 'string', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
            'reporter_email' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:255'],
            'severity' => ['nullable', 'string', 'in:rendah,normal,tinggi,darurat'],
            'screenshot' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,heic', 'max:5120'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,webp,heic', 'max:5120'],
        ]);

        $category = $validated['category'] ?? $validated['issue_type'] ?? 'Aksesibilitas';
        $location = $validated['page_url'] ?? $validated['location'] ?? null;
        $name = $validated['reporter_name'] ?? $validated['name'] ?? null;
        $contact = $validated['reporter_email'] ?? $validated['contact'] ?? null;
        $severity = $validated['severity'] ?? 'normal';

        $screenshotFile = $request->file('screenshot') ?? $request->file('image');
        $screenshotPath = null;
        if ($screenshotFile && $screenshotFile->isValid()) {
            $screenshotPath = $screenshotFile->store('issue-reports', 'public');
        }

        $report = IssueReport::create([
            'reporter_name' => $name,
            'reporter_email' => $contact,
            'page_url' => $location,
            'issue_type' => $category,
            'severity' => $severity,
            'description' => $validated['description'],
            'screenshot_path' => $screenshotPath,
            'status' => 'baru',
            'admin_notes' => null,
        ]);

        $msg = 'Hatur nuhun! Laporan tiket kendala aksesibilitas Anda telah berhasil diterima dan masuk ke Log Masalah Pengurus KWS untuk segera ditindaklanjuti.';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'ticket_id' => $report->id,
            ]);
        }

        return back()->with('success', $msg);
    }
}
