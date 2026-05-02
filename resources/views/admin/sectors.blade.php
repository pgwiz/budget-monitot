@extends('layouts.app')

@section('page-title', 'Manage Sectors')

@section('content')
<div x-data="{ showForm: false }">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold" style="color: var(--text-primary);">Sectors</h2>
        <button @click="showForm = !showForm" class="px-4 py-2 rounded text-sm font-medium" style="background: var(--accent-primary); color: white;">
            <span x-text="showForm ? 'Cancel' : 'Add Sector'"></span>
        </button>
    </div>

    <div x-show="showForm" x-transition class="glass-card p-6 mb-6">
        <form method="POST" action="{{ route('admin.sectors.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium mb-1" style="color: var(--text-muted);">Name *</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1" style="color: var(--text-muted);">Code *</label>
                    <input type="text" name="code" required class="w-full px-3 py-2 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1" style="color: var(--text-muted);">Parent Sector</label>
                    <select name="parent_id" class="w-full px-3 py-2 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                        <option value="">None (Top-level)</option>
                        @foreach($sectors as $s)
                        <option value="{{ $s->id }}">{{ str_repeat('— ', $s->depth) }}{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1" style="color: var(--text-muted);">Responsible User</label>
                    <select name="responsible_user_id" class="w-full px-3 py-2 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                        <option value="">None</option>
                        @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1" style="color: var(--text-muted);">Sort Order</label>
                    <input type="number" name="sort_order" value="0" class="w-full px-3 py-2 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="px-6 py-2 rounded text-sm font-medium" style="background: var(--accent-primary); color: white;">Create Sector</button>
                </div>
            </div>
            @if($errors->any())
            <div class="mt-3 text-sm" style="color: var(--accent-danger);">{{ $errors->first() }}</div>
            @endif
        </form>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-glass);">
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">Name</th>
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">Code</th>
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">Parent</th>
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">Depth</th>
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">Officer</th>
                        <th class="px-4 py-3 text-center text-xs" style="color: var(--text-muted);">Status</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($sectors as $s)
                    <tr style="border-bottom: 1px solid var(--border-glass);" onmouseover="this.style.background='var(--bg-glass-hover)'" onmouseout="this.style.background='transparent'">
                        <td class="px-4 py-3 font-medium" style="color: var(--text-primary);">{{ str_repeat('— ', $s->depth) }}{{ $s->name }}</td>
                        <td class="px-4 py-3" style="color: var(--text-muted);">{{ $s->code }}</td>
                        <td class="px-4 py-3" style="color: var(--text-muted);">{{ $s->parent?->name ?? '—' }}</td>
                        <td class="px-4 py-3" style="color: var(--text-muted);">{{ $s->depth }}</td>
                        <td class="px-4 py-3" style="color: var(--text-muted);">{{ $s->responsibleUser?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs" style="{{ $s->is_active ? 'background: rgba(34,197,94,0.15); color: var(--accent-success);' : 'background: rgba(239,68,68,0.15); color: var(--accent-danger);' }}">
                                {{ $s->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center" style="color: var(--text-muted);">No sectors found</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
