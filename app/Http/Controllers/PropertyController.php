<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PropertyController extends Controller
{
    public function index(): View
    {
        $properties = Property::query()->latest()->paginate(8);

        return view('dashboard.properties.index', compact('properties'));
    }

    public function create(): View
    {
        return view('dashboard.properties.create', ['property' => new Property()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request, true);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['cover_image'] = $request->file('cover_image')->store('properties', 'public');
        $request->user()->properties()->create($data);

        return redirect()->route('dashboard.properties.index')
            ->with('status', 'Properti berhasil ditambahkan dan masuk ke koleksi jika dipublikasikan.');
    }

    public function edit(Property $property): View
    {
        return view('dashboard.properties.edit', compact('property'));
    }

    public function update(Request $request, Property $property): RedirectResponse
    {
        $data = $this->validatedData($request, false);
        $data['slug'] = $this->uniqueSlug($data['title'], $property->id);
        $oldCover = $property->cover_image;
        $hasNewCover = $request->hasFile('cover_image');

        if ($hasNewCover) {
            $data['cover_image'] = $request->file('cover_image')->store('properties', 'public');
        } else {
            unset($data['cover_image']);
        }

        $property->update($data);

        if ($hasNewCover) {
            $this->deleteUploadedCover($oldCover);
        }

        return redirect()->route('dashboard.properties.index')
            ->with('status', 'Perubahan properti berhasil disimpan.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        $cover = $property->cover_image;
        $property->delete();
        $this->deleteUploadedCover($cover);

        return redirect()->route('dashboard.properties.index')
            ->with('status', 'Properti berhasil dihapus.');
    }

    private function validatedData(Request $request, bool $coverRequired): array
    {
        $coverRules = $coverRequired
            ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']
            : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];

        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'location' => ['required', 'string', 'max:120'],
            'price' => ['required', 'integer', 'min:1', 'max:999999999999'],
            'bedrooms' => ['required', 'integer', 'min:0', 'max:30'],
            'bathrooms' => ['required', 'integer', 'min:0', 'max:30'],
            'area_sqm' => ['required', 'integer', 'min:1', 'max:100000'],
            'excerpt' => ['nullable', 'string', 'max:180'],
            'cover_image' => $coverRules,
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'status' => ['required', 'in:draft,published'],
            'is_featured' => ['required', 'boolean'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }

    private function deleteUploadedCover(?string $path): void
    {
        if ($path && str_starts_with($path, 'properties/')) {
            Storage::disk('public')->delete($path);
        }
    }

    private function uniqueSlug(string $title, ?int $exceptId = null): string
    {
        $base = Str::slug($title) ?: 'penthouse';
        $slug = $base;
        $suffix = 2;

        while (Property::query()
            ->where('slug', $slug)
            ->when($exceptId, fn ($query) => $query->where('id', '!=', $exceptId))
            ->exists()) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }
}