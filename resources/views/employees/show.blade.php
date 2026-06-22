<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Employee: {{ $employee->name }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('employees.edit', $employee) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('employees.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Employee Code</span><p class="font-mono font-semibold">{{ $employee->employee_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Name</span><p>{{ $employee->name }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Title</span><p>{{ $employee->job_title ?? '-' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Created</span><p>{{ $employee->created_at ? \Carbon\Carbon::parse($employee->created_at)->format('d/m/Y') : '-' }}</p></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
