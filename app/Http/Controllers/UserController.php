<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * List users. HR only sees staff accounts.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $search = $request->string('search')->trim()->toString();
        $role = Role::tryFrom($request->string('role')->toString());

        $users = User::query()
            ->when(! $request->user()->isAdmin(), fn (Builder $query) => $query->where('role', Role::Staff))
            ->when($role, fn (Builder $query, Role $role) => $query->where('role', $role))
            ->when($search !== '', fn (Builder $query) => $query->where(function (Builder $query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('employee_id', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'search' => $search,
            'selectedRole' => $role,
        ]);
    }

    /**
     * Show the form for creating a user.
     */
    public function create(Request $request): View
    {
        Gate::authorize('create', User::class);

        return view('users.create', [
            'roles' => $this->assignableRoles($request->user()),
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = User::create($request->validated());

        return redirect()->route('users.index')->with('success', "User {$user->name} created.");
    }

    /**
     * Show the form for editing a user.
     */
    public function edit(Request $request, User $user): View
    {
        Gate::authorize('update', $user);

        return view('users.edit', [
            'user' => $user,
            'roles' => $this->assignableRoles($request->user()),
        ]);
    }

    /**
     * Update the given user.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', "User {$user->name} updated.");
    }

    /**
     * Permanently delete the given user (admin only).
     */
    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $user->delete();

        return redirect()->route('users.index')->with('success', "User {$user->name} deleted.");
    }

    /**
     * Get the roles the given user may assign.
     *
     * @return list<Role>
     */
    private function assignableRoles(User $user): array
    {
        return array_map(
            fn (string $role): Role => Role::from($role),
            StoreUserRequest::assignableRoles($user),
        );
    }
}
