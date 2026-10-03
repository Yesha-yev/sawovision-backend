<?php

namespace App\Http\Controllers;

use App\Models\ClassificationHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class KlasifikasiController extends Controller
{
    public function create(): View
    {
        return view('klasifikasi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:15360',
        ]);

        $path = $request->file('gambar')->store('uploads', 'public');
        $fullPath = storage_path('app/public/'.$path);

        $response = Http::timeout(30)->attach(
            'gambar', file_get_contents($fullPath), basename($fullPath)
        )->post(config('services.cnn.url').'/predict');

        if (! $response->successful()) {
            return back()->withErrors([
                'gambar' => 'Gagal menghubungi service klasifikasi CNN. Pastikan service Python sedang berjalan.',
            ]);
        }

        $data = $response->json();

        $history = ClassificationHistory::create([
            'user_id' => auth()->id(),
            'result' => $data['result'],
            'image_path' => $path,
            'confidence' => $data['confidence'],
            'classified_at' => now(),
        ]);

        return redirect()->route('klasifikasi.show', $history);
    }

    public function show(ClassificationHistory $classificationHistory): View
    {
        abort_unless($classificationHistory->user_id === auth()->id(), 403);

        $classificationHistory->load('disease.recommendations');

        return view('klasifikasi.result', [
            'history' => $classificationHistory,
        ]);
    }
}
