<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UmkmController extends Controller
{
    public function index()
    {
        $umkm = auth()->user()->umkm;
        
        if (!$umkm) {
            return redirect()->route('owner.umkm.create');
        }

        $umkm->load('products');
        
        return view('owner.umkm.show', compact('umkm'));
    }

    public function create()
    {
        $user = auth()->user();
        
        if ($user->umkm) {
            return redirect()->route('owner.umkm.index')
                ->with('info', 'Anda sudah memiliki UMKM terdaftar.');
        }

        return view('owner.umkm.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->umkm) {
            return redirect()->route('owner.umkm.index')
                ->with('error', 'Anda sudah memiliki UMKM terdaftar.');
        }

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('umkm/logos', 'public');
        }

        $validated['slug'] = Str::slug($validated['nama_usaha']);
        $validated['user_id'] = $user->id;
        $validated['is_active'] = true;
        
        // Ensure unique slug
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (\App\Models\Umkm::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter++;
        }

        \App\Models\Umkm::create($validated);

        return redirect()->route('owner.umkm.index')
            ->with('success', 'UMKM berhasil didaftarkan.');
    }

    public function edit()
    {
        $umkm = auth()->user()->umkm;
        
        if (!$umkm) {
            return redirect()->route('owner.umkm.create');
        }

        return view('owner.umkm.edit', compact('umkm'));
    }

    public function update(Request $request)
    {
        $umkm = auth()->user()->umkm;
        
        if (!$umkm) {
            return redirect()->route('owner.umkm.create');
        }

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'deskripsi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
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
            while (\App\Models\Umkm::where('slug', $validated['slug'])->where('id', '!=', $umkm->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $counter++;
            }
        }

        $umkm->update($validated);

        return redirect()->route('owner.umkm.index')
            ->with('success', 'UMKM berhasil diperbarui.');
    }
}
