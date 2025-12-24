<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $query = Umkm::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhere('kontak', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $umkms = $query->latest()->paginate(10)->withQueryString();

        return view('admin.umkm.index', compact('umkms'));
    }

    public function create()
    {
        $users = User::where('role', User::ROLE_UMKM_OWNER)
            ->whereDoesntHave('umkm')
            ->get();

        return view('admin.umkm.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'new_user_name' => 'required_without:user_id|nullable|string|max:255',
            'new_user_email' => 'required_without:user_id|nullable|email|unique:users,email',
            'new_user_password' => 'required_without:user_id|nullable|string|min:8',
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        // Create new user if needed
        if (!$request->filled('user_id') && $request->filled('new_user_email')) {
            $user = User::create([
                'name' => $validated['new_user_name'],
                'email' => $validated['new_user_email'],
                'password' => Hash::make($validated['new_user_password']),
                'role' => User::ROLE_UMKM_OWNER,
            ]);
            $validated['user_id'] = $user->id;
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        $validated['slug'] = Str::slug($validated['nama_usaha']);
        $validated['is_active'] = $request->boolean('is_active', true);

        Umkm::create($validated);

        return redirect()->route('admin.umkms.index')
            ->with('success', 'UMKM berhasil ditambahkan!');
    }

    public function show(Umkm $umkm)
    {
        $umkm->load(['user', 'products.images', 'products.categories']);
        return view('admin.umkm.show', compact('umkm'));
    }

    public function edit(Umkm $umkm)
    {
        return view('admin.umkm.edit', compact('umkm'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($umkm->logo) {
                Storage::disk('public')->delete($umkm->logo);
            }
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        $umkm->update($validated);

        return redirect()->route('admin.umkms.index')
            ->with('success', 'UMKM berhasil diperbarui!');
    }

    public function destroy(Umkm $umkm)
    {
        // Delete logo
        if ($umkm->logo) {
            Storage::disk('public')->delete($umkm->logo);
        }

        $umkm->delete();

        return redirect()->route('admin.umkms.index')
            ->with('success', 'UMKM berhasil dihapus!');
    }
}
