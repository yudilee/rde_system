<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Material List: {{ $materialList->voucher_number ?? $materialList->id }}</h2>
            <a href="{{ route('material-lists.edit', $materialList) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <tbody class="divide-y divide-gray-200">
                        @foreach([
                            ['Job#', $materialList->job_number],
                            ['Job Type', $materialList->job_type],
                            ['Part#', $materialList->part_number],
                            ['Quantity', $materialList->quantity],
                            ['Voucher#', $materialList->voucher_number],
                            ['Voucher Date', $materialList->voucher_date ? \Carbon\Carbon::parse($materialList->voucher_date)->format('d/m/Y') : ''],
                            ['Group Code', $materialList->group_code],
                            ['Status', $materialList->status],
                        ] as [$label, $value])
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-gray-500 w-1/3">{{ $label }}</td>
                            <td class="px-4 py-3 text-sm">{{ $value ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
