<?php

namespace App\Http\Controllers\IT;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ITAccountService;
use App\Support\PasswordPolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $searchInput = $request->query('q', '');
        $search = is_string($searchInput) ? trim($searchInput) : '';
        $role = $request->query('role');
        $allowedRoles = [User::ROLE_USER, User::ROLE_ADMIN, User::ROLE_IT];

        $users = User::query()
            ->select(['id', 'name', 'email', 'role', 'created_at'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when(is_string($role) && in_array($role, $allowedRoles, true), fn (Builder $query) => $query->where('role', $role))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('it.users.index', [
            'users' => $users,
            'search' => $search,
            'role' => is_string($role) && in_array($role, $allowedRoles, true) ? $role : '',
            'roles' => $allowedRoles,
            'currentITId' => (int) $request->user()->getKey(),
            'totalITAccounts' => User::query()->where('role', User::ROLE_IT)->count(),
        ]);
    }

    public function create(): View
    {
        return view('it.users.create', ['roles' => [User::ROLE_USER, User::ROLE_ADMIN, User::ROLE_IT]]);
    }

    public function store(Request $request, ITAccountService $accountService): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in([User::ROLE_USER, User::ROLE_ADMIN, User::ROLE_IT])],
        ]);
        $validatedPassword = $request->validate(
            ['password' => PasswordPolicy::rulesForRole($validated['role'])],
            PasswordPolicy::messagesForRole($validated['role']),
        );

        $accountService->create($request->user(), [...$validated, ...$validatedPassword]);

        return redirect()->route('it.users.index')->with('status', __('it.status.created'));
    }

    public function edit(User $user): View
    {
        return view('it.users.edit', [
            'user' => $user,
            'roles' => [User::ROLE_USER, User::ROLE_ADMIN, User::ROLE_IT],
            'currentITId' => (int) auth()->id(),
            'totalITAccounts' => User::query()->where('role', User::ROLE_IT)->count(),
        ]);
    }

    public function update(Request $request, User $user, ITAccountService $accountService): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'role' => ['required', Rule::in([User::ROLE_USER, User::ROLE_ADMIN, User::ROLE_IT])],
        ]);
        $validatedPassword = $request->validate(
            ['password' => PasswordPolicy::rulesForRole($validated['role'], optional: true)],
            PasswordPolicy::messagesForRole($validated['role']),
        );

        $passwordChanged = $accountService->update($request->user(), $user, [...$validated, ...$validatedPassword]);

        if ($passwordChanged && (int) $request->user()->getKey() === (int) $user->getKey()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('status', __('it.status.password_changed_relogin'));
        }

        return redirect()->route('it.users.index')->with('status', __('it.status.updated'));
    }

    public function destroy(Request $request, User $user, ITAccountService $accountService): RedirectResponse
    {
        $accountService->delete($request->user(), $user);

        return redirect()->route('it.users.index')->with('status', __('it.status.deleted'));
    }
}
