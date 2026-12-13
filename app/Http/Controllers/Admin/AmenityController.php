<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Amenity;
use App\Support\AdminActivityLogger;
use Illuminate\Http\Request;

class AmenityController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim($filters['search'] ?? '');

        $amenities = Amenity::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('amenity_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");

                    if (ctype_digit($search)) {
                        $query->orWhere('amenity_id', (int) $search);
                    }
                });
            })
            ->orderBy('amenity_id')
            ->paginate(5)
            ->withQueryString();

        return view('admin.amenities.index', compact('amenities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amenity_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_per_use' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ]);

        $amenity = Amenity::create($validated);

        AdminActivityLogger::record("Added amenity: {$amenity->amenity_name}");

        return redirect()
            ->route('admin.amenities.index')
            ->with('status', 'Amenity added successfully.');
    }

    public function update(Request $request, Amenity $amenity)
    {
        $validated = $request->validate([
            'amenity_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_per_use' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
        ]);

        $amenity->update($validated);

        AdminActivityLogger::record("Updated amenity: {$amenity->amenity_name}");

        return redirect()
            ->route('admin.amenities.index')
            ->with('status', 'Amenity updated successfully.');
    }

    public function destroy(Amenity $amenity)
    {
        $name = $amenity->amenity_name;
        $amenity->delete();

        AdminActivityLogger::record("Deleted amenity: {$name}");

        return redirect()
            ->route('admin.amenities.index')
            ->with('status', 'Amenity deleted successfully.');
    }
}