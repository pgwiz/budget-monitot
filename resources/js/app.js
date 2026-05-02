import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Theme store
Alpine.store('theme', {
    current: localStorage.getItem('budget-monitor-theme') || 'default',
    themes: [
        { id: 'default', label: 'Blue Midnight', primary: '#2563eb' },
        { id: 'slate', label: 'Slate Dusk', primary: '#64748b' },
        { id: 'emerald', label: 'Forest Glass', primary: '#10b981' },
        { id: 'rose', label: 'Rose Noir', primary: '#f43f5e' },
    ],
    setTheme(id) {
        this.current = id;
        localStorage.setItem('budget-monitor-theme', id);
        document.documentElement.setAttribute('data-theme', id);
    },
    init() {
        document.documentElement.setAttribute('data-theme', this.current);
    },
});

// Toast store
Alpine.store('toast', {
    items: [],
    show(message, type = 'info', duration = 4000) {
        const toast = { message, type, visible: true };
        this.items.push(toast);
        setTimeout(() => {
            toast.visible = false;
            setTimeout(() => {
                this.items = this.items.filter(t => t !== toast);
            }, 300);
        }, duration);
    },
    dismiss(index) {
        if (this.items[index]) {
            this.items[index].visible = false;
        }
    },
});

Alpine.start();
