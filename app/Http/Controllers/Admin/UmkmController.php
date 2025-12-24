<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $query = Umkm::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_usaha', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $umkms = $query->latest()->paginate(10);

        return view('admin.umkm.index', compact('umkms'));
    }

    public function create()
    {
        $owners = User::where('role', 'umkm_owner')
            ->doesntHave('umkm')
            ->get();

        return view('admin.umkm.create', compact('owners'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        $validated['slug'] = Str::slug($validated['nama_usaha']);
        
        // Ensure unique slug
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Umkm::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter++;
        }

        Umkm::create($validated);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'UMKM berhasil ditambahkan.');
    }

    public function show(Umkm $umkm)
    {
        $umkm->load(['user', 'products.categories', 'products.images']);
        
        return view('admin.umkm.show', compact('umkm'));
    }

    public function edit(Umkm $umkm)
    {
        $owners = User::where('role', 'umkm_owner')
            ->where(function($q) use ($umkm) {
                $q->doesntHave('umkm')
                  ->orWhere('id', $umkm->user_id);
            })
            ->get();

        return view('admin.umkm.edit', compact('umkm', 'owners'));
    }

    public function update(Request $request, Umkm $umkm)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($umkm->logo) {
                Storage::disk('public')->delete($umkm->logo);
            }
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        // Update slug if name changed
        if ($validated['nama_usaha'] !== $umkm->nama_usaha) {
            $validated['slug'] = Str::slug($validated['nama_usaha']);
            $originalSlug = $validated['slug'];
            $counter = 1;
            while (Umkm::where('slug', $validated['slug'])->where('id', '!=', $umkm->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter++;
            }
        }

        $validated['is_active'] = $request->has('is_active');

        $umkm->update($validated);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm)
    {
        // Delete logo
        if ($umkm->logo) {
            Storage::disk('public')->delete($umkm->logo);
        }

        // Delete all product images
        foreach ($umkm->products as $product) {
            foreach ($product->images as $image) {
                Storage::disk('public')->delete($image->path);
            }
        }

        $umkm->delete();

        return redirect()->route('admin.umkm.index')
            ->with('success', 'UMKM berhasil dihapus.');
    }
}
