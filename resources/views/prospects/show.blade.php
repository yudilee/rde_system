<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Prospect: {{ $prospect->customer_code }} - {{ $prospect->name1 }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('prospects.edit', $prospect) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('prospects.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Basic Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Customer Code</span><p class="font-mono">{{ $prospect->customer_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Name 1</span><p>{{ $prospect->name1 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Address 1</span><p>{{ $prospect->address1_line1 }} {{ $prospect->address1_line2 }}</p></div>
                    <div><span class="text-gray-500 text-sm">City 1 / ZIP 1</span><p>{{ $prospect->city1 }} {{ $prospect->zip1 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Phone</span><p>{{ $prospect->phone }}</p></div>
                    <div><span class="text-gray-500 text-sm">Sales Code</span><p>{{ $prospect->sales_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">NPWP</span><p>{{ $prospect->npwp }}</p></div>
                </div>
            </div>

            @if($prospect->name2)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Alternate Address</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Name 2</span><p>{{ $prospect->name2 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Address 2</span><p>{{ $prospect->address2_line1 }} {{ $prospect->address2_line2 }}</p></div>
                    <div><span class="text-gray-500 text-sm">City 2 / ZIP 2</span><p>{{ $prospect->city2 }} {{ $prospect->zip2 }}</p></div>
                </div>
            </div>
            @endif

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Contact Persons</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @if($prospect->contact_person1)
                    <div><span class="text-gray-500 text-sm">Contact 1</span><p>{{ $prospect->contact_person1 }} ({{ $prospect->position1 }})</p></div>
                    @endif
                    @if($prospect->contact_person2)
                    <div><span class="text-gray-500 text-sm">Contact 2</span><p>{{ $prospect->contact_person2 }} ({{ $prospect->position2 }})</p></div>
                    @endif
                    @if($prospect->contact_person3)
                    <div><span class="text-gray-500 text-sm">Contact 3</span><p>{{ $prospect->contact_person3 }} ({{ $prospect->position3 }})</p></div>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Products & Dates</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Product 1</span><p>{{ $prospect->product1 ?? '-' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Product 2</span><p>{{ $prospect->product2 ?? '-' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Product 3</span><p>{{ $prospect->product3 ?? '-' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Last Visit Date</span><p>{{ $prospect->last_visit_date ? \Carbon\Carbon::parse($prospect->last_visit_date)->format('d/m/Y') : '-' }}</p></div>
                    <div><span class="text-gray-500 text-sm">Registration Date</span><p>{{ $prospect->registration_date ? \Carbon\Carbon::parse($prospect->registration_date)->format('d/m/Y') : '-' }}</p></div>
                </div>
            </div>

            @if($prospect->notes)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Notes</h3>
                <p class="text-sm">{{ $prospect->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
