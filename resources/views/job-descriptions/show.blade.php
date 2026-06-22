<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Description: {{ $jobDescription->code }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('job-descriptions.edit', $jobDescription) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('job-descriptions.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Job Description Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Code</span><p class="font-mono font-semibold">{{ $jobDescription->code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Description</span><p>{{ $jobDescription->description }}</p></div>
                    <div><span class="text-gray-500 text-sm">Long Description</span><p>{{ $jobDescription->long_description }}</p></div>
                    <div><span class="text-gray-500 text-sm">Unit Price</span><p>{{ number_format($jobDescription->unit_price, 2) }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Operations</h3>
                @if($operations->count() > 0)
                <table class="min-w-full divide-y divide-gray-200">
                    <thead><tr><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Sequence</th><th class="text-left text-xs font-medium text-gray-500 uppercase py-2">Operation Code</th><th class="text-right text-xs font-medium text-gray-500 uppercase py-2">Work Hours</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($operations as $op)
                        <tr class="even:bg-gray-50"><td class="py-2 text-sm">{{ $op->sequence_number }}</td><td class="py-2 text-sm font-mono">{{ $op->operation_code }}</td><td class="py-2 text-sm text-right">{{ number_format($op->work_hours, 1) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <p class="text-gray-500 text-sm">No operations found.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
