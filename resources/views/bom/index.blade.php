<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Bill of Materials (BOM)</h2>
            <a href="{{ route('bom.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md shadow text-sm transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create BOM
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Filter Bar with Glassmorphism -->
            <div class="bg-white/80 backdrop-blur-md rounded-lg shadow-sm border border-gray-100 p-4">
                <form method="GET" action="{{ route('bom.index') }}" class="flex flex-wrap items-end gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <label for="search" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Search</label>
                        <input type="text" name="search" id="search" value="{{ $search }}" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm" placeholder="Code, name, job code...">
                    </div>
                    <div class="w-48">
                        <label for="status" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Status</label>
                        <select name="status" id="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="">All Statuses</option>
                            <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="obsolete" {{ $status === 'obsolete' ? 'selected' : '' }}>Obsolete</option>
                        </select>
                    </div>
                    <div class="w-48">
                        <label for="type" class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">BOM Type</label>
                        <select name="type" id="type" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="">All Types</option>
                            <option value="manufactured" {{ $type === 'manufactured' ? 'selected' : '' }}>Manufactured</option>
                            <option value="semi_finished" {{ $type === 'semi_finished' ? 'selected' : '' }}>Semi Finished</option>
                            <option value="phantom" {{ $type === 'phantom' ? 'selected' : '' }}>Phantom</option>
                            <option value="purchased" {{ $type === 'purchased' ? 'selected' : '' }}>Purchased</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white font-semibold py-2 px-4 rounded-md text-sm transition">
                        Filter
                    </button>
                    @if($search || $status || $type)
                        <a href="{{ route('bom.index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium py-2">Clear</a>
                    @endif
                </form>
            </div>

            <!-- List Table -->
            <div class="bg-white rounded-lg shadow overflow-hidden border border-gray-100">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">BOM Code</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">BOM Name</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Type</th>
                            <th scope="col" class="px-6 py-3.5 class text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Revision</th>
                            <th scope="col" class="px-6 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Job Code</th>
                            <th scope="col" class="px-6 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($boms as $bom)
                            @php
                                $typeColor = match($bom->bom_type) {
                                    'manufactured' => 'blue',
                                    'semi_finished' => 'teal',
                                    'phantom' => 'purple',
                                    'purchased' => 'gray',
                                    default => 'gray'
                                };
                                $statusColor = match($bom->status) {
                                    'draft' => 'gray',
                                    'active' => 'green',
                                    'obsolete' => 'red',
                                    default => 'gray'
                                };
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold font-mono text-gray-900">
                                    {{ $bom->bom_code }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 font-semibold">
                                    {{ $bom->bom_name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-{{ $typeColor }}-100 text-{{ $typeColor }}-800">
                                        {{ ucfirst(str_replace('_', ' ', $bom->bom_type)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800 border border-{{ $statusColor }}-200">
                                        {{ ucfirst($bom->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-600 font-mono">
                                    v{{ $bom->revision }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-600">
                                    {{ $bom->job_code ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-center font-medium">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('bom.show', $bom) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                        <a href="{{ route('bom.edit', $bom) }}" class="text-green-600 hover:text-green-900">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
                                    No Bills of Materials found. Get started by creating a new one!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $boms->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
