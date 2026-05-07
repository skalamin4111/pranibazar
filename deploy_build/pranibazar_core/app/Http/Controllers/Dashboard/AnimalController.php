<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\AnimalImage;
use App\Models\Category;
use App\Models\Farmer;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class AnimalController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $query = ($user->isFieldOfficer() || $user->isAdmin()) 
            ? Animal::query() 
            : $user->animals();

        $animals = $query->with(['category', 'location', 'primaryImage', 'user'])
            ->latest()
            ->paginate(10);

        return view('dashboard.animals.index', compact('animals'));
    }

    public function create(Request $request)
    {
        $categories = Category::where('is_active', true)->get();
        $locations  = Location::orderBy('union_name')->orderBy('ward')->get();
        
        $farmers = [];
        if (auth()->user()->isFieldOfficer() || auth()->user()->isAdmin()) {
            $farmers = Farmer::orderBy('name')->get();
        }
        $selectedFarmerId = $request->query('farmer_id');

        return view('dashboard.animals.create', compact('categories', 'locations', 'farmers', 'selectedFarmerId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'breed'       => 'nullable|string|max:100',
            'age_years'   => 'nullable|integer|min:0|max:50',
            'age_months'  => 'nullable|integer|min:0|max:11',
            'weight_kg'   => 'nullable|numeric|min:0',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string|max:2000',
            'phone'       => 'required|string|max:20',
            'whatsapp'    => 'nullable|string|max:20',
            'images'      => 'required|array|min:1|max:8',
            'images.*'    => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
            'size'             => 'nullable|string|max:50',
            'body_color'       => 'nullable|string|max:50',
            'health_condition' => 'nullable|string|max:100',
            'farmer_id'        => 'nullable|exists:farmers,id',
        ]);

        $user = auth()->user();
        $data['user_id'] = $user->id;
        $data['status']  = ($user->isFieldOfficer() || $user->isAdmin()) ? 'approved' : 'pending';
        $data['age_years']  = $data['age_years'] ?? 0;
        $data['age_months'] = $data['age_months'] ?? 0;
        unset($data['images']);

        if (!empty($data['farmer_id'])) {
            $farmer = Farmer::find($data['farmer_id']);
            $category = Category::find($data['category_id']);
            $catLetter = strtoupper(substr($category->name, 0, 1));
            
            $serial = Animal::where('farmer_id', $farmer->id)->where('category_id', $category->id)->count() + 1;
            $unique_id = $farmer->unique_id . $catLetter . $serial;
            
            while (Animal::where('unique_id', $unique_id)->exists()) {
                $serial++;
                $unique_id = $farmer->unique_id . $catLetter . $serial;
            }
            $data['unique_id'] = $unique_id;
        }

        $animal = Animal::create($data);

        $this->uploadImages($request, $animal);

        $message = 'Listing submitted for approval!';
        if (isset($data['unique_id'])) {
            $message .= ' Unique ID is: ' . $data['unique_id'];
        }

        return redirect()->route('dashboard.animals.index')
            ->with('success', $message);
    }

    public function edit(Animal $animal)
    {
        $this->authorize('update', $animal);
        $categories = Category::where('is_active', true)->get();
        $locations  = Location::orderBy('union_name')->orderBy('ward')->get();
        $animal->load('images');

        $farmers = [];
        if (auth()->user()->isFieldOfficer() || auth()->user()->isAdmin()) {
            $farmers = Farmer::orderBy('name')->get();
        }

        return view('dashboard.animals.edit', compact('animal', 'categories', 'locations', 'farmers'));
    }

    public function update(Request $request, Animal $animal)
    {
        $this->authorize('update', $animal);

        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'breed'       => 'nullable|string|max:100',
            'age_years'   => 'nullable|integer|min:0|max:50',
            'age_months'  => 'nullable|integer|min:0|max:11',
            'weight_kg'   => 'nullable|numeric|min:0',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string|max:2000',
            'phone'       => 'required|string|max:20',
            'whatsapp'    => 'nullable|string|max:20',
            'images'      => 'nullable|array|max:8',
            'images.*'    => 'image|mimes:jpeg,jpg,png,webp|max:5120',
            'size'             => 'nullable|string|max:50',
            'body_color'       => 'nullable|string|max:50',
            'health_condition' => 'nullable|string|max:100',
            'farmer_id'        => 'nullable|exists:farmers,id',
        ]);

        $data['age_years']  = $data['age_years'] ?? 0;
        $data['age_months'] = $data['age_months'] ?? 0;
        // Reset to pending on edit if not already approved
        if ($animal->status === 'rejected') {
            $data['status'] = 'pending';
        }
        if (!empty($data['farmer_id']) && empty($animal->unique_id)) {
            $farmer = Farmer::find($data['farmer_id']);
            $category = Category::find($data['category_id']);
            $catLetter = strtoupper(substr($category->name, 0, 1));
            
            $serial = Animal::where('farmer_id', $farmer->id)->where('category_id', $category->id)->count() + 1;
            $unique_id = $farmer->unique_id . $catLetter . $serial;
            
            while (Animal::where('unique_id', $unique_id)->exists()) {
                $serial++;
                $unique_id = $farmer->unique_id . $catLetter . $serial;
            }
            $data['unique_id'] = $unique_id;
        }

        unset($data['images']);

        $animal->update($data);

        if ($request->hasFile('images')) {
            $this->uploadImages($request, $animal);
        }

        return redirect()->route('dashboard.animals.index')
            ->with('success', 'Listing updated successfully!');
    }

    public function destroy(Animal $animal)
    {
        $this->authorize('delete', $animal);

        // Delete all images from storage
        foreach ($animal->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $animal->delete();

        return redirect()->route('dashboard.animals.index')
            ->with('success', 'Listing deleted successfully.');
    }

    private function uploadImages(Request $request, Animal $animal): void
    {
        $isFirst = $animal->images()->count() === 0;

        foreach ($request->file('images', []) as $index => $file) {
            $path = $file->store('animals', 'public');

            // Resize with Intervention Image
            try {
                $fullPath = Storage::disk('public')->path($path);
                $img = Image::make($fullPath);
                if ($img->width() > 1200) {
                    $img->resize(1200, null, fn($c) => $c->aspectRatio())->save();
                }
            } catch (\Exception $e) {
                // Non-fatal, continue
            }

            $animal->images()->create([
                'image_path' => $path,
                'is_primary' => $isFirst && $index === 0,
            ]);

            if ($isFirst && $index === 0) {
                $isFirst = false;
            }
        }
    }


}
