<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AdminActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'in:All,Admin,Employee,Customer'],
        ]);

        $search = trim($filters['search'] ?? '');
        $role = $filters['role'] ?? 'All';

        $users = User::query()
            ->when($role !== 'All', fn ($query) => $query->where('role', $role))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('full_name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");

                    if (ctype_digit($search)) {
                        $query->orWhere('user_id', (int) $search);
                    }
                });
            })
            ->orderBy('user_id')
            ->paginate(5)
            ->withQueryString();

        $counts = [
            'All' => User::count(),
            'Admin' => User::where('role', 'Admin')->count(),
            'Employee' => User::where('role', 'Employee')->count(),
            'Customer' => User::where('role', 'Customer')->count(),
            'Inactive' => User::where('is_active', false)->count(),
        ];

        return view('admin.users.index', compact('users', 'counts', 'role'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'role' => ['required', 'in:Admin,Employee,Customer'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        AdminActivityLogger::record("Added user: {$user->full_name}");

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User added successfully.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($user->user_id, 'user_id'),
            ],
            'role' => ['required', 'in:Admin,Employee,Customer'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->user_id, 'user_id'),
            ],
            'password' => ['nullable', 'string', 'min:8', 'max:255'],
        ]);

        $user->update([
            'full_name' => $validated['full_name'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'email' => $validated['email'],
        ]);

        if (! empty($validated['password'])) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        AdminActivityLogger::record("Updated user: {$user->full_name}");

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User updated successfully.');
    }

    public function updateStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $isActive = (bool) $validated['is_active'];

        DB::transaction(function () use ($user, $isActive) {
            $user->update(['is_active' => $isActive]);

            if (! $isActive) {
                $user->tokens()->delete();
                $user->setRememberToken(Str::random(60));
                $user->save();

                if (config('session.driver') === 'database') {
                    DB::connection(config('session.connection'))
                        ->table(config('session.table'))
                        ->where('user_id', $user->user_id)
                        ->delete();
                }
            }
        });

        AdminActivityLogger::record(
            ($isActive ? 'Reactivated' : 'Deactivated')
            . " user: {$user->full_name}",
        );

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'User account status updated successfully.');
    }
}