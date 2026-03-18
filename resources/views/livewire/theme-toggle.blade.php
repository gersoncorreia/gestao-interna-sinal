<div x-data="{ 
    theme: localStorage.getItem('theme') || 'dark',
    toggle() {
        this.theme = this.theme === 'dark' ? 'light' : 'dark';
        localStorage.setItem('theme', this.theme);
        if (this.theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }
}" x-init="
    if (theme === 'dark') {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
">
    <button @click="toggle" class="p-2 text-[var(--text-muted)] hover:text-primary transition-all duration-300 rounded-lg bg-[var(--bg-main)] border border-[var(--border-main)] shadow-sm flex items-center justify-center">
        <!-- Sun Icon (shows when dark) -->
        <template x-if="theme === 'dark'">
            <svg class="w-5 h-5 animate-zoom-in" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M16.95 17.95l.707.707M7.05 7.05l.707.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
            </svg>
        </template>
        <!-- Moon Icon (shows when light) -->
        <template x-if="theme === 'light'">
            <svg class="w-5 h-5 animate-fade-in-up" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
            </svg>
        </template>
    </button>
</div>
