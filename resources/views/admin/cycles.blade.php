@extends('layouts.app')

@section('page-title', 'Budget Cycles')

@section('content')
<div x-data="{ showForm: false }">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold" style="color: var(--text-primary);">Budget Cycles</h2>
        <button @click="showForm = !showForm" class="px-4 py-2 rounded text-sm font-medium" style="background: var(--accent-primary); color: white;">
            <span x-text="showForm ? 'Cancel' : 'New Cycle'"></span>
        </button>
    </div>

    <div x-show="showForm" x-transition class="glass-card p-6 mb-6">
        <form method="POST" action="{{ route('admin.cycles.store') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-medium mb-1" style="color: var(--text-muted);">Name *</label>
                    <input type="text" name="name" required placeholder="FY 2025/2026" class="w-full px-3 py-2 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1" style="color: var(--text-muted);">Total Budget (KES) *</label>
                    <input type="number" name="total_budget" required step="0.01" class="w-full px-3 py-2 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1" style="color: var(--text-muted);">Start Date *</label>
                    <input type="date" name="start_date" required class="w-full px-3 py-2 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1" style="color: var(--text-muted);">End Date *</label>
                    <input type="date" name="end_date" required class="w-full px-3 py-2 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                </div>
            </div>
            <button type="submit" class="mt-4 px-6 py-2 rounded text-sm font-medium" style="background: var(--accent-primary); color: white;">Create Cycle</button>
        </form>
    </div>

    <div class="grid gap-4">
        @foreach($cycles as $cycle)
        <div class="glass-card p-5 {{ $cycle->is_active ? 'border-l-4' : '' }}" style="{{ $cycle->is_active ? 'border-left-color: var(--accent-success);' : '' }}">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <h3 class="font-semibold" style="color: var(--text-primary);">{{ $cycle->name }}</h3>
                        @if($cycle->is_active)
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium" style="background: rgba(34,197,94,0.15); color: var(--accent-success);">Active</span>
                        @endif
                    </div>
                    <p class="text-sm mt-1" style="color: var(--text-muted);">
                        KES {{ number_format((float)$cycle->total_budget, 2) }} &bull;
                        {{ $cycle->start_date->format('M j, Y') }} — {{ $cycle->end_date->format('M j, Y') }}
                    </p>
                </div>
                @if(!$cycle->is_active)
                <form method="POST" action="{{ route('admin.cycles.activate', $cycle) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded text-sm font-medium" style="border: 1px solid var(--accent-success); color: var(--accent-success);">Activate</button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
