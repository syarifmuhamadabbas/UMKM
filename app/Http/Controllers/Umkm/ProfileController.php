<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function edit()
    {
        $umkm = auth()->user()->umkm;
        return view('umkm.profile.edit', compact('umkm'));
    }

    public function create()
    {
        if (auth()->user()->umkm) {
            return redirect()->route('umkm.profile.edit');
        }
        return view('umkm.profile.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->umkm) {
            return redirect()->route('umkm.profile.edit');
        }

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($validated['nama_usaha']);
        $validated['is_active'] = true;

        Umkm::create($validated);

        return redirect()->route('umkm.dashboard')
            ->with('success', 'Profil UMKM berhasil dibuat!');
    }

    public function update(Request $request)
    {
        $umkm = auth()->user()->umkm;

        if (!$umkm) {
            return redirect()->route('umkm.profile.create');
        }

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($umkm->logo) {
                Storage::disk('public')->delete($umkm->logo);
            }
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        $umkm->update($validated);

        return redirect()->route('umkm.dashboard')
            ->with('success', 'Profil UMKM berhasil diperbarui!');
    }
}
