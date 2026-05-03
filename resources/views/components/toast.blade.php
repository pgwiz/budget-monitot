<div x-data x-init="
    @if(session('success'))
        $store.toast.show('{{ session('success') }}', 'success');
    @endif
    @if(session('error'))
        $store.toast.show('{{ session('error') }}', 'error');
    @endif
" class="fixed bottom-4 right-4 z-50 space-y-2">
    <template x-for="(t, i) in $store.toast.items" :key="i">
        <div x-show="t.visible" x-transition:enter="animate-slide-in-right"
            class="glass-card px-4 py-3 flex items-center gap-3 min-w-[300px]"
            :style="'border-left: 3px solid ' + (t.type === 'success' ? 'var(--accent-success)' : t.type === 'error' ? 'var(--accent-danger)' : t.type === 'warning' ? 'var(--accent-secondary)' : 'var(--accent-primary)')">
            <p class="text-sm flex-1" style="color: var(--text-primary);" x-text="t.message"></p>
            <button @click="$store.toast.dismiss(i)" class="text-xs" style="color: var(--text-muted);">&times;</button>
        </div>
    </template>
</div>
