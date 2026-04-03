<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    use AuthorizesRequests;
    /**
     * Show student dashboard
     */
    public function index(): View
    {
        $user = Auth::user();

        $totalAspirations = $user->aspirations()->count();
        $completedAspirations = $user->aspirations()->where('status', 'Selesai')->count();
        $processingAspirations = $user->aspirations()
            ->whereIn('status', ['Menunggu Proses Selesai', 'Diproses'])
            ->count();

        $recentAspirations = $user->aspirations()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('student.dashboard', [
            'totalAspirations' => $totalAspirations,
            'completedAspirations' => $completedAspirations,
            'processingAspirations' => $processingAspirations,
            'recentAspirations' => $recentAspirations,
        ]);
    }

    /**
     * Show student's aspirations
     */
    public function aspirations(Request $request): View
    {
        $user = Auth::user();

        $query = $user->aspirations()->with('category');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $aspirations = $query->latest()->paginate(10);
        $categories = Category::all();

        return view('student.aspirations', [
            'aspirations' => $aspirations,
            'categories' => $categories,
        ]);
    }

    /**
     * Show create aspiration form
     */
    public function create(): View
    {
        $categories = Category::all();

        return view('student.create-aspiration', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store new aspiration
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|max:1000',
        ]);

        Auth::user()->aspirations()->create($validated);

        return redirect()->route('student.aspirations')
            ->with('success', 'Aspirasi berhasil ditambahkan');
    }

    /**
     * Show aspiration detail
     */
    public function show(Aspiration $aspiration): View
    {
        $this->authorize('view', $aspiration);

        return view('student.aspiration-detail', [
            'aspiration' => $aspiration,
        ]);
    }

    /**
     * Show aspiration history
     */
    public function history(): View
    {
        $user = Auth::user();

        $completedAspirations = $user->aspirations()
            ->where('status', 'Selesai')
            ->with('category')
            ->latest('completed_at')
            ->paginate(10);

        return view('student.history', [
            'completedAspirations' => $completedAspirations,
        ]);
    }

    /**
     * Show progress tracking
     */
    public function progress(): View
    {
        $user = Auth::user();

        $statusCounts = [
            'pending' => $user->aspirations()->where('status', 'Menunggu Proses Selesai')->count(),
            'processing' => $user->aspirations()->where('status', 'Diproses')->count(),
            'completed' => $user->aspirations()->where('status', 'Selesai')->count(),
        ];

        $completionRate = $user->aspirations()->count() > 0
            ? ($statusCounts['completed'] / $user->aspirations()->count()) * 100
            : 0;

        return view('student.progress', [
            'statusCounts' => $statusCounts,
            'completionRate' => $completionRate,
        ]);
    }
}
