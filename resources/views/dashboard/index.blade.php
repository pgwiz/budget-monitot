@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')
@if(!$cycle)
    <div class="flex flex-col items-center justify-center py-20">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4" style="color: var(--text-muted);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
        <h2 class="text-xl font-semibold mb-2" style="color: var(--text-primary);">No Active Budget Cycle</h2>
        <p class="text-sm" style="color: var(--text-muted);">Create and activate a budget cycle to get started.</p>
        @role('super_admin')
        <a href="{{ route('admin.cycles') }}" class="mt-4 px-4 py-2 rounded-btn text-sm font-medium" style="background: var(--accent-primary); color: white;">Manage Cycles</a>
        @endrole
    </div>
@elseif($isCeo)
    {{-- CEO / Super Admin Dashboard --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-tile label="Total Budget" value="KES {{ number_format((float)$stats['total_budget'], 2) }}" accent="primary" />
        <x-stat-tile label="Total Allocated" value="KES {{ number_format((float)$stats['total_allocated'], 2) }}" accent="secondary" />
        <x-stat-tile label="Total Revoked" value="KES {{ number_format((float)$stats['total_revoked'], 2) }}" accent="danger" />
        <x-stat-tile label="Available Balance" value="KES {{ number_format((float)$stats['available'], 2) }}" accent="success" subtitle="{{ $stats['utilization'] }}% utilized" />
    </div>

    {{-- Utilization bar --}}
    <div class="glass-card p-4 mb-6">
        <div class="flex justify-between items-center mb-2">
            <span class="text-sm font-medium" style="color: var(--text-primary);">Overall Utilization</span>
            <span class="text-sm font-bold" style="color: var(--accent-secondary);">{{ $stats['utilization'] }}%</span>
        </div>
        <div class="w-full h-2 rounded-full" style="background: var(--border-glass);">
            <div class="h-2 rounded-full transition-all duration-500" style="width: {{ min($stats['utilization'], 100) }}%; background: var(--accent-secondary);"></div>
        </div>
    </div>

    {{-- Top-level sectors --}}
    <div class="glass-card overflow-hidden">
        <div class="px-6 py-4 border-b" style="border-color: var(--border-glass);">
            <h2 class="text-sm font-semibold" style="color: var(--text-primary);">Top-Level Sectors</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-glass);">
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase" style="color: var(--text-muted);">Sector</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase" style="color: var(--text-muted);">Allocated</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase" style="color: var(--text-muted);">Utilization</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase" style="color: var(--text-muted);">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sectors as $item)
                    <tr class="transition-colors" style="border-bottom: 1px solid var(--border-glass);" onmouseover="this.style.background='var(--bg-glass-hover)'" onmouseout="this.style.background='transparent'">
                        <td class="px-6 py-4 font-medium" style="color: var(--text-primary);">{{ $item['sector']->name }}</td>
                        <td class="px-6 py-4 text-right" style="color: var(--text-primary);">KES {{ number_format((float)$item['allocated'], 2) }}</td>
                        <td class="px-6 py-4 text-center">
                            <x-progress-ring :percentage="$item['utilization']" :size="40" />
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('budget.track', $item['sector']) }}" class="px-3 py-1 rounded text-xs font-medium transition-colors" style="border: 1px solid var(--accent-primary); color: var(--accent-primary);">Track</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    {{-- Officer Dashboard --}}
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <x-stat-tile label="My Allocated" value="KES {{ number_format((float)($stats['my_allocated'] ?? 0), 2) }}" accent="primary" />
        <x-stat-tile label="Distributed" value="KES {{ number_format((float)($stats['distributed'] ?? 0), 2) }}" accent="secondary" />
        <x-stat-tile label="Remaining" value="KES {{ number_format((float)($stats['remaining'] ?? 0), 2) }}" accent="success" />
    </div>

    @if(isset($mySector) && $mySector)
    {{-- Sub-sectors --}}
    <div class="glass-card overflow-hidden mb-6">
        <div class="px-6 py-4 border-b" style="border-color: var(--border-glass);">
            <h2 class="text-sm font-semibold" style="color: var(--text-primary);">Sub-Sector Allocations</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-glass);">
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase" style="color: var(--text-muted);">Sector</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase" style="color: var(--text-muted);">Allocated</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase" style="color: var(--text-muted);">Utilization</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase" style="color: var(--text-muted);">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sectors as $item)
                    <tr style="border-bottom: 1px solid var(--border-glass);" onmouseover="this.style.background='var(--bg-glass-hover)'" onmouseout="this.style.background='transparent'">
                        <td class="px-6 py-4 font-medium" style="color: var(--text-primary);">{{ $item['sector']->name }}</td>
                        <td class="px-6 py-4 text-right" style="color: var(--text-primary);">KES {{ number_format((float)$item['allocated'], 2) }}</td>
                        <td class="px-6 py-4 text-center"><x-progress-ring :percentage="$item['utilization']" :size="40" /></td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('budget.track', $item['sector']) }}" class="px-3 py-1 rounded text-xs font-medium" style="border: 1px solid var(--accent-primary); color: var(--accent-primary);">Track</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-8 text-center" style="color: var(--text-muted);">No sub-sectors assigned</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Recent Activity --}}
    <div class="glass-card p-6">
        <h2 class="text-sm font-semibold mb-4" style="color: var(--text-primary);">Recent Activity</h2>
        @forelse($recentActivity as $log)
        <div class="flex items-start gap-3 py-3" style="border-bottom: 1px solid var(--border-glass);">
            <div class="w-2 h-2 mt-2 rounded-full flex-shrink-0" style="background: var(--accent-primary);"></div>
            <div class="flex-1">
                <p class="text-sm" style="color: var(--text-primary);">
                    <span class="font-medium">{{ $log->user?->name ?? 'System' }}</span> — {{ $log->action }}
                </p>
                <p class="text-xs mt-0.5" style="color: var(--text-muted);">{{ $log->created_at->diffForHumans() }}</p>
            </div>
        </div>
        @empty
        <p class="text-sm text-center py-4" style="color: var(--text-muted);">No recent activity</p>
        @endforelse
    </div>
@endif
@endsection
