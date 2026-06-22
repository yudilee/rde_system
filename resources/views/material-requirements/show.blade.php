<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Material Requirement: {{ $materialRequirement->requisition_number }}</h2>
            <a href="{{ route('material-requirements.edit', $materialRequirement) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <tbody class="divide-y divide-gray-200">
                        @foreach([
                            ['Requisition#', $materialRequirement->requisition_number],
                            ['Part#', $materialRequirement->part_number],
                            ['Quantity', $materialRequirement->quantity],
                            ['Job#', $materialRequirement->job_number],
                            ['Job Type', $materialRequirement->job_type],
                            ['Job Unit', $materialRequirement->job_unit],
                            ['Group Code', $materialRequirement->group_code],
                            ['Sequence', $materialRequirement->sequence],
                            ['Requisition Date', $materialRequirement->requisition_date ? \Carbon\Carbon::parse($materialRequirement->requisition_date)->format('d/m/Y') : ''],
                            ['Status', $materialRequirement->status],
                            ['Printed', $materialRequirement->printed ? 'Yes' : 'No'],
                            ['Notes', $materialRequirement->notes],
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
