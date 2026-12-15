<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->role === 'admin', 403);

        return view('admin.users.index', [
            'users' => User::query()
                ->orderBy('last_name')
                ->orderBy('first_name')
                ->paginate(25),
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()?->role === 'admin', 403);
        abort_if($request->user()->id === $user->id, 403);
        abort_unless(in_array($user->role, ['supporter', 'support'], true), 403);

        $validated = $request->validate([
            'role' => ['required', Rule::in(['supporter', 'support'])],
        ]);
        $user->role = $validated['role'];
        $user->save();

        return to_route('admin.users.index')->with('status', 'User role updated.');
    }
}
