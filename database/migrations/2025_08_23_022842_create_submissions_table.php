<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['izin', 'sakit', 'cuti']);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->text('reason')->nullable();
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            $table->text('admin_note')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
    public function updateStatus(Request $request, Submission $submission)
{
    $request->validate([
        'status' => 'required|in:disetujui,ditolak',
        'admin_note' => 'nullable|string|max:1000'
    ]);

    // Mapping status agar sesuai enum di database
    $mapStatus = [
        'disetujui' => 'approved',
        'ditolak'   => 'rejected',
    ];

    $submission->update([
        'status' => $mapStatus[$request->status],
        'admin_note' => $request->admin_note,
        'processed_at' => now(),
        'processed_by' => Auth::id()
    ]);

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

    return back()->with('success', 'Status pengajuan berhasil diperbarui!');
}

};
