<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestAnimals = Animal::approved()
            ->with(['category', 'location', 'primaryImage'])
            ->latest()
            ->paginate(12);

        $categories = Category::where('is_active', true)->withCount(['animals' => function ($q) {
            $q->where('status', 'approved');
        }])->get();

        $unions = Location::select('union_name')->distinct()->orderBy('union_name')->pluck('union_name');
        $wards = Location::select('ward')->distinct()->orderBy('ward')->pluck('ward');

        return view('home.index', compact('latestAnimals', 'categories', 'unions', 'wards'));
    }

    public function search(Request $request)
    {
        $query = Animal::approved()->with(['category', 'location', 'primaryImage']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qb) use ($q) {
                $qb->where('title', 'like', "%{$q}%")
                   ->orWhere('breed', 'like', "%{$q}%")
                   ->orWhere('description', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('union')) {
            $query->whereHas('location', fn($q) => $q->where('union_name', $request->union));
        }

        if ($request->filled('ward')) {
            $query->whereHas('location', fn($q) => $q->where('ward', $request->ward));
        }

        if ($request->filled('min_weight')) {
            $query->where('weight_kg', '>=', $request->min_weight);
        }

        if ($request->filled('max_weight')) {
            $query->where('weight_kg', '<=', $request->max_weight);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('size')) {
            $query->where('size', $request->size);
        }

        if ($request->filled('health')) {
            $query->where('health_condition', $request->health);
        }

        if ($request->filled('color')) {
            $query->where('body_color', 'like', "%{$request->color}%");
        }

        $animals = $query->latest()->paginate(12)->appends($request->query());

        $categories = Category::where('is_active', true)->get();
        $unions = Location::select('union_name')->distinct()->orderBy('union_name')->pluck('union_name');
        $wards = Location::select('ward')->distinct()->orderBy('ward')->pluck('ward');
        
        $sizes = ['Small', 'Medium', 'Large', 'Extra Large'];
        $healthConditions = ['Excellent', 'Good', 'Fair'];

        return view('search.index', compact('animals', 'categories', 'unions', 'wards', 'sizes', 'healthConditions'));
    }

    public function byCategory(\App\Models\Category $category)
    {
        $animals = Animal::approved()
            ->where('category_id', $category->id)
            ->with(['location', 'primaryImage'])
            ->latest()
            ->paginate(12);

        $categories = Category::where('is_active', true)->get();

        return view('home.category', compact('animals', 'category', 'categories'));
    }
}
