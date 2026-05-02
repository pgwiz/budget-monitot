@extends('layouts.app')

@section('page-title', 'Track: ' . $sector->name)

@section('content')
<div x-data="trackPage()" x-init="fetchTree({{ $sector->id }})">
    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm mb-6 flex-wrap" style="color: var(--text-muted);">
        <a href="{{ route('dashboard') }}" class="hover:underline" style="color: var(--accent-primary);">Home</a>
        @foreach($ancestors as $ancestor)
            <span>/</span>
            <a href="{{ route('budget.track', $ancestor) }}" class="hover:underline" style="color: var(--accent-primary);">{{ $ancestor->name }}</a>
        @endforeach
        <span>/</span>
        <span style="color: var(--text-primary);">{{ $sector->name }}</span>
    </nav>

    <div class="flex flex-col lg:flex-row gap-6">
        {{-- Left: Sector info --}}
        <div class="lg:w-1/3">
            <div class="glass-card p-5">
                <h2 class="text-lg font-bold mb-1" style="color: var(--text-primary);">{{ $sector->name }}</h2>
                <p class="text-xs mb-4" style="color: var(--text-muted);">Code: {{ $sector->code }}</p>

                @if($sector->responsibleUser)
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold" style="background: var(--accent-primary); color: white;">
                        {{ strtoupper(substr($sector->responsibleUser->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium" style="color: var(--text-primary);">{{ $sector->responsibleUser->name }}</p>
                        <p class="text-xs" style="color: var(--text-muted);">Responsible Officer</p>
                    </div>
                </div>
                @endif

                <button @click="window.print()" class="w-full mt-4 px-4 py-2 rounded text-sm font-medium" style="border: 1px solid var(--accent-primary); color: var(--accent-primary);">
                    Export Tree
                </button>
            </div>
        </div>

        {{-- Right: Tree diagram --}}
        <div class="lg:w-2/3">
            {{-- Loading skeleton --}}
            <template x-if="loading">
                <div class="space-y-3">
                    <div class="glass-card p-4 animate-pulse"><div class="h-4 rounded w-3/4" style="background: var(--border-glass);"></div></div>
                    <div class="glass-card p-4 animate-pulse ml-6"><div class="h-4 rounded w-2/3" style="background: var(--border-glass);"></div></div>
                    <div class="glass-card p-4 animate-pulse ml-12"><div class="h-4 rounded w-1/2" style="background: var(--border-glass);"></div></div>
                </div>
            </template>

            {{-- Tree content --}}
            <template x-if="!loading && nodes.length > 0">
                <div>
                    <template x-for="node in nodes" :key="node.id">
                        <div x-data="{ expanded: true }">
                            <div class="glass-card p-4 mb-2 cursor-pointer transition-all"
                                :class="getUtilizationBorderClass(node.utilized_pct)"
                                @click="expanded = !expanded">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <template x-if="node.children && node.children.length > 0">
                                            <svg :class="expanded ? 'rotate-90' : ''" class="w-4 h-4 transition-transform" style="color: var(--text-muted);" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                        </template>
                                        <div>
                                            <p class="font-semibold text-sm" style="color: var(--text-primary);" x-text="node.name"></p>
                                            <p class="text-xs" style="color: var(--text-muted);" x-text="'KES ' + formatNum(node.allocated) + ' allocated'"></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-semibold" :style="getUtilizationColor(node.utilized_pct)" x-text="parseFloat(node.utilized_pct).toFixed(1) + '%'"></p>
                                        <div class="w-20 h-1.5 rounded-full mt-1" style="background: var(--border-glass);">
                                            <div class="h-1.5 rounded-full transition-all" :style="'width:' + Math.min(node.utilized_pct, 100) + '%; background:' + getUtilizationRawColor(node.utilized_pct)"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <template x-if="node.children && node.children.length > 0">
                                <div x-show="expanded" x-transition class="ml-6">
                                    <template x-for="child in node.children" :key="child.id">
                                        <div x-data="{ childExpanded: true }">
                                            <div class="glass-card p-3 mb-2 cursor-pointer" :class="getUtilizationBorderClass(child.utilized_pct)" @click="childExpanded = !childExpanded">
                                                <div class="flex items-center justify-between">
                                                    <div class="flex items-center gap-2">
                                                        <template x-if="child.children && child.children.length > 0">
                                                            <svg :class="childExpanded ? 'rotate-90' : ''" class="w-3 h-3 transition-transform" style="color: var(--text-muted);" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                                        </template>
                                                        <div>
                                                            <p class="font-medium text-sm" style="color: var(--text-primary);" x-text="child.name"></p>
                                                            <p class="text-xs" style="color: var(--text-muted);" x-text="'KES ' + formatNum(child.allocated)"></p>
                                                        </div>
                                                    </div>
                                                    <span class="text-xs font-semibold" :style="getUtilizationColor(child.utilized_pct)" x-text="parseFloat(child.utilized_pct).toFixed(1) + '%'"></span>
                                                </div>
                                            </div>
                                            <template x-if="child.children && child.children.length > 0">
                                                <div x-show="childExpanded" x-transition class="ml-6">
                                                    <template x-for="grandchild in child.children" :key="grandchild.id">
                                                        <div class="glass-card p-3 mb-2" :class="getUtilizationBorderClass(grandchild.utilized_pct)">
                                                            <div class="flex items-center justify-between">
                                                                <div>
                                                                    <p class="text-sm" style="color: var(--text-primary);" x-text="grandchild.name"></p>
                                                                    <p class="text-xs" style="color: var(--text-muted);" x-text="'KES ' + formatNum(grandchild.allocated)"></p>
                                                                </div>
                                                                <span class="text-xs font-semibold" :style="getUtilizationColor(grandchild.utilized_pct)" x-text="parseFloat(grandchild.utilized_pct).toFixed(1) + '%'"></span>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </template>

            <template x-if="!loading && nodes.length === 0">
                <div class="glass-card p-8 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-3" style="color: var(--text-muted);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" /></svg>
                    <p class="text-sm" style="color: var(--text-muted);">This sector has no sub-departments</p>
                </div>
            </template>
        </div>
    </div>
</div>

<script>
function trackPage() {
    return {
        nodes: [],
        loading: true,

        async fetchTree(sectorId) {
            this.loading = true;
            try {
                const resp = await fetch(`/budget/track/${sectorId}/json`, {
                    headers: { 'Accept': 'application/json' }
                });
                this.nodes = await resp.json();
            } catch (e) {
                this.nodes = [];
            }
            this.loading = false;
        },

        formatNum(n) {
            return parseFloat(n || 0).toLocaleString('en-KE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },

        getUtilizationColor(pct) {
            pct = parseFloat(pct);
            if (pct >= 95) return 'color: var(--accent-danger);';
            if (pct >= 80) return 'color: var(--accent-secondary);';
            return 'color: var(--accent-primary);';
        },

        getUtilizationRawColor(pct) {
            pct = parseFloat(pct);
            if (pct >= 95) return 'var(--accent-danger)';
            if (pct >= 80) return 'var(--accent-secondary)';
            return 'var(--accent-primary)';
        },

        getUtilizationBorderClass(pct) {
            pct = parseFloat(pct);
            if (pct >= 95) return 'animate-pulse-red';
            return '';
        },
    };
}
</script>
@endsection
