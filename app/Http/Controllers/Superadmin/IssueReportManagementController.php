<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\IssueReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        return back()->with('success', 'Status laporan masalah berhasil diperbarui!');
    }

    public function destroy(IssueReport $report): RedirectResponse
    {
        $report->delete();

        return back()->with('success', 'Laporan masalah berhasil dihapus.');
    }
}
