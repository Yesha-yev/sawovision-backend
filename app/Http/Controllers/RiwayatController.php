<?php

namespace App\Http\Controllers;

use App\Models\ClassificationHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RiwayatController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $histories = ClassificationHistory::where('user_id', auth()->id())
            ->when($search !== '', function ($query) use ($search) {
                $query->where('result', 'like', "%{$search}%");
            })
            ->orderByDesc('classified_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('riwayat.index', compact('histories', 'search'));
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
