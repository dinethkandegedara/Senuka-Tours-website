<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Services\TourImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DestinationController extends Controller
{
    public function __construct(
        private readonly TourImageService $imageService
    ) {}

    public function index(Request $request): View
    {
        $query = Destination::withCount([
            'tours',
            'tours as published_tours_count' => fn ($q) => $q->published(),
        ]);

        if ($search = trim((string) $request->input('search'))) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        }

        $destinations = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.tours.destinations.index', compact('destinations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug'));
        $request->merge(['slug' => $rawSlug !== '' ? Str::slug($rawSlug) : null]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:destinations,name'],
            'slug' => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:destinations,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : Destination::generateUniqueSlug($validated['name']);

        $imagePath = $request->hasFile('image')
            ? $this->imageService->store($request->file('image'), 'tours/destinations')
            : null;

        $destination = Destination::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.tour-destinations.index')
            ->with('success', "Destination '{$destination->name}' added successfully.");
    }

    public function edit(Destination $destination): View
    {
        $destination->loadCount('tours');

        return view('admin.tours.destinations.edit', compact('destination'));
    }

    public function update(Request $request, Destination $destination): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug'));
        $request->merge(['slug' => $rawSlug !== '' ? Str::slug($rawSlug) : null]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('destinations', 'name')->ignore($destination->id)],
            'slug' => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('destinations', 'slug')->ignore($destination->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : Destination::generateUniqueSlug($validated['name'], $destination->id);

        $imagePath = $destination->image;
        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            $this->imageService->delete($destination->image);
            $imagePath = null;
        }
        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->replace($request->file('image'), $destination->image, 'tours/destinations');
        }

        $destination->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.tour-destinations.index')
            ->with('success', "Destination '{$destination->name}' updated successfully.");
    }

    public function destroy(Destination $destination): RedirectResponse
    {
        $name = $destination->name;
        $this->imageService->delete($destination->image);
        $destination->delete();

        return redirect()->route('admin.tour-destinations.index')
            ->with('success', "Destination '{$name}' deleted successfully.");
    }
}
