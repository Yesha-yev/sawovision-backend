<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PetaniController extends Controller
{
    //
    public function index(): View
    {
        $petani = User::where('role', 'petani')
            ->withCount('classificationHistories')
            ->orderBy('name')
            ->get();

        return view('admin.petani.index', compact('petani'));
    }

    public function updatePassword(Request $request, User $petani): RedirectResponse
    {
        $request->validate(['password' => ['required', 'confirmed', 'min:8']]);

        $petani->update(['password' => Hash::make($request->password)]);

        return back()->with('success', "Password {$petani->username} berhasil diubah.");
    }


    public function toggleActive(User $petani): RedirectResponse
    {
        $petani->update(['is_active' => ! $petani->is_active]);
        $status = $petani->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun {$petani->username} berhasil {$status}.");
    }
}
