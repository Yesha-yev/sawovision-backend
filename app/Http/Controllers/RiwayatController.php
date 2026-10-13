<?php

namespace App\Http\Controllers;

use App\Models\ClassificationHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(): View
    {
        $histories = ClassificationHistory::where('user_id', auth()->id())
            ->orderByDesc('classified_at')
            ->orderByDesc('id')
            ->paginate(9);

        return view('riwayat.index', compact('histories'));
    }

    public function destroy(ClassificationHistory $classificationHistory): RedirectResponse
    {
        // Petani hanya boleh menghapus riwayatnya sendiri
        abort_unless($classificationHistory->user_id === auth()->id(), 403);

        // Hapus file fotonya juga supaya storage tidak menumpuk
        Storage::disk('public')->delete($classificationHistory->image_path);
        $classificationHistory->delete();

        return redirect()->route('riwayat.index')->with('success', 'Riwayat klasifikasi berhasil dihapus.');
    }
}