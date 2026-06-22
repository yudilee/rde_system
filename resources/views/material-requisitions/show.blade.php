<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Material Requisition: {{ $materialRequisition->requisition_number }}</h2>
            <a href="{{ route('material-requisitions.edit', $materialRequisition) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <tbody class="divide-y divide-gray-200">
                        @foreach([
                            ['Requisition#', $materialRequisition->requisition_number],
                            ['Part#', $materialRequisition->part_number],
                            ['Quantity', $materialRequisition->quantity],
                            ['Job#', $materialRequisition->job_number],
                            ['Job Type', $materialRequisition->job_type],
                            ['Job Unit', $materialRequisition->job_unit],
                            ['Group Code', $materialRequisition->group_code],
                            ['Sequence', $materialRequisition->sequence],
                            ['Requisition Date', $materialRequisition->requisition_date ? \Carbon\Carbon::parse($materialRequisition->requisition_date)->format('d/m/Y') : ''],
                            ['Status', $materialRequisition->status],
                            ['Printed', $materialRequisition->printed ? 'Yes' : 'No'],
                            ['Notes', $materialRequisition->notes],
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
