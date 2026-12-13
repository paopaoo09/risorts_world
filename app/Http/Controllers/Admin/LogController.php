<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Log;
use App\Models\User;
use App\Support\AdminActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'user_id' => ['nullable', 'integer', 'exists:users,user_id'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'range' => ['nullable', 'in:today,7days,30days,this-month'],
        ]);

        $userId = $filters['user_id'] ?? null;
        $range = $filters['range'] ?? null;
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;

        if ($range) {
            $today = Carbon::today();
            [$from, $to] = match ($range) {
                'today' => [$today->copy(), $today->copy()],
                '7days' => [$today->copy()->subDays(6), $today->copy()],
                '30days' => [$today->copy()->subDays(29), $today->copy()],
                'this-month' => [$today->copy()->startOfMonth(), $today->copy()],
            };
            $from = $from->toDateString();
            $to = $to->toDateString();
        }

        $logs = Log::query()
            ->with('user')
            ->when($userId, fn ($query) => $query->where('user_id', $userId))
            ->when($from, fn ($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('created_at', '<=', $to))
            ->latest('created_at')
            ->paginate(5)
            ->withQueryString();

        $users = User::orderBy('full_name')->get();

        return view('admin.logs.index', compact('logs', 'users', 'userId', 'from', 'to', 'range'));
    }

    public function update(Request $request, Log $log)
    {
        $validated = $request->validate([
            'action' => ['required', 'string', 'max:255'],
            'created_at' => ['required', 'date'],
        ]);

        $log->update($validated);

        AdminActivityLogger::record("Updated activity log #{$log->log_id}");

        return redirect()
            ->route('admin.logs.index')
            ->with('status', 'Log updated successfully.');
    }
}