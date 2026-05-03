<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Http\Request;

class SectorController extends Controller
{
    public function index()
    {
        $sectors = Sector::with(['parent', 'responsibleUser', 'children'])
            ->orderBy('depth')
            ->orderBy('sort_order')
            ->get();

        $users = User::role(['ministry_head', 'department_head', 'ceo', 'super_admin'])->get();

        return view('admin.sectors', compact('sectors', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:sectors,code'],
            'parent_id' => ['nullable', 'exists:sectors,id'],
            'responsible_user_id' => ['nullable', 'exists:users,id'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $sector = Sector::create($validated);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'sector_created',
            'subject_type' => Sector::class,
            'subject_id' => $sector->id,
            'meta' => ['name' => $sector->name, 'code' => $sector->code],
            'ip_address' => $request->ip(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'sector' => $sector->load('parent', 'responsibleUser')]);
        }

        return back()->with('success', 'Sector created successfully.');
    }

    public function update(Request $request, Sector $sector)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:sectors,code,' . $sector->id],
            'parent_id' => ['nullable', 'exists:sectors,id'],
            'responsible_user_id' => ['nullable', 'exists:users,id'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $sector->update($validated);

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'sector_updated',
            'subject_type' => Sector::class,
            'subject_id' => $sector->id,
            'meta' => ['name' => $sector->name],
            'ip_address' => $request->ip(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'sector' => $sector->load('parent', 'responsibleUser')]);
        }

        return back()->with('success', 'Sector updated successfully.');
    }

    public function destroy(Request $request, Sector $sector)
    {
        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'sector_deleted',
            'subject_type' => Sector::class,
            'subject_id' => $sector->id,
            'meta' => ['name' => $sector->name],
            'ip_address' => $request->ip(),
        ]);

        $sector->delete();

        if ($request->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Sector deleted successfully.');
    }
}
