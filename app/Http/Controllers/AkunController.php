<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AkunController extends Controller
{
    public function show(): View
    {
        $user = auth()->user();

        $total = $user->classificationHistories()->count();
        $terakhir = $user->classificationHistories()
            ->orderByDesc('classified_at')
            ->orderByDesc('id')
            ->first();

        return view('akun.show', compact('user', 'total', 'terakhir'));
    }
}