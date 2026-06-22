<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Stock Take</h2>
            <a href="{{ route('stock-takes.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
        </div>
    </x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto">
            <form method="POST" action="{{ route('stock-takes.update', $stockTake) }}" class="bg-white rounded-lg shadow p-6">
                @csrf @method('PUT')
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Part Number</label>
                        <input type="text" name="part_number" value="{{ old('part_number', $stockTake->part_number) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">System Qty</label>
                        <input type="number" step="0.01" name="system_qty" value="{{ old('system_qty', $stockTake->system_qty) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Physical Qty</label>
                        <input type="number" step="0.01" name="physical_qty" value="{{ old('physical_qty', $stockTake->physical_qty) }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Stock Date</label>
                        <input type="date" name="stock_date" value="{{ old('stock_date', $stockTake->stock_date ? $stockTake->stock_date->format('Y-m-d') : '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-2">
                    <a href="{{ route('stock-takes.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">Cancel</a>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
