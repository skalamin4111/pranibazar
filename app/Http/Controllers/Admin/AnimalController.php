<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnimalController extends Controller
{
    public function index(Request $request)
    {
        $query = Animal::with(['user', 'category', 'location', 'primaryImage']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $animals = $query->latest()->paginate(20);

        return view('admin.animals.index', compact('animals'));
    }

    public function show(Animal $animal)
    {
        $animal->load(['user', 'category', 'location', 'images', 'reports.user']);
        return view('admin.animals.show', compact('animal'));
    }

    public function edit(Animal $animal)
    {
        $animal->load(['images', 'category', 'location']);
        $categories = \App\Models\Category::all();
        $locations = \App\Models\Location::orderBy('union_name')->get();
        return view('admin.animals.edit', compact('animal', 'categories', 'locations'));
    }

    public function update(Request $request, Animal $animal)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'breed' => 'nullable|string|max:100',
            'age' => 'nullable|numeric|min:0',
            'age_unit' => 'nullable|in:year,month',
            'weight_kg' => 'nullable|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'location_id' => 'nullable|exists:locations,id',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:2000',
            'size' => 'nullable|string|max:50',
            'body_color' => 'nullable|string|max:50',
            'health_condition' => 'nullable|string|max:255',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $animal->update($data);

        return redirect()->route('admin.animals.show', $animal)->with('success', 'Listing updated successfully.');
    }

    public function approve(Animal $animal)
    {
        $animal->update(['status' => 'approved']);
        return back()->with('success', "Listing '{$animal->title}' approved.");
    }

    public function reject(Animal $animal)
    {
        $animal->update(['status' => 'rejected']);
        return back()->with('success', "Listing '{$animal->title}' rejected.");
    }

    public function destroy(Animal $animal)
    {
        foreach ($animal->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }
        $animal->delete();
        return back()->with('success', 'Listing deleted.');
    }
}
