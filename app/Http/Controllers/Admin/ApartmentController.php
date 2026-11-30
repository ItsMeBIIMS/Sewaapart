<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use App\Models\ApartmentImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ApartmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Apartment::with('primaryImage');

        $status = $request->input('status');
        if ($request->filled('status') && in_array($status, ['available', 'rented', 'maintenance', 'observation'])) {
            $query->where('status', $status);
        }

        $type = $request->input('type');
        if ($request->filled('type') && in_array($type, ['studio', '1BR', '2BR', '3BR'])) {
            $query->where('type', $type);
        }

        $search = $request->input('search');
        if ($request->filled('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $apartments = $query->latest()->paginate(10)->withQueryString();

        $statusCounts = [
            'all' => Apartment::count(),
            'available' => Apartment::where('status', 'available')->count(),
            'observation' => Apartment::where('status', 'observation')->count(),
            'rented' => Apartment::where('status', 'rented')->count(),
            'maintenance' => Apartment::where('status', 'maintenance')->count(),
        ];

        return view('admin.apartments.index', compact('apartments', 'statusCounts', 'status', 'type', 'search'));
    }

    public function create(): View
    {
        return view('admin.apartments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'type' => ['required', 'in:studio,1BR,2BR,3BR'],
            'status' => ['required', 'in:available,rented,maintenance,observation'],
            'floor' => ['required', 'integer', 'min:1'],
            'area_sqm' => ['required', 'numeric', 'min:1'],
            'address' => ['required', 'string', 'max:500'],
            'facilities' => ['nullable', 'array'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp,gif', 'max:2048'],
        ], [
            'images.*.image' => 'File yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus berupa jpeg, png, jpg, webp, atau gif.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 2MB.',
        ]);

        $validated['facilities'] = $request->input('facilities', []);

        $apartment = Apartment::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('apartments', 'public');
                ApartmentImage::create([
                    'apartment_id' => $apartment->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->route('admin.apartments.index')
            ->with('success', 'Apartemen berhasil ditambahkan!');
    }

    public function show(Apartment $apartment): View
    {
        $apartment->load('images', 'bookings');

        return view('admin.apartments.show', compact('apartment'));
    }

    public function edit(Apartment $apartment): View
    {
        $apartment->load('images');

        return view('admin.apartments.edit', compact('apartment'));
    }

    public function update(Request $request, Apartment $apartment): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'type' => ['required', 'in:studio,1BR,2BR,3BR'],
            'status' => ['required', 'in:available,rented,maintenance,observation'],
            'floor' => ['required', 'integer', 'min:1'],
            'area_sqm' => ['required', 'numeric', 'min:1'],
            'address' => ['required', 'string', 'max:500'],
            'facilities' => ['nullable', 'array'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp,gif', 'max:2048'],
        ], [
            'images.*.image' => 'File yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus berupa jpeg, png, jpg, webp, atau gif.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 2MB.',
        ]);

        $validated['facilities'] = $request->input('facilities', []);

        $apartment->update($validated);

        if ($request->hasFile('images')) {
            $hasExistingImages = $apartment->images()->exists();
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('apartments', 'public');
                ApartmentImage::create([
                    'apartment_id' => $apartment->id,
                    'image_path' => $path,
                    'is_primary' => ! $hasExistingImages && $index === 0,
                ]);
            }
        }

        return redirect()->route('admin.apartments.index')
            ->with('success', 'Apartemen berhasil diperbarui!');
    }

    public function destroyImage(Apartment $apartment, ApartmentImage $image): RedirectResponse
    {
        if ($image->apartment_id !== $apartment->id) {
            abort(404);
        }

        $wasPrimary = $image->is_primary;
        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        if ($wasPrimary) {
            $nextImage = $apartment->images()->first();
            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Foto apartemen berhasil dihapus!');
    }

    public function destroy(Apartment $apartment): RedirectResponse
    {
        // (2) Soft Delete: hapus pemesanan 'pending', pertahankan riwayat 'approved'/'rejected'
        $apartment->bookings()->where('status', 'pending')->delete();

        // Soft delete apartemen (data tetap ada di database, hanya disembunyikan)
        $apartment->delete();

        return redirect()->route('admin.apartments.index')
            ->with('success', 'Apartemen berhasil dihapus! Riwayat pemesanan yang sudah selesai tetap tersimpan.');
    }

    public function updateStatus(Request $request, Apartment $apartment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:available,rented,maintenance,observation'],
        ]);

        $apartment->update($validated);

        return back()->with('success', 'Status apartemen berhasil diperbarui!');
    }
}
