@if(session('success') || session('error'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition:leave="transition ease-in duration-500" x-transition:leave-end="opacity-0" class="fixed top-4 right-4 z-50 max-w-sm">
    <div class="{{ session('success') ? 'bg-green-500' : 'bg-red-500' }} text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-2">
        <span>{{ session('success') ?? session('error') }}</span>
        <button @click="show = false" class="ml-2 text-white/80 hover:text-white">&times;</button>
    </div>
</div>
@endif
