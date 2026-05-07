<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Report;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function show(Animal $animal)
    {
        $this->authorize('view', $animal);

        // Increment view count
        $animal->increment('views');

        $animal->load(['user', 'category', 'location', 'images']);

        $related = Animal::approved()
            ->where('category_id', $animal->category_id)
            ->where('id', '!=', $animal->id)
            ->with(['primaryImage', 'location'])
            ->latest()
            ->take(4)
            ->get();

        return view('animals.show', compact('animal', 'related'));
    }

    public function report(Request $request, Animal $animal)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        Report::create([
            'user_id'   => auth()->id(),
            'animal_id' => $animal->id,
            'reason'    => $request->reason,
            'status'    => 'pending',
        ]);

        return back()->with('success', 'Report submitted. Thank you!');
    }
}
