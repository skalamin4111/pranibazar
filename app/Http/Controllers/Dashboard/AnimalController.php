<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\AnimalImage;
use App\Models\Category;
use App\Models\Farmer;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Intervention\Image\Facades\Image;

class AnimalController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $query = $user->isAdmin()
            ? Animal::query() 
            : $user->animals();

        $animals = $query->with(['category', 'location', 'primaryImage', 'user', 'farmer'])
            ->latest()
            ->paginate(10);

        $showAllListings = $user->isAdmin();

        return view('dashboard.animals.index', compact('animals', 'showAllListings'));
    }

    public function create(Request $request)
    {
        $categories = Category::where('is_active', true)->get();
        $locations  = Location::orderBy('union_name')->orderBy('ward')->get();
        
        $farmers = $this->availableFarmersFor(auth()->user());
        $selectedFarmerId = $request->query('farmer_id');

        return view('dashboard.animals.create', compact('categories', 'locations', 'farmers', 'selectedFarmerId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'breed'       => 'nullable|string|max:100',
            'age_years'   => 'nullable|integer|min:0|max:50',
            'age_months'  => 'nullable|integer|min:0|max:11',
            'teeth_count' => 'nullable|integer|min:0|max:32',
            'length'      => 'nullable|numeric|min:0',
            'chest_girth' => 'nullable|numeric|min:0',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string|max:2000',
            'images'      => 'required|array|min:1|max:8',
            'images.*'    => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
            'size'             => 'nullable|string|max:50',
            'body_color'       => 'nullable|string|max:50',
            'health_condition' => 'nullable|string|max:100',
            'farmer_id'        => $this->farmerValidationRule(auth()->user()),
            'farmer_agreed_platform_charge' => 'nullable|required_with:farmer_id|boolean',
        ]);

        $user = auth()->user();
        $data['user_id'] = $user->id;
        $data['status']  = ($user->isSurveyOfficer() || $user->isAdmin()) ? 'approved' : 'pending';
        $data['age_years']  = $data['age_years'] ?? 0;
        $data['age_months'] = $data['age_months'] ?? 0;
        $data['health_condition'] = $data['health_condition'] ?? 'Medium';
        $farmer = !empty($data['farmer_id']) ? Farmer::find($data['farmer_id']) : null;
        $this->applyHiddenListingDefaults($data, $user, $farmer);
        $this->applyCalculatedWeights($data);
        $this->applyPlatformCharge($data);
        unset($data['images']);

        if ($farmer) {
            $category = Category::find($data['category_id']);
            $this->applyAnimalUniqueId($data, $farmer, $category);
        }

        $data = $this->onlyExistingAnimalColumns($data);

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

        $farmers = $this->availableFarmersFor(auth()->user());

        return view('dashboard.animals.edit', compact('animal', 'categories', 'locations', 'farmers'));
    }

    public function update(Request $request, Animal $animal)
    {
        $this->authorize('update', $animal);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'breed'       => 'nullable|string|max:100',
            'age_years'   => 'nullable|integer|min:0|max:50',
            'age_months'  => 'nullable|integer|min:0|max:11',
            'teeth_count' => 'nullable|integer|min:0|max:32',
            'length'      => 'nullable|numeric|min:0',
            'chest_girth' => 'nullable|numeric|min:0',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string|max:2000',
            'images'      => 'nullable|array|max:8',
            'images.*'    => 'image|mimes:jpeg,jpg,png,webp|max:5120',
            'size'             => 'nullable|string|max:50',
            'body_color'       => 'nullable|string|max:50',
            'health_condition' => 'nullable|string|max:100',
            'farmer_id'        => $this->farmerValidationRule(auth()->user()),
            'farmer_agreed_platform_charge' => 'nullable|required_with:farmer_id|boolean',
        ]);

        $data['age_years']  = $data['age_years'] ?? 0;
        $data['age_months'] = $data['age_months'] ?? 0;
        $data['health_condition'] = $data['health_condition'] ?? 'Medium';
        $farmer = !empty($data['farmer_id']) ? Farmer::find($data['farmer_id']) : null;
        $this->applyHiddenListingDefaults($data, auth()->user(), $farmer, $animal);
        $this->applyCalculatedWeights($data);
        $this->applyPlatformCharge($data);
        // Reset to pending on edit if not already approved
        if ($animal->status === 'rejected') {
            $data['status'] = 'pending';
        }
        if ($farmer && empty($animal->unique_id)) {
            $category = Category::find($data['category_id']);
            $this->applyAnimalUniqueId($data, $farmer, $category);
        }

        unset($data['images']);

        $data = $this->onlyExistingAnimalColumns($data);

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
        $needsPrimaryImage = ! $animal->images()->where('is_primary', true)->exists();

        foreach ($request->file('images', []) as $index => $file) {
            $path = $file->store('animals', 'public');

            // Compress after upload to reduce storage usage while preserving enough detail.
            try {
                $fullPath = Storage::disk('public')->path($path);
                Image::make($fullPath)
                    ->orientate()
                    ->resize(1280, 1280, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    })
                    ->save($fullPath, 72);
            } catch (\Exception $e) {
                // Non-fatal, continue
            }

            $animal->images()->create([
                'image_path' => $path,
                'is_primary' => $needsPrimaryImage && $index === 0,
            ]);

            if ($needsPrimaryImage && $index === 0) {
                $needsPrimaryImage = false;
            }
        }
    }

    private function availableFarmersFor($user)
    {
        if ($user->isAdmin()) {
            return Farmer::orderBy('name')->get();
        }

        if ($user->isSurveyOfficer()) {
            return Farmer::where('added_by', $user->id)->orderBy('name')->get();
        }

        return collect();
    }

    private function farmerValidationRule($user): array
    {
        if ($user->isAdmin()) {
            return ['nullable', Rule::exists('farmers', 'id')];
        }

        if ($user->isSurveyOfficer()) {
            return [
                'nullable',
                Rule::exists('farmers', 'id')->where('added_by', $user->id),
            ];
        }

        return ['prohibited'];
    }

    private function applyCalculatedWeights(array &$data): void
    {
        if (empty($data['length']) || empty($data['chest_girth'])) {
            $data['weight_kg'] = null;
            $data['weight_mon'] = null;
            $data['estimated_meat_kg'] = null;
            return;
        }

        $weightKg = ((float) $data['length'] * (float) $data['chest_girth'] * (float) $data['chest_girth']) / 660;

        $data['weight_kg'] = round($weightKg, 2);
        $data['weight_mon'] = round($weightKg / 40, 2);
        $data['estimated_meat_kg'] = round($weightKg * $this->meatYieldRate($data['health_condition'] ?? 'Medium'), 2);
    }

    private function meatYieldRate(?string $healthCondition): float
    {
        return match ($healthCondition) {
            'Lean' => 0.50,
            'Fattened' => 0.60,
            default => 0.55,
        };
    }

    private function applyPlatformCharge(array &$data): void
    {
        $price = (float) ($data['price'] ?? 0);
        $data['platform_charge'] = $price > 0 ? round(500 + ($price * 0.01), 2) : null;
    }

    private function applyHiddenListingDefaults(array &$data, $user, ?Farmer $farmer, ?Animal $animal = null): void
    {
        $category = Category::find($data['category_id']);
        $baseTitle = trim(implode(' ', array_filter([
            $category?->name,
            $data['breed'] ?? null,
            $data['health_condition'] ?? null,
            'Animal',
        ])));

        $data['title'] = $animal?->title ?: $baseTitle;
        $data['location_id'] = $animal?->location_id;
        $data['phone'] = $animal?->phone ?: ($farmer?->mobile_number ?: ($user->phone ?: ''));
        $data['whatsapp'] = $animal?->whatsapp;
    }

    private function applyAnimalUniqueId(array &$data, Farmer $farmer, Category $category): void
    {
        $categoryCode = $this->animalCategoryCode($category);
        $serial = Animal::where('farmer_id', $farmer->id)
            ->where('category_id', $category->id)
            ->count() + 1;

        $uniqueId = $farmer->unique_id . $categoryCode . $serial;

        while (Animal::where('unique_id', $uniqueId)->exists()) {
            $serial++;
            $uniqueId = $farmer->unique_id . $categoryCode . $serial;
        }

        $data['unique_id'] = $uniqueId;
    }

    private function animalCategoryCode(Category $category): string
    {
        $key = strtolower(trim(($category->slug ?: $category->name) ?? ''));
        $name = strtolower(trim($category->name ?? ''));

        if (str_contains($key, 'camel') || str_contains($name, 'camel') || str_contains($name, 'উট')) {
            return 'CA';
        }

        if (str_contains($key, 'cow') || str_contains($name, 'cow') || str_contains($name, 'গরু')) {
            return 'C';
        }

        if (str_contains($key, 'goat') || str_contains($name, 'goat') || str_contains($name, 'ছাগল')) {
            return 'G';
        }

        if (str_contains($key, 'sheep') || str_contains($name, 'sheep') || str_contains($name, 'ভেড়া') || str_contains($name, 'ভেড়া')) {
            return 'S';
        }

        $asciiName = preg_replace('/[^A-Za-z0-9]/', '', $key . $name);

        return strtoupper(substr($asciiName ?: 'A', 0, 1));
    }

    private function onlyExistingAnimalColumns(array $data): array
    {
        static $columns = null;

        $columns ??= array_flip(Schema::getColumnListing('animals'));

        return array_filter(
            $data,
            fn($key) => array_key_exists($key, $columns),
            ARRAY_FILTER_USE_KEY
        );
    }

}
