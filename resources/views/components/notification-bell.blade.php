<div x-data="{ open: false, count: 0, notifications: [] }" x-init="
    fetch('/notifications/unread-count').then(r => r.json()).then(d => count = d.count);
" class="relative">
    <button @click="open = !open; if(open) { fetch('/notifications').then(r => r.json()).then(d => { notifications = d; count = 0; }) }"
        class="relative p-2 rounded-lg transition-colors" style="color: var(--text-muted);"
        onmouseover="this.style.background='var(--bg-glass-hover)'"
        onmouseout="this.style.background='transparent'">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        <span x-show="count > 0" x-text="count" class="absolute -top-1 -right-1 inline-flex items-center justify-center w-4 h-4 text-xs font-bold rounded-full" style="background: var(--accent-danger); color: white;"></span>
    </button>

    <div x-show="open" @click.away="open = false" x-transition
        class="absolute right-0 mt-2 w-80 glass-card py-2 z-50 max-h-96 overflow-y-auto" style="min-width: 300px;">
        <template x-if="notifications.length === 0">
            <div class="px-4 py-6 text-center" style="color: var(--text-muted);">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p class="text-sm">You're all caught up</p>
            </div>
        </template>
        <template x-for="n in notifications" :key="n.id">
            <div class="px-4 py-3 border-b" style="border-color: var(--border-glass);">
                <p class="text-sm" style="color: var(--text-primary);" x-text="n.message"></p>
                <p class="text-xs mt-1" style="color: var(--text-muted);" x-text="n.created_at"></p>
            </div>
        </template>
    </div>
</div>
