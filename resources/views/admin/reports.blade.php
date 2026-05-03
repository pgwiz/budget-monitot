@extends('layouts.app')

@section('page-title', 'Audit Reports')

@section('content')
<div>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold" style="color: var(--text-primary);">Audit Reports</h2>
        <a href="{{ route('admin.reports.export', request()->query()) }}" class="px-4 py-2 rounded text-sm font-medium" style="border: 1px solid var(--accent-primary); color: var(--accent-primary);">Export CSV</a>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('admin.reports') }}" class="glass-card p-4 mb-6">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-xs mb-1" style="color: var(--text-muted);">Action</label>
                <select name="action_type" class="w-full px-3 py-1.5 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                    <option value="">All</option>
                    <option value="allocated" {{ request('action_type') === 'allocated' ? 'selected' : '' }}>Allocated</option>
                    <option value="revoked" {{ request('action_type') === 'revoked' ? 'selected' : '' }}>Revoked</option>
                    <option value="login" {{ request('action_type') === 'login' ? 'selected' : '' }}>Login</option>
                    <option value="sector_created" {{ request('action_type') === 'sector_created' ? 'selected' : '' }}>Sector Created</option>
                </select>
            </div>
            <div>
                <label class="block text-xs mb-1" style="color: var(--text-muted);">From</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-1.5 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
            </div>
            <div>
                <label class="block text-xs mb-1" style="color: var(--text-muted);">To</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-1.5 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-1.5 rounded text-sm" style="background: var(--accent-primary); color: white;">Filter</button>
                <a href="{{ route('admin.reports') }}" class="px-4 py-1.5 rounded text-sm" style="border: 1px solid var(--border-glass); color: var(--text-muted);">Reset</a>
            </div>
        </div>
    </form>

    {{-- Logs Table --}}
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-glass);">
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">Time</th>
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">Actor</th>
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">Action</th>
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">Subject</th>
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">IP</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($logs as $log)
                    <tr style="border-bottom: 1px solid var(--border-glass);" onmouseover="this.style.background='var(--bg-glass-hover)'" onmouseout="this.style.background='transparent'">
                        <td class="px-4 py-3 whitespace-nowrap" style="color: var(--text-muted);">{{ $log->created_at->format('M j, H:i') }}</td>
                        <td class="px-4 py-3" style="color: var(--text-primary);">{{ $log->user?->name ?? 'System' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-xs" style="background: var(--bg-glass-hover); color: var(--accent-primary);">{{ $log->action }}</span>
                        </td>
                        <td class="px-4 py-3" style="color: var(--text-muted);">{{ $log->subject_type ? class_basename($log->subject_type) . ' #' . $log->subject_id : '—' }}</td>
                        <td class="px-4 py-3" style="color: var(--text-muted);">{{ $log->ip_address ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center" style="color: var(--text-muted);">No audit logs found</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $logs->links() }}
    </div>
</div>
@endsection
