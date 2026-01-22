<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $submissions = $user->submissions()->latest()->get();
        
        return view('submission.index', compact('submissions'));
    }

    public function create()
    {
        return view('submission.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:izin,sakit,cuti',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        $data = [
            'user_id' => Auth::id(),
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'pending'
        ];

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('submissions', 'public');
        }

        Submission::create($data);

        return redirect()->route('submission.index')->with('success', 'Pengajuan berhasil dikirim!');
    }

    public function show($id)
    {
        $submission = Submission::findOrFail($id);
        
        // Pastikan user hanya bisa melihat pengajuan sendiri (kecuali admin)
        if (Auth::user()->role !== 'admin' && $submission->user_id !== Auth::id()) {
            abort(403);
        }
        
        // Check if request expects JSON (AJAX request)
        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'id' => $submission->id,
                'type' => $submission->type,
                'start_date' => $submission->start_date ? \Carbon\Carbon::parse($submission->start_date)->format('d M Y') : '-',
                'end_date' => $submission->end_date ? \Carbon\Carbon::parse($submission->end_date)->format('d M Y') : '-',
                'reason' => $submission->reason,
                'description' => $submission->description,
                'status' => $submission->status,
                'admin_note' => $submission->admin_note,
                'rejection_reason' => $submission->rejection_reason,
                'created_at' => $submission->created_at->format('d M Y H:i'),
                'processed_at' => $submission->processed_at ? $submission->processed_at->format('d M Y H:i') : null
            ]);
        }
        
        return view('submission.show', compact('submission'));
    }

    public function edit($id)
    {
        $submission = Submission::findOrFail($id);
        
        // Pastikan user hanya bisa edit pengajuan sendiri dan status masih pending
        if ($submission->user_id !== Auth::id() || $submission->status !== 'pending') {
            abort(403);
        }
        
        return view('submission.edit', compact('submission'));
    }

    public function update(Request $request, $id)
    {
        $submission = Submission::findOrFail($id);
        
        // Pastikan user hanya bisa update pengajuan sendiri dan status masih pending
        if ($submission->user_id !== Auth::id() || $submission->status !== 'pending') {
            abort(403);
        }

        $request->validate([
            'type' => 'required|in:izin,sakit,cuti',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        $data = [
            'type' => $request->type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason
        ];

        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($submission->file_path) {
                Storage::disk('public')->delete($submission->file_path);
            }
            $data['file_path'] = $request->file('file')->store('submissions', 'public');
        }

        $submission->update($data);

        return redirect()->route('submission.index')->with('success', 'Pengajuan berhasil diperbarui!');
    }

public function destroy($id)
{
    $submission = Submission::findOrFail($id);

    // User hanya boleh hapus miliknya sendiri
    if ($submission->user_id !== Auth::id()) {
        abort(403);
    }

    if ($submission->file_path) {
        Storage::disk('public')->delete($submission->file_path);
    }

    $submission->delete();

    return redirect()->route('submission.index')->with('success', 'Pengajuan berhasil dihapus!');
}

// ================= ADMIN =================

public function adminDestroy($id)
{
    $submission = Submission::findOrFail($id);

    if ($submission->file_path) {
        Storage::disk('public')->delete($submission->file_path);
    }

    $submission->delete();

    return redirect()->route('admin.submissions.index')->with('success', 'Pengajuan berhasil dihapus!');
}

    // ========== ADMIN METHODS ==========
    
    public function adminIndex(Request $request)
    {
        $query = Submission::with('user')->latest();
        
        // Filter berdasarkan status jika ada
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan type jika ada
        if ($request->has('type') && $request->type !== '') {
            $query->where('type', $request->type);
        }
        
        $submissions = $query->paginate(15);
        
        return view('admin.submissions.index', compact('submissions'));
    }

   public function updateStatus(Request $request, Submission $submission)
{
    \Log::info('UpdateStatus called', [
        'submission_id' => $submission->id,
        'request_data' => $request->all(),
        'is_ajax' => $request->ajax(),
        'wants_json' => $request->wantsJson()
    ]);
    
    $request->validate([
        'status' => 'required|in:disetujui,ditolak',
        'admin_note' => 'nullable|string|max:1000',
        'rejection_reason' => 'nullable|string|max:1000'
    ]);

    // Mapping status input (Indonesia) ke status DB (English)
    $mapStatus = [
        'disetujui' => 'approved',
        'ditolak'   => 'rejected',
    ];

    $submission->update([
        'status' => $mapStatus[$request->status], // ✅ simpan sesuai enum DB
        'admin_note' => $request->admin_note,
        'rejection_reason' => $request->rejection_reason,
        'processed_at' => now(),
        'processed_by' => Auth::id()
    ]);

    // Response kalau request AJAX / JSON
    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Status pengajuan berhasil diperbarui!',
            'submission' => [
                'id' => $submission->id,
                'status' => $submission->status,
                'processed_at' => $submission->processed_at->toISOString()
            ]
        ]);
    }

    // Response kalau request biasa (redirect)
    return back()->with('success', 'Status pengajuan berhasil diperbarui!');
}


    public function downloadFile($id)
    {
        $submission = Submission::findOrFail($id);
        
        if (!$submission->file_path || !Storage::disk('public')->exists($submission->file_path)) {
            abort(404, 'File tidak ditemukan');
        }
        
        return Storage::disk('public')->download($submission->file_path);
    }

    /**
     * Show user's submission history
     */
    public function userHistory()
    {
        $user = Auth::user();
        $submissions = $user->submissions()->latest()->get();
        
        return view('user.submissions.index', compact('submissions'));
    }
    public function riwayat()
{
    $submissions = \App\Models\Submission::where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('submissions.riwayat', compact('submissions'));
}

    
}