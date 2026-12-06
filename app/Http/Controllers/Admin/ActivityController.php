<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Services\TourImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function __construct(
        private readonly TourImageService $imageService
    ) {}

    public function index(Request $request): View
    {
        $query = Activity::withCount([
            'tours',
            'tours as published_tours_count' => fn ($q) => $q->published(),
        ]);

        if ($search = trim((string) $request->input('search'))) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        }

        $activities = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.tours.activities.index', compact('activities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug'));
        $request->merge(['slug' => $rawSlug !== '' ? Str::slug($rawSlug) : null]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:activities,name'],
            'slug' => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:activities,slug'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : Activity::generateUniqueSlug($validated['name']);

        $imagePath = $request->hasFile('image')
            ? $this->imageService->store($request->file('image'), 'tours/activities')
            : null;

        $activity = Activity::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.tour-activities.index')
            ->with('success', "Activity '{$activity->name}' added successfully.");
    }

    public function edit(Activity $activity): View
    {
        $activity->loadCount('tours');

        return view('admin.tours.activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $rawSlug = trim((string) $request->input('slug'));
        $request->merge(['slug' => $rawSlug !== '' ? Str::slug($rawSlug) : null]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('activities', 'name')->ignore($activity->id)],
            'slug' => ['nullable', 'string', 'max:140', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('activities', 'slug')->ignore($activity->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
        ]);

        $slug = !empty($validated['slug'])
            ? $validated['slug']
            : Activity::generateUniqueSlug($validated['name'], $activity->id);

        $imagePath = $activity->image;
        if ($request->boolean('remove_image') && !$request->hasFile('image')) {
            $this->imageService->delete($activity->image);
            $imagePath = null;
        }
        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->replace($request->file('image'), $activity->image, 'tours/activities');
        }

        $activity->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.tour-activities.index')
            ->with('success', "Activity '{$activity->name}' updated successfully.");
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $name = $activity->name;
        $this->imageService->delete($activity->image);
        $activity->delete();

        return redirect()->route('admin.tour-activities.index')
            ->with('success', "Activity '{$name}' deleted successfully.");
    }
}
