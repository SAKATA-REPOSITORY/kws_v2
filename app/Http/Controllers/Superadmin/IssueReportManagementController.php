<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\IssueReport;
use App\Services\AdminActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class IssueReportManagementController extends Controller
{
    public function index(): Response
    {
        $reports = IssueReport::orderByDesc('id')->get();

        return Inertia::render('Superadmin/Reports/Index', [
            'reports' => $reports,
        ]);
    }

    public function update(Request $request, IssueReport $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:baru,proses,selesai'],
            'admin_notes' => ['nullable', 'string'],
        ]);

        $report->update($validated);

        AdminActivityLogger::log(
            action: 'Tindak Lanjut Tiket',
            description: "Superadmin memperbarui status tiket kendala #{$report->id} ({$report->issue_type}) menjadi [{$report->status}].",
            request: $request,
            user: $request->user(),
            status: 'success'
        );

        return back()->with('success', 'Status laporan masalah berhasil diperbarui!');
    }

    public function destroy(Request $request, IssueReport $report): RedirectResponse
    {
        $reportId = $report->id;
        $reportType = $report->issue_type;

        if ($report->screenshot_path && Storage::disk('public')->exists($report->screenshot_path)) {
            Storage::disk('public')->delete($report->screenshot_path);
        }

        $report->delete();

        AdminActivityLogger::log(
            action: 'Hapus Tiket Kendala',
            description: "Superadmin menghapus tiket kendala #{$reportId} ({$reportType}).",
            request: $request,
            user: $request->user(),
            status: 'warning'
        );

        return back()->with('success', 'Laporan masalah berhasil dihapus.');
    }
}
