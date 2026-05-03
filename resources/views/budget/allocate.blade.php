@extends('layouts.app')

@section('page-title', 'Allocate Funds')

@section('content')
@if(!$cycle)
    <div class="flex flex-col items-center justify-center py-20">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4" style="color: var(--text-muted);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        <h2 class="text-xl font-semibold" style="color: var(--text-primary);">No Active Budget Cycle</h2>
        <p class="text-sm mt-2" style="color: var(--text-muted);">Allocations require an active budget cycle.</p>
    </div>
@else
<div x-data="allocationPage()" x-init="init()">
    {{-- Page header --}}
    <div class="flex items-center gap-3 mb-6">
        <h2 class="text-lg font-semibold" style="color: var(--text-primary);">Allocate Funds</h2>
        <span class="px-3 py-1 rounded-full text-xs font-medium" style="background: var(--accent-secondary); color: white;">{{ $cycle->name }}</span>
    </div>

    {{-- Available Balance Card --}}
    <div class="glass-card p-5 mb-6" :style="remainingBalance < 0 ? 'border: 2px solid var(--accent-danger);' : (remainingBalance < totalAvailable * 0.1 ? 'border: 2px solid var(--accent-secondary);' : 'border: 2px solid var(--accent-secondary);')">
        <p class="text-sm" style="color: var(--text-muted);">Available to distribute</p>
        <p class="text-3xl font-bold mt-1" :style="remainingBalance < 0 ? 'color: var(--accent-danger);' : 'color: var(--text-primary);'">
            KES <span x-text="formatNumber(remainingBalance)"></span>
        </p>
        <template x-if="remainingBalance < 0">
            <span class="inline-block mt-2 px-2 py-0.5 rounded text-xs font-bold" style="background: var(--accent-danger); color: white;">OVER BUDGET</span>
        </template>
    </div>

    {{-- Allocation Table --}}
    <div class="glass-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-glass);">
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase" style="color: var(--text-muted);">Sector</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase" style="color: var(--text-muted);">Amount (KES)</th>
                        <th class="px-4 py-3 text-left text-xs font-medium uppercase" style="color: var(--text-muted);">Comment</th>
                        <th class="px-4 py-3 text-right text-xs font-medium uppercase" style="color: var(--text-muted);">Current Balance</th>
                        <th class="px-4 py-3 text-center text-xs font-medium uppercase" style="color: var(--text-muted);">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium uppercase" style="color: var(--text-muted);">Action</th>
                        <th class="px-4 py-3 text-center text-xs font-medium uppercase" style="color: var(--text-muted);">Track</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sectors as $sector)
                    <tr style="border-bottom: 1px solid var(--border-glass);" onmouseover="this.style.background='var(--bg-glass-hover)'" onmouseout="this.style.background='transparent'">
                        <td class="px-4 py-3 font-medium" style="color: var(--text-primary);">{{ $sector->name }}</td>
                        <td class="px-4 py-3">
                            <input type="number" min="0" step="0.01" placeholder="0.00"
                                x-model.number="amounts[{{ $sector->id }}]"
                                @input="recalculate()"
                                class="w-32 px-3 py-1.5 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                        </td>
                        <td class="px-4 py-3">
                            <input type="text" maxlength="500" placeholder="Optional comment"
                                x-model="comments[{{ $sector->id }}]"
                                class="w-40 px-3 py-1.5 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);">
                        </td>
                        <td class="px-4 py-3 text-right" style="color: var(--text-primary);">KES {{ number_format((float)($sectorBalances[$sector->id] ?? 0), 2) }}</td>
                        <td class="px-4 py-3 text-center">
                            @php
                                $existingAlloc = $allocations->where('to_sector_id', $sector->id)->first();
                            @endphp
                            @if($existingAlloc)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs"
                                    style="{{ $existingAlloc->status === 'active' ? 'background: rgba(34,197,94,0.15); color: var(--accent-success);' : ($existingAlloc->status === 'revoked' ? 'background: rgba(239,68,68,0.15); color: var(--accent-danger);' : 'background: rgba(37,99,235,0.15); color: var(--accent-primary);') }}">
                                    <span class="w-1.5 h-1.5 rounded-full" style="background: currentColor;"></span>
                                    {{ ucfirst($existingAlloc->status) }}
                                </span>
                            @else
                                <span class="text-xs" style="color: var(--text-muted);">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($existingAlloc && $existingAlloc->status === 'active')
                                <button @click="openRevokeModal({{ $existingAlloc->id }}, '{{ $sector->name }}', '{{ $existingAlloc->amount }}')"
                                    class="px-3 py-1 rounded text-xs font-medium" style="border: 1px solid var(--accent-danger); color: var(--accent-danger);">Revoke</button>
                            @else
                                <button @click="submitAllocation({{ $sector->id }})"
                                    :disabled="isOverBudget || !amounts[{{ $sector->id }}] || amounts[{{ $sector->id }}] <= 0"
                                    class="px-3 py-1 rounded text-xs font-medium disabled:opacity-30"
                                    style="border: 1px solid var(--accent-primary); color: var(--accent-primary);">Allocate</button>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('budget.track', $sector) }}" class="px-2 py-1 rounded text-xs" style="color: var(--accent-primary);">Track</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Existing allocations --}}
    @if($allocations->count() > 0)
    <div class="glass-card overflow-hidden mt-6">
        <div class="px-6 py-4 border-b" style="border-color: var(--border-glass);">
            <h3 class="text-sm font-semibold" style="color: var(--text-primary);">Previous Allocations</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-glass);">
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">To Sector</th>
                        <th class="px-4 py-3 text-right text-xs" style="color: var(--text-muted);">Amount</th>
                        <th class="px-4 py-3 text-center text-xs" style="color: var(--text-muted);">Status</th>
                        <th class="px-4 py-3 text-left text-xs" style="color: var(--text-muted);">Comment</th>
                        <th class="px-4 py-3 text-center text-xs" style="color: var(--text-muted);">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($allocations as $alloc)
                    <tr style="border-bottom: 1px solid var(--border-glass);">
                        <td class="px-4 py-3" style="color: var(--text-primary);">{{ $alloc->toSector->name }}</td>
                        <td class="px-4 py-3 text-right" style="color: var(--text-primary);">KES {{ number_format((float)$alloc->amount, 2) }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs" style="{{ $alloc->status === 'active' ? 'background: rgba(34,197,94,0.15); color: var(--accent-success);' : 'background: rgba(239,68,68,0.15); color: var(--accent-danger);' }}">{{ ucfirst($alloc->status) }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm" style="color: var(--text-muted);">{{ $alloc->comment ?? '—' }}</td>
                        <td class="px-4 py-3 text-center">
                            @if($alloc->status === 'active')
                            <button @click="openRevokeModal({{ $alloc->id }}, '{{ $alloc->toSector->name }}', '{{ $alloc->amount }}')"
                                class="px-3 py-1 rounded text-xs" style="border: 1px solid var(--accent-danger); color: var(--accent-danger);">Revoke</button>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Revoke Modal --}}
    <div x-show="showRevokeModal" class="fixed inset-0 z-50 flex justify-end" style="background: rgba(0,0,0,0.5);">
        <div @click.away="showRevokeModal = false" x-transition:enter="animate-slide-in-right"
            class="w-full max-w-md h-full overflow-y-auto glass-card rounded-none" style="border-left: 1px solid var(--border-glass);">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold" style="color: var(--text-primary);">Revoke Allocation</h3>
                    <button @click="showRevokeModal = false" style="color: var(--text-muted);">&times;</button>
                </div>
                <div class="glass-card p-4 mb-6" style="border-left: 3px solid var(--accent-danger);">
                    <p class="text-sm" style="color: var(--text-muted);">Sector</p>
                    <p class="font-medium" style="color: var(--text-primary);" x-text="revokeSectorName"></p>
                    <p class="text-sm mt-2" style="color: var(--text-muted);">Amount</p>
                    <p class="font-medium" style="color: var(--text-primary);">KES <span x-text="formatNumber(revokeAmount)"></span></p>
                </div>
                <label class="block text-sm font-medium mb-2" style="color: var(--text-primary);">Reason for revocation *</label>
                <textarea x-model="revokeReason" rows="4" class="w-full px-3 py-2 rounded text-sm" style="background: var(--bg-glass); border: 1px solid var(--border-glass); color: var(--text-primary);" placeholder="Minimum 10 characters..."></textarea>
                <p x-show="revokeError" class="text-xs mt-1" style="color: var(--accent-danger);" x-text="revokeError"></p>
                <div class="flex gap-3 mt-6">
                    <button @click="showRevokeModal = false" class="flex-1 px-4 py-2 rounded text-sm" style="border: 1px solid var(--border-glass); color: var(--text-muted);">Cancel</button>
                    <button @click="submitRevocation()" :disabled="revokeReason.length < 10" class="flex-1 px-4 py-2 rounded text-sm font-medium disabled:opacity-30" style="background: var(--accent-danger); color: white;">Revoke</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function allocationPage() {
    return {
        totalAvailable: {{ (float) $availableBalance }},
        amounts: {},
        comments: {},
        remainingBalance: {{ (float) $availableBalance }},
        isOverBudget: false,
        showRevokeModal: false,
        revokeAllocationId: null,
        revokeSectorName: '',
        revokeAmount: 0,
        revokeReason: '',
        revokeError: '',

        init() {
            @foreach($sectors as $sector)
            this.amounts[{{ $sector->id }}] = 0;
            this.comments[{{ $sector->id }}] = '';
            @endforeach
        },

        recalculate() {
            let pending = 0;
            Object.values(this.amounts).forEach(v => { pending += parseFloat(v) || 0; });
            this.remainingBalance = this.totalAvailable - pending;
            this.isOverBudget = this.remainingBalance < 0;
        },

        formatNumber(n) {
            return parseFloat(n || 0).toLocaleString('en-KE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },

        async submitAllocation(sectorId) {
            const amount = this.amounts[sectorId];
            const comment = this.comments[sectorId];

            if (!amount || amount <= 0) return;

            try {
                const resp = await fetch('{{ route("budget.allocate.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ to_sector_id: sectorId, amount, comment }),
                });
                const data = await resp.json();
                if (data.success) {
                    Alpine.store('toast').show('Funds allocated successfully!', 'success');
                    this.totalAvailable = parseFloat(data.new_balance);
                    this.amounts[sectorId] = 0;
                    this.comments[sectorId] = '';
                    this.recalculate();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    Alpine.store('toast').show(data.message || 'Allocation failed.', 'error');
                }
            } catch (e) {
                Alpine.store('toast').show('Network error. Please try again.', 'error');
            }
        },

        openRevokeModal(id, name, amount) {
            this.revokeAllocationId = id;
            this.revokeSectorName = name;
            this.revokeAmount = parseFloat(amount);
            this.revokeReason = '';
            this.revokeError = '';
            this.showRevokeModal = true;
        },

        async submitRevocation() {
            if (this.revokeReason.length < 10) {
                this.revokeError = 'Reason must be at least 10 characters.';
                return;
            }

            try {
                const resp = await fetch(`/budget/revoke/${this.revokeAllocationId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ reason: this.revokeReason }),
                });
                const data = await resp.json();
                if (data.success) {
                    Alpine.store('toast').show('Allocation revoked.', 'success');
                    this.showRevokeModal = false;
                    setTimeout(() => location.reload(), 1000);
                } else {
                    this.revokeError = data.message || 'Revocation failed.';
                }
            } catch (e) {
                this.revokeError = 'Network error.';
            }
        },
    };
}
</script>
@endif
@endsection
