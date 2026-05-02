<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'responsibleSector'])->get();
        $roles = Role::all();
        $sectors = Sector::orderBy('depth')->orderBy('sort_order')->get();

        return view('admin.users', compact('users', 'roles', 'sectors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'exists:roles,name'],
            'sector_id' => ['nullable', 'exists:sectors,id'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole($validated['role']);

        if ($validated['sector_id'] ?? null) {
            Sector::find($validated['sector_id'])->update(['responsible_user_id' => $user->id]);
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'user' => $user->load('roles', 'responsibleSector')]);
        }

        return back()->with('success', 'User created successfully.');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'unique:users,email,' . $user->id],
            'role' => ['sometimes', 'exists:roles,name'],
            'sector_id' => ['nullable', 'exists:sectors,id'],
        ]);

        if (isset($validated['name'])) {
            $user->update(['name' => $validated['name']]);
        }

        if (isset($validated['email'])) {
            $user->update(['email' => $validated['email']]);
        }

        if (isset($validated['role'])) {
            $user->syncRoles([$validated['role']]);
        }

        if (array_key_exists('sector_id', $validated)) {
            $oldSector = $user->responsibleSector;
            if ($oldSector) {
                $oldSector->update(['responsible_user_id' => null]);
            }
            if ($validated['sector_id']) {
                Sector::find($validated['sector_id'])->update(['responsible_user_id' => $user->id]);
            }
        }

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'user_updated',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'meta' => $validated,
            'ip_address' => $request->ip(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'user' => $user->fresh()->load('roles', 'responsibleSector')]);
        }

        return back()->with('success', 'User updated successfully.');
    }
}
