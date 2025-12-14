<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;

class OperatorController extends Controller
{
    public function index(Request $request, Tenant $tenant)
    {
        $operatorRole = Role::where('slug', 'operator')->first();

        $query = User::query()
            ->with(['role', 'counterSessions' => function ($q) {
                $q->whereNull('closed_at')->with('counter');
            }])
            ->where('id_tenant', $tenant->id_tenant)
            ->when($operatorRole->id_role ?? null, function ($q, $idRole) {
                // dijalankan kalau $operatorRole->id_role ada / truthy
                $q->where('id_role', $idRole);
            });

        // Search by name or email
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status (active counter session)
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereHas('counterSessions', function ($q) {
                    $q->whereNull('closed_at');
                });
            } elseif ($request->status === 'inactive') {
                $query->whereDoesntHave('counterSessions', function ($q) {
                    $q->whereNull('closed_at');
                });
            }
        }

        // Sorting
        $sortField = $request->input('sort', 'name');
        $sortDirection = $request->input('direction', 'asc');
        $query->orderBy($sortField, $sortDirection);

        $operators = $query->paginate(10)->withQueryString();

        // Get all counters for assignment
        $counters = Counter::where('id_tenant', $tenant->id_tenant)
            ->where('is_active', true)
            ->get(['id_counter', 'name']);

        return Inertia::render('Tenant/Operators/Index', [
            'tenant' => $tenant,
            'operators' => $operators,
            'counters' => $counters,
            'filters' => [
                'search' => $request->search,
                'status' => $request->status,
            ],
        ]);
    }

    public function store(Request $request, Tenant $tenant)
    {
        $operatorRole = Role::where('slug', 'operator')->first();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'id_tenant' => $tenant->id_tenant,
            'id_role' => $operatorRole->id_role,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
            'created_by' => $request->user()->id_user,
            'updated_by' => $request->user()->id_user,
        ]);

        return redirect()->back()->with('success', 'Operator berhasil ditambahkan.');
    }

    public function update(Request $request, Tenant $tenant, User $operator)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $operator->id_user . ',id_user',
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'updated_by' => $request->user()->id_user,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $operator->update($data);

        return redirect()->back()->with('success', 'Operator berhasil diperbarui.');
    }

    public function destroy(Request $request, Tenant $tenant, User $operator)
    {
        // Close all active counter sessions
        $operator->counterSessions()->whereNull('closed_at')->update([
            'closed_at' => now(),
        ]);

        $operator->delete();

        return redirect()->back()->with('success', 'Operator berhasil dihapus.');
    }
}
