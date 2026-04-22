<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\AnimalImage;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    public function destroy(AnimalImage $image)
    {
        // Verify the image belongs to the auth user's animal
        if ($image->animal->user_id !== auth()->id()) {
            abort(403);
        }

        Storage::disk('public')->delete($image->image_path);

        // If was primary, set next image as primary
        if ($image->is_primary) {
            $next = AnimalImage::where('animal_id', $image->animal_id)
                ->where('id', '!=', $image->id)
                ->first();
            if ($next) {
                $next->update(['is_primary' => true]);
            }
        }

        $image->delete();

        return back()->with('success', 'Image removed.');
    }
}
