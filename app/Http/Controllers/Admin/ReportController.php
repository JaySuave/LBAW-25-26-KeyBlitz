<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Report::class);

        $status = $request->query('status', 'pending');

        $query = Report::with(['user', 'listing.game', 'listing.seller.user', 'review.game'])
            ->orderByDesc('date');

        if ($status === 'pending') {
            $query->whereIn('status', ['Open', 'InReview']);
        } elseif ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $reports = $query->paginate(15)->withQueryString();

        $pendingCount = Report::whereIn('status', ['Open', 'InReview'])->count();

        return view('admin.reports.index', compact('reports', 'status', 'pendingCount'));
    }

    public function show(Report $report): View
    {
        $this->authorize('view', $report);

        $report->load(['user', 'listing.game', 'listing.seller.user', 'review.game']);

        $statusOptions = ['Open', 'InReview', 'Closed', 'Rejected'];

        return view('admin.reports.show', compact('report', 'statusOptions'));
    }

    public function update(Request $request, Report $report): RedirectResponse
    {
        $this->authorize('update', $report);

        $request->validate([
            'status' => 'required|in:Open,InReview,Closed,Rejected',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $report->status = $request->input('status');
        $report->admin_note = $request->input('admin_note');
        $report->save();

        return back()->with('status', 'Report updated.');
    }

    public function closeListing(Report $report): RedirectResponse
    {
        $this->authorize('update', $report);

        $listing = $report->listing;
        if (!$listing) {
            return back()->with('status', 'Listing not found for this report.');
        }

        if ($listing->status === 'Closed') {
            return back()->with('status', 'Listing already closed.');
        }

        $listing->status = 'Closed';
        $listing->save();

        if ($report->status !== 'Closed') {
            $report->status = 'Closed';
            $report->admin_note = $report->admin_note ?? 'Listing closed by administrator.';
            $report->save();
        }

        return back()->with('status', 'Listing closed and report marked as resolved.');
    }
}
