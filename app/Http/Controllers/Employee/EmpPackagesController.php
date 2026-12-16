<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\Amenity;
use App\Models\Package;
use App\Support\AdminActivityLogger;
use Illuminate\Http\Request;

class EmpPackagesController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($filters['search'] ?? '');

        $packages = Package::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('package_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('inclusion_details', 'like', "%{$search}%");

                    if (ctype_digit($search)) {
                        $query->orWhere('package_id', (int) $search);
                    }
                });
            })
            ->orderBy('package_id')
            ->paginate(6)
            ->withQueryString();

        $accommodations = Accommodation::orderBy('accommodation_name')->get();
        $amenities = Amenity::orderBy('amenity_name')->get();

        return view('employee.packages', compact('packages', 'accommodations', 'amenities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'accommodation_id' => ['required', 'integer', 'exists:accommodations,accommodation_id'],
            'amenity_ids' => ['nullable', 'array'],
            'amenity_ids.*' => ['integer', 'exists:amenities,amenity_id'],
        ]);

        $accommodation = Accommodation::findOrFail($validated['accommodation_id']);
        $amenities = Amenity::whereIn('amenity_id', $validated['amenity_ids'] ?? [])
            ->orderBy('amenity_name')
            ->pluck('amenity_name');

        $inclusions = collect([$accommodation->accommodation_name])
            ->concat($amenities)
            ->implode("\n");

        $package = Package::create([
            'package_name' => $validated['package_name'],
            'price' => $validated['price'],
            'inclusion_details' => $inclusions,
        ]);

        AdminActivityLogger::record("Added package: {$package->package_name}");

        return redirect()
            ->route('employee.packages.index')
            ->with('status', 'Package added successfully.');
    }

    public function update(Request $request, Package $package)
    {
        $validated = $request->validate([
            'package_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'accommodation_id' => ['required', 'integer', 'exists:accommodations,accommodation_id'],
            'amenity_ids' => ['nullable', 'array'],
            'amenity_ids.*' => ['integer', 'exists:amenities,amenity_id'],
        ]);

        $accommodation = Accommodation::findOrFail($validated['accommodation_id']);
        $amenities = Amenity::whereIn('amenity_id', $validated['amenity_ids'] ?? [])
            ->orderBy('amenity_name')
            ->pluck('amenity_name');

        $package->update([
            'package_name' => $validated['package_name'],
            'price' => $validated['price'],
            'inclusion_details' => collect([$accommodation->accommodation_name])
                ->concat($amenities)
                ->implode("\n"),
        ]);

        AdminActivityLogger::record("Updated package: {$package->package_name}");

        return redirect()
            ->route('employee.packages.index')
            ->with('status', 'Package updated successfully.');
    }

    public function destroy(Package $package)
    {
        $name = $package->package_name;
        $package->delete();

        AdminActivityLogger::record("Deleted package: {$name}");

        return redirect()
            ->route('employee.packages.index')
            ->with('status', 'Package deleted successfully.');
    }
}