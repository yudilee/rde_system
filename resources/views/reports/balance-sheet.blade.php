<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Balance Sheet</h2>
            <a href="{{ route('reports.index') }}" class="text-blue-600 hover:underline">&larr; Reports</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-end mb-4">
                    <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">Export CSV</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <h3 class="font-bold text-lg text-green-700 mb-4 border-b pb-2">Assets</h3>
                        <div class="space-y-2 text-sm">
                            <h4 class="font-semibold text-gray-800">Current Assets</h4>
                            <div class="flex justify-between pl-2">
                                <span class="text-gray-600">Cash & Bank</span>
                                <span>Rp {{ number_format($cashBalance, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between pl-2">
                                <span class="text-gray-600">Accounts Receivable</span>
                                <span>Rp {{ number_format($arBalance, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between pl-2">
                                <span class="text-gray-600">Inventory Value</span>
                                <span>Rp {{ number_format($inventoryValue, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between pl-2 border-t pt-1 font-semibold text-gray-700">
                                <span>Total Current Assets</span>
                                <span>Rp {{ number_format($currentAssets, 0, ',', '.') }}</span>
                            </div>

                            <h4 class="font-semibold text-gray-800 mt-4">Fixed Assets</h4>
                            <div class="flex justify-between pl-2">
                                <span class="text-gray-600">Equipment</span>
                                <span>Rp {{ number_format($fixedAssets, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between pl-2">
                                <span class="text-gray-600">Accumulated Depr.</span>
                                <span class="text-red-600">-Rp {{ number_format($accumulatedDepreciation, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between pl-2 border-t pt-1 font-semibold text-gray-700">
                                <span>Total Fixed Assets</span>
                                <span>Rp {{ number_format($totalFixedAssets, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between py-2 border-t-2 font-bold text-green-800 mt-4 text-base">
                                <span>Total Assets</span>
                                <span>Rp {{ number_format($totalAssets, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-bold text-lg text-red-700 mb-4 border-b pb-2">Liabilities</h3>
                        <div class="space-y-2 text-sm">
                            <h4 class="font-semibold text-gray-800">Current Liabilities</h4>
                            <div class="flex justify-between pl-2">
                                <span class="text-gray-600">Accounts Payable</span>
                                <span>Rp {{ number_format($apBalance, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between pl-2">
                                <span class="text-gray-600">Tax Payable (VAT)</span>
                                <span>Rp {{ number_format($taxPayable, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-t-2 font-bold text-red-800 mt-4 text-base">
                                <span>Total Liabilities</span>
                                <span>Rp {{ number_format($totalLiabilities, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-bold text-lg text-blue-700 mb-4 border-b pb-2">Equity</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between py-2">
                                <span class="text-gray-700">Retained Earnings</span>
                                <span>Rp {{ number_format($retainedEarnings, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-gray-700">Net Income (P&L)</span>
                                <span>Rp {{ number_format($netIncome, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between py-2 border-t-2 font-bold text-blue-800 mt-4 text-base">
                                <span>Total Equity</span>
                                <span>Rp {{ number_format($equity, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 p-4 bg-gray-50 rounded border text-sm text-gray-600">
                    <strong>Accounting Equation:</strong><br>
                    Assets (Rp {{ number_format($totalAssets, 0, ',', '.') }}) = Liabilities (Rp {{ number_format($totalLiabilities, 0, ',', '.') }}) + Equity (Rp {{ number_format($equity, 0, ',', '.') }})
                    <br><span class="text-xs">Dynamically aggregated from the General Ledger and configured Account Mappings.</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
