<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Customer: {{ $customer->customer_code }} - {{ $customer->name1 }}</h2>
            <div class="flex gap-2">
                <a href="{{ route('customers.edit', $customer) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Edit</a>
                <a href="{{ route('customers.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Basic Info</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Code</span><p class="font-mono">{{ $customer->customer_code }}</p></div>
                    <div><span class="text-gray-500 text-sm">Name 1</span><p>{{ $customer->name1 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Address 1</span><p>{{ $customer->address1_line1 }} {{ $customer->address1_line2 }}</p></div>
                    <div><span class="text-gray-500 text-sm">City / ZIP</span><p>{{ $customer->city1 }} {{ $customer->zip1 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Phone</span><p>{{ $customer->phone }}</p></div>
                    <div><span class="text-gray-500 text-sm">NPWP</span><p>{{ $customer->npwp }}</p></div>
                    <div><span class="text-gray-500 text-sm">Sales Code</span><p>{{ $customer->sales_code }}</p></div>
                </div>
            </div>

            @if($customer->name2)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Alternate Address</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div><span class="text-gray-500 text-sm">Name 2</span><p>{{ $customer->name2 }}</p></div>
                    <div><span class="text-gray-500 text-sm">Address 2</span><p>{{ $customer->address2_line1 }} {{ $customer->address2_line2 }}</p></div>
                    <div><span class="text-gray-500 text-sm">City 2 / ZIP 2</span><p>{{ $customer->city2 }} {{ $customer->zip2 }}</p></div>
                </div>
            </div>
            @endif

            @if($customer->name3)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Additional</h3>
                <div><span class="text-gray-500 text-sm">Name 3</span><p>{{ $customer->name3 }}</p></div>
            </div>
            @endif

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Contact Persons</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @if($customer->contact_person1)
                    <div><span class="text-gray-500 text-sm">Contact 1</span><p>{{ $customer->contact_person1 }} ({{ $customer->position1 }})</p></div>
                    @endif
                    @if($customer->contact_person2)
                    <div><span class="text-gray-500 text-sm">Contact 2</span><p>{{ $customer->contact_person2 }} ({{ $customer->position2 }})</p></div>
                    @endif
                    @if($customer->contact_person3)
                    <div><span class="text-gray-500 text-sm">Contact 3</span><p>{{ $customer->contact_person3 }} ({{ $customer->position3 }})</p></div>
                    @endif
                </div>
            </div>

            @if($customer->notes)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-semibold text-lg mb-4">Notes</h3>
                <p class="text-sm">{{ $customer->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
