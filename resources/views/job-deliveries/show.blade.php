<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Job Delivery: {{ $jobDelivery->delivery_number }}</h2>
            <div class="flex gap-2">
                @if(!$jobDelivery->invoice_number)
                    <form method="POST" action="{{ route('job-deliveries.generate-invoice', $jobDelivery) }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">Generate Invoice</button>
                    </form>
                @endif
                <a href="{{ route('job-deliveries.edit', $jobDelivery) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('job-deliveries.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Delivery Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-gray-500 text-sm">Delivery Number</span><p class="font-mono font-semibold">{{ $jobDelivery->delivery_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Delivery Date</span><p>{{ $jobDelivery->delivery_date ? \Carbon\Carbon::parse($jobDelivery->delivery_date)->format('d/m/Y') : '' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Accounting Date</span><p>{{ $jobDelivery->accounting_date ? \Carbon\Carbon::parse($jobDelivery->accounting_date)->format('d/m/Y') : '' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Contract Number</span><p>{{ $jobDelivery->contract_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Number</span><p class="font-mono">{{ $jobDelivery->job_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Type</span><p>{{ $jobDelivery->job_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Unit</span><p>{{ $jobDelivery->job_unit }}</p></div>
                    <div><span class="text-gray-500 text-sm">Vehicle Type</span><p>{{ $jobDelivery->vehicle_type }}</p></div>
                    <div><span class="text-gray-500 text-sm">Job Description Code</span><p>{{ $jobDelivery->job_description_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Invoice Number</span><p>{{ $jobDelivery->invoice_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Description</span><p>{{ $jobDelivery->description }}</p></div>
                    <div><span class="text-gray-500 text-sm">Chassis Number</span><p class="font-mono">{{ $jobDelivery->chassis_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Engine Number</span><p>{{ $jobDelivery->engine_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Product Number</span><p>{{ $jobDelivery->product_number }}</p></div>
                    <div><span class="text-gray-500 text-sm">Police Number</span><p>{{ $jobDelivery->police_number }}</p></div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h3 class="font-semibold text-lg mb-4">Document Workflow Links</h3>
                <x-document-links :document="$jobDelivery" />
            </div>
        </div>
    </div>
</x-app-layout>
