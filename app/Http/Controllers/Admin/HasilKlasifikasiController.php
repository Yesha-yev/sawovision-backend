<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassificationHistory;
use App\Models\Disease;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HasilKlasifikasiController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'hasil' => ['nullable', 'string', 'max:50'],
        ]);

        $histories = ClassificationHistory::with('user')
            ->when($data['q'] ?? null, function ($query, $q) {
                $query->whereHas('user', function ($user) use ($q) {
                    $user->where('name', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%");
                });
            })
            ->when($data['hasil'] ?? null, fn ($query, $hasil) => $query->where('result', $hasil))
            ->orderByDesc('classified_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $daftarHasil = Disease::orderBy('name')->pluck('name');

        return view('admin.hasil.index', compact('histories', 'daftarHasil'));
    }
}