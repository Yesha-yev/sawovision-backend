<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PetaniController extends Controller
{
    public function index(): View
    {
        $petani = User::where('role', 'petani')
            ->withCount('classificationHistories')
            ->orderBy('name')
            ->get();

        return view('admin.petani.index', compact('petani'));
    }

    public function create(): View
    {
        return view('admin.petani.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'alpha_dash:ascii', 'unique:users,username'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'role' => 'petani',
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.petani.index')
            ->with('success', "Akun {$data['username']} berhasil dibuat.");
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