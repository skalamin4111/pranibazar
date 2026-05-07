<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use Illuminate\Http\Request;

class FarmerController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isAdmin()) {
            $farmers = Farmer::latest()->paginate(20);
        } else {
            $farmers = Farmer::where('added_by', $user->id)->latest()->paginate(20);
        }
        
        return view('farmers.index', compact('farmers'));
    }

    public function create()
    {
        return view('farmers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'fathers_name' => 'nullable|string|max:255',
            'mothers_name' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string',
            'mobile_number' => 'required|string|max:20',
            'emergency_contact_number' => 'nullable|string|max:20',
            'union_number' => 'required|numeric|min:1',
            'ward_number' => 'required|numeric|min:1',
        ]);

        $union = str_pad($request->union_number, 2, '0', STR_PAD_LEFT);
        $ward = str_pad($request->ward_number, 2, '0', STR_PAD_LEFT);
        $prefix = $union . $ward;

        $maxSerial = Farmer::where('union_number', $request->union_number)
            ->where('ward_number', $request->ward_number)
            ->max('serial_number');
            
        $serialNumber = $maxSerial ? $maxSerial + 1 : 1;
        
        $uniqueId = $prefix . str_pad($serialNumber, 4, '0', STR_PAD_LEFT);

        $farmer = Farmer::create([
            'unique_id' => $uniqueId,
            'name' => $request->name,
            'fathers_name' => $request->fathers_name,
            'mothers_name' => $request->mothers_name,
            'date_of_birth' => $request->date_of_birth,
            'address' => $request->address,
            'mobile_number' => $request->mobile_number,
            'emergency_contact_number' => $request->emergency_contact_number,
            'union_number' => $request->union_number,
            'ward_number' => $request->ward_number,
            'serial_number' => $serialNumber,
            'added_by' => auth()->id(),
        ]);

        return redirect()->route('farmers.index')
            ->with('success', "Farmer added successfully! Unique ID is: {$farmer->unique_id}");
    }

    public function edit(Farmer $farmer)
    {
        $this->authorizeAccess($farmer);
        return view('farmers.edit', compact('farmer'));
    }

    public function update(Request $request, Farmer $farmer)
    {
        $this->authorizeAccess($farmer);

        $request->validate([
            'name' => 'required|string|max:255',
            'fathers_name' => 'nullable|string|max:255',
            'mothers_name' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string',
            'mobile_number' => 'required|string|max:20',
            'emergency_contact_number' => 'nullable|string|max:20',
        ]);

        $farmer->update($request->only(
            'name', 
            'fathers_name', 
            'mothers_name', 
            'date_of_birth', 
            'address', 
            'mobile_number', 
            'emergency_contact_number'
        ));

        return redirect()->route('farmers.index')->with('success', 'Farmer updated successfully!');
    }

    public function destroy(Farmer $farmer)
    {
        $this->authorizeAccess($farmer);
        $farmer->delete();
        return redirect()->route('farmers.index')->with('success', 'Farmer deleted successfully!');
    }

    private function authorizeAccess(Farmer $farmer)
    {
        $user = auth()->user();
        if (!$user->isAdmin() && $farmer->added_by !== $user->id) {
            abort(403, 'Unauthorized action.');
        }
    }
}
