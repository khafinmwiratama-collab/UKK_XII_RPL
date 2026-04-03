<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index(): View
    {
        $totalAspirations = Aspiration::count();
        $pendingAspirations = Aspiration::where('status', 'Menunggu Proses Selesai')->count();
        $processedAspirations = Aspiration::where('status', 'Diproses')->count();
        $completedAspirations = Aspiration::where('status', 'Selesai')->count();

        $recentAspirations = Aspiration::with(['user', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalAspirations' => $totalAspirations,
            'pendingAspirations' => $pendingAspirations,
            'processedAspirations' => $processedAspirations,
            'completedAspirations' => $completedAspirations,
            'recentAspirations' => $recentAspirations,
        ]);
    }

    /**
     * Show all aspirations with filtering
     */
    public function aspirations(Request $request): View
    {
        $query = Aspiration::with(['user', 'category']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $aspirations = $query->paginate(10);
        $categories = Category::all();

        return view('admin.aspirations', [
            'aspirations' => $aspirations,
            'categories' => $categories,
        ]);
    }

    /**
     * Show aspiration detail and allow updates
     */
    public function show(Aspiration $aspiration): View
    {
        return view('admin.aspiration-detail', [
            'aspiration' => $aspiration,
        ]);
    }

    /**
     * Update aspiration status
     */
    public function updateStatus(Request $request, Aspiration $aspiration)
    {
        $validated = $request->validate([
            'status' => 'required|in:Menunggu Proses Selesai,Diproses,Selesai',
            'admin_notes' => 'nullable|string',
        ]);

        $aspiration->update($validated);

        if ($validated['status'] === 'Selesai') {
            $aspiration->update(['completed_at' => now()]);
        }

        return redirect()->back()->with('success', 'Status aspirasi telah diperbarui');
    }

    /**
     * Show aspirations by category
     */
    public function byCategory(): View
    {
        $categories = Category::withCount('aspirations')->get();

        return view('admin.aspirations-by-category', [
            'categories' => $categories,
        ]);
    }

    /**
     * Show aspiration statistics
     */
    public function statistics(): View
    {
        $totalByCategory = Category::with('aspirations')
            ->withCount('aspirations')
            ->get();

        $statusDistribution = Aspiration::select('status')
            ->selectRaw('count(*) as count')
            ->groupBy('status')
            ->get();

        return view('admin.statistics', [
            'totalByCategory' => $totalByCategory,
            'statusDistribution' => $statusDistribution,
        ]);
    }
}
