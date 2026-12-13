<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Support\AdminActivityLogger;
use Illuminate\Http\Request;

class AccommodationController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:Available,Pending,Unavailable'],
        ]);

        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? null;

        $accommodations = Accommodation::query()
            ->withCount([
                'reservations as upcoming_reservations_count' => fn ($query) => $query
                    ->whereDate('check_in_date', '>=', today()),
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('accommodation_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");

                    if (ctype_digit($search)) {
                        $query->orWhere('accommodation_id', (int) $search);
                    }
                });
            })
            ->when($status, fn ($query) => $query->where('availability_status', $status))
            ->orderBy('accommodation_id')
            ->paginate(5)
            ->withQueryString();

        $stats = [
            ['label' => 'Available', 'value' => Accommodation::where('availability_status', 'Available')->count()],
            ['label' => 'Pending', 'value' => Accommodation::where('availability_status', 'Pending')->count()],
            ['label' => 'Unavailable', 'value' => Accommodation::where('availability_status', 'Unavailable')->count()],
        ];

        return view('admin.accommodations.index', compact('accommodations', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'accommodation_name' => ['required', 'string', 'max:255'],
            'accommodation_type' => ['required', 'in:Room,Villa,Cottage'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'price_per_night' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'availability_status' => ['required', 'in:Available,Pending,Unavailable'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $accommodation = Accommodation::create($validated);

        AdminActivityLogger::record(
            "Added accommodation: {$accommodation->accommodation_name}",
        );

        return redirect()
            ->route('admin.accommodations.index')
            ->with('status', 'Accommodation added successfully.');
    }

    public function update(Request $request, Accommodation $accommodation)
    {
        $validated = $request->validate([
            'accommodation_name' => ['required', 'string', 'max:255'],
            'accommodation_type' => ['required', 'in:Room,Villa,Cottage'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'price_per_night' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'availability_status' => ['required', 'in:Available,Pending,Unavailable'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $accommodation->update($validated);

        AdminActivityLogger::record(
            "Updated accommodation: {$accommodation->accommodation_name}",
        );

        return redirect()
            ->route('admin.accommodations.index')
            ->with('status', 'Accommodation updated successfully.');
    }

    public function destroy(Accommodation $accommodation)
    {
        $name = $accommodation->accommodation_name;
        $accommodation->delete();

        AdminActivityLogger::record("Deleted accommodation: {$name}");

        return redirect()
            ->route('admin.accommodations.index')
            ->with('status', 'Accommodation deleted successfully.');
    }
}