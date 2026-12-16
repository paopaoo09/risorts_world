<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use Illuminate\Http\Request;

class EmpAccommodationController extends Controller
{
    public function index(Request $request)
    {
        $availableCount = Accommodation::whereRaw('LOWER(availability_status) = ?', ['available'])->count();
        $occupiedCount = Accommodation::whereRaw('LOWER(availability_status) IN (?, ?)', ['occupied', 'booked'])->count();$maintenanceCount = Accommodation::whereRaw('LOWER(availability_status) = ?', ['maintenance'])->count();

        $accommodations = Accommodation::query()
            ->when($request->filled('status') &&$request->status !== 'all', function ($query) use ($request) {
                $query->whereRaw('LOWER(availability_status) = ?', [strtolower($request->status)]);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search =$request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('accommodation_name', 'like', "\%{$search}%")
                      ->orWhere('accommodation_id', 'like', "%{$search}%");
                });
            })
            ->latest('created_at')
            ->paginate(5)
            ->withQueryString();

        return view('employee.accommodations', compact(
            'availableCount',
            'occupiedCount',
            'maintenanceCount',
            'accommodations'
        ));
    }
}