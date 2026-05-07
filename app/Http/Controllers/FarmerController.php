<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class FarmerController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isAdmin()) {
            $farmers = Farmer::withCount('animals')->latest()->paginate(20);
        } else {
            $farmers = Farmer::where('added_by', $user->id)
                ->withCount([
                    'animals' => fn($query) => $query->where('user_id', $user->id),
                ])
                ->latest()
                ->paginate(20);
        }
        
        return view('farmers.index', compact('farmers'));
    }

    public function create()
    {
        $unions = $this->unionOptions();
        $wards = range(1, 9);
        $transportOptions = Farmer::transportOptions();

        return view('farmers.create', compact('unions', 'wards', 'transportOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'fathers_name' => 'nullable|string|max:255',
            'mothers_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'mobile_number' => 'required|string|max:20',
            'emergency_contact_number' => 'nullable|string|max:20',
            'union_number' => 'required|numeric|min:1|max:14',
            'ward_number' => 'required|numeric|min:1|max:9',
            'transport_facility' => ['nullable', Rule::in(array_keys(Farmer::transportOptions()))],
            'transport_distance_feet' => 'nullable|numeric|min:0|max:999999',
            'qurbani_animal_raising_years' => 'nullable|integer|min:1|max:10',
        ]);

        $union = str_pad($request->union_number, 2, '0', STR_PAD_LEFT);
        $ward = str_pad($request->ward_number, 2, '0', STR_PAD_LEFT);
        $prefix = $union . $ward;

        $maxSerial = Farmer::where('union_number', $request->union_number)
            ->where('ward_number', $request->ward_number)
            ->max('serial_number');
            
        $serialNumber = $maxSerial ? $maxSerial + 1 : 1;
        
        $uniqueId = $prefix . str_pad($serialNumber, 4, '0', STR_PAD_LEFT);

        $farmerData = [
            'unique_id' => $uniqueId,
            'name' => $request->name,
            'fathers_name' => $request->fathers_name,
            'mothers_name' => $request->mothers_name,
            'address' => $request->address,
            'mobile_number' => $request->mobile_number,
            'emergency_contact_number' => $request->emergency_contact_number,
            'union_number' => $request->union_number,
            'ward_number' => $request->ward_number,
            'transport_facility' => $request->transport_facility,
            'transport_distance_feet' => $request->transport_distance_feet,
            'qurbani_animal_raising_years' => $request->qurbani_animal_raising_years,
            'serial_number' => $serialNumber,
            'added_by' => auth()->id(),
        ];

        $farmer = Farmer::create($this->onlyExistingFarmerColumns($farmerData));

        return redirect()->route('farmers.index')
            ->with('success', "Farmer added successfully! Unique ID is: {$farmer->unique_id}");
    }

    public function show(Farmer $farmer)
    {
        $this->authorizeAccess($farmer);

        $user = auth()->user();
        $animals = $farmer->animals()
            ->with(['category', 'primaryImage', 'user'])
            ->when(! $user->isAdmin(), fn($query) => $query->where('user_id', $user->id))
            ->latest()
            ->paginate(10);

        return view('farmers.show', compact('farmer', 'animals'));
    }

    public function edit(Farmer $farmer)
    {
        $this->authorizeAccess($farmer);
        $transportOptions = Farmer::transportOptions();

        return view('farmers.edit', compact('farmer', 'transportOptions'));
    }

    public function update(Request $request, Farmer $farmer)
    {
        $this->authorizeAccess($farmer);

        $request->validate([
            'name' => 'required|string|max:255',
            'fathers_name' => 'nullable|string|max:255',
            'mothers_name' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'mobile_number' => 'required|string|max:20',
            'emergency_contact_number' => 'nullable|string|max:20',
            'transport_facility' => ['nullable', Rule::in(array_keys(Farmer::transportOptions()))],
            'transport_distance_feet' => 'nullable|numeric|min:0|max:999999',
            'qurbani_animal_raising_years' => 'nullable|integer|min:1|max:10',
        ]);

        $farmer->update($this->onlyExistingFarmerColumns($request->only(
            'name', 
            'fathers_name', 
            'mothers_name', 
            'address', 
            'mobile_number', 
            'emergency_contact_number',
            'transport_facility',
            'transport_distance_feet',
            'qurbani_animal_raising_years'
        )));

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

    private function unionOptions(): array
    {
        return Farmer::unionOptions();
    }

    private function onlyExistingFarmerColumns(array $data): array
    {
        static $columns = null;

        $columns ??= array_flip(Schema::getColumnListing('farmers'));

        return array_filter(
            $data,
            fn($key) => array_key_exists($key, $columns),
            ARRAY_FILTER_USE_KEY
        );
    }
}
