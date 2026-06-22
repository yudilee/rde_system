<button x-data="darkMode()" x-init="init" @click="toggle()" class="text-gray-500 hover:text-gray-700 focus:outline-none" title="Toggle dark mode">
    <svg x-show="!isDark" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
    <svg x-show="isDark" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
</button>

<script>
function darkMode() {
    return {
        isDark: false,
        init() {
            this.isDark = localStorage.getItem('dark-mode') === 'true';
            if (this.isDark) document.documentElement.classList.add('dark');
        },
        toggle() {
            this.isDark = !this.isDark;
            localStorage.setItem('dark-mode', this.isDark);
            document.documentElement.classList.toggle('dark', this.isDark);
        }
    };
}
</script>
