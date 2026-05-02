<div x-data="{ open: false }" class="relative">
    <button @click="open = !open" class="p-2 rounded-lg transition-colors" style="color: var(--text-muted);"
        onmouseover="this.style.background='var(--bg-glass-hover)'"
        onmouseout="this.style.background='transparent'">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
        </svg>
    </button>

    <div x-show="open" @click.away="open = false" x-transition
        class="absolute right-0 mt-2 w-48 glass-card py-2 z-50">
        <template x-for="t in $store.theme.themes" :key="t.id">
            <button @click="$store.theme.setTheme(t.id); open = false"
                class="w-full px-4 py-2 flex items-center gap-3 text-sm text-left transition-colors"
                :style="'color: var(--text-primary);'"
                onmouseover="this.style.background='var(--bg-glass-hover)'"
                onmouseout="this.style.background='transparent'">
                <span class="w-4 h-4 rounded-full inline-block border" :style="'background:' + t.primary + '; border-color: var(--border-glass);'"></span>
                <span x-text="t.label"></span>
                <svg x-show="$store.theme.current === t.id" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </button>
        </template>
    </div>
</div>
