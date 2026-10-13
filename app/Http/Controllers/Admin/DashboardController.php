<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassificationHistory;
use App\Models\Disease;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'total_petani' => User::where('role', 'petani')->count(),
            'petani_aktif' => User::where('role', 'petani')->where('is_active', true)->count(),
            'total_klasifikasi' => ClassificationHistory::count(),
            'klasifikasi_hari_ini' => ClassificationHistory::whereDate('classified_at', today())->count(),
        ];

        // Jumlah klasifikasi per hasil, mis. ['Healthy' => 12, 'Anthracnose' => 3]
        $jumlahPerHasil = ClassificationHistory::select('result', DB::raw('COUNT(*) as total'))
            ->groupBy('result')
            ->pluck('total', 'result');

        // Tampilkan semua penyakit di tabel diseases, termasuk yang jumlahnya masih 0
        $perPenyakit = Disease::orderBy('name')->pluck('name')->map(fn ($nama) => [
            'nama' => $nama,
            'total' => (int) ($jumlahPerHasil[$nama] ?? 0),
        ]);

        $terbaru = ClassificationHistory::with('user')
            ->orderByDesc('classified_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'perPenyakit', 'terbaru'));
    }
}