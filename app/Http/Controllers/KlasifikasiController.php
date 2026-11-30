<?php

namespace App\Http\Controllers;

use App\Models\ClassificationHistory;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KlasifikasiController extends Controller
{
    // Nama kelas ini harus sama persis dengan CLASS_NAMES di cnn_service/app.py
    private const LABEL_BUKAN_SAWO = 'Bukan Sawo';
    private const LABEL_SEHAT = 'Healthy';

    public function create(): View
    {
        return view('klasifikasi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:15360',
        ]);

        // 1. Simpan foto ke storage/app/public/uploads
        $path = $request->file('gambar')->store('uploads', 'public');

        // 2. Kirim foto ke service CNN (Flask)
        try {
            $response = Http::timeout(30)
                ->attach('gambar', Storage::disk('public')->get($path), basename($path))
                ->post(rtrim(config('services.cnn.url'), '/').'/predict');
        } catch (ConnectionException $e) {
            // Flask mati / tidak terjangkau / timeout: foto dibuang supaya tidak jadi file yatim
            Storage::disk('public')->delete($path);
            Log::error('Service CNN tidak terjangkau: '.$e->getMessage());

            return back()->withErrors([
                'gambar' => 'Layanan klasifikasi sedang tidak aktif. Coba lagi beberapa saat atau hubungi admin.',
            ]);
        }

        $result = $response->json('result');
        $confidence = $response->json('confidence');

        if (! $response->successful() || ! is_string($result) || ! is_numeric($confidence)) {
            Storage::disk('public')->delete($path);
            Log::error('Balasan service CNN tidak valid', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return back()->withErrors([
                'gambar' => 'Gagal memproses gambar. Pastikan foto jelas, lalu coba lagi.',
            ]);
        }

        // 3. Foto bukan buah sawo: tolak sebelum menyentuh database
        if ($result === self::LABEL_BUKAN_SAWO) {
            Storage::disk('public')->delete($path);

            return back()->withErrors([
                'gambar' => 'Foto ini tidak terdeteksi sebagai buah sawo. Pastikan yang difoto adalah buah sawo, lalu coba lagi.',
            ]);
        }

        // 4. Keyakinan model terlalu rendah: tolak
        $minYakin = (float) config('services.cnn.min_confidence', 70);
        if ((float) $confidence < $minYakin) {
            Storage::disk('public')->delete($path);

            return back()->withErrors([
                'gambar' => 'Sistem kurang yakin dengan foto ini. Foto ulang dari dekat dengan cahaya cukup dan latar polos.',
            ]);
        }

        // 5. Healthy butuh keyakinan lebih tinggi, karena penyakit yang terbaca sehat itu merugikan
        $minYakinSehat = (float) config('services.cnn.min_confidence_healthy', 90);
        if ($result === self::LABEL_SEHAT && (float) $confidence < $minYakinSehat) {
            Storage::disk('public')->delete($path);

            return back()->withErrors([
                'gambar' => 'Buah ini belum bisa dipastikan sehat, ada kemungkinan penyakit. Foto ulang dari dekat dengan cahaya cukup, atau konsultasikan ke penyuluh pertanian.',
            ]);
        }

        // 6. Simpan hasil klasifikasi ke database
        $history = ClassificationHistory::create([
            'user_id' => auth()->id(),
            'result' => $result,
            'image_path' => $path,
            'confidence' => round((float) $confidence, 2),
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
