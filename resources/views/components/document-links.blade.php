@props(['document'])

@php
    $linkedTo = \App\Models\DocumentLink::getLinkedTo($document); // Upstream (documents this was created from/linked to)
    $linkedFrom = \App\Models\DocumentLink::getLinkedFrom($document); // Downstream (documents created from this)

    $cMap = [
        'gray' => 'bg-gray-100 text-gray-800 border border-gray-200',
        'blue' => 'bg-blue-100 text-blue-800 border border-blue-200',
        'amber' => 'bg-amber-100 text-amber-800 border border-amber-200',
        'orange' => 'bg-orange-100 text-orange-800 border border-orange-200',
        'green' => 'bg-green-100 text-green-800 border border-green-200',
        'teal' => 'bg-teal-100 text-teal-800 border border-teal-200',
        'red' => 'bg-red-100 text-red-800 border border-red-200',
        'indigo' => 'bg-indigo-100 text-indigo-800 border border-indigo-200',
        'purple' => 'bg-purple-100 text-purple-800 border border-purple-200',
    ];
@endphp

@if(count($linkedTo) > 0 || count($linkedFrom) > 0)
<div class="bg-white rounded-lg shadow border border-gray-100 overflow-hidden mb-6">
    <div class="p-4 bg-gray-50 border-b border-gray-100">
        <h3 class="font-semibold text-gray-700 flex items-center gap-2">
            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            Related ERP Documents (Workflow Chain)
        </h3>
    </div>
    
    <div class="p-4 space-y-4">
        <!-- Upstream Documents (Source) -->
        @if(count($linkedTo) > 0)
        <div>
            <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Source / Upstream</h4>
            <ul class="space-y-2">
                @foreach($linkedTo as $link)
                    @php
                        $sourceDoc = $link->fromDocument();
                    @endphp
                    @if($sourceDoc)
                    <li class="flex items-center justify-between p-2 bg-gray-50 rounded-md border border-gray-100 hover:bg-gray-100 transition">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold uppercase px-2 py-0.5 rounded bg-gray-200 text-gray-700">
                                {{ $link->getFromTypeLabel() }}
                            </span>
                            <span class="text-sm font-medium text-gray-900">
                                {{ $sourceDoc->voucher_number ?? $sourceDoc->contract_number ?? $sourceDoc->job_number ?? '#' . $sourceDoc->id }}
                            </span>
                            @if(method_exists($sourceDoc, 'getStateLabel'))
                                @php
                                    $sColor = $sourceDoc->getStateColor();
                                    $sC = $cMap[$sColor] ?? $cMap['gray'];
                                @endphp
                                <span class="text-xs px-1.5 py-0.5 rounded-full font-medium {{ $sC }}">
                                    {{ $sourceDoc->getStateLabel() }}
                                </span>
                            @endif
                        </div>
                        <div>
                            @php
                                $routeName = match(get_class($sourceDoc)) {
                                    \App\Models\JobOrder::class => 'job-orders.show',
                                    \App\Models\Contract::class => 'contracts.show',
                                    \App\Models\PurchaseRequisition::class => 'purchase-requisitions.show',
                                    \App\Models\PurchaseOrderHeader::class => 'purchase-orders.show',
                                    \App\Models\AccountsPayable::class => 'accounts-payable.show',
                                    \App\Models\AccountsReceivable::class => 'accounts-receivable.show',
                                    \App\Models\Proforma::class => 'proformas.show',
                                    default => null
                                };
                            @endphp
                            @if($routeName)
                            <a href="{{ route($routeName, $sourceDoc->id) }}" class="text-xs text-blue-600 hover:underline font-semibold flex items-center gap-1">
                                View
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            @endif
                        </div>
                    </li>
                    @endif
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Downstream Documents (Target) -->
        @if(count($linkedFrom) > 0)
        <div>
            <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Chained / Downstream</h4>
            <ul class="space-y-2">
                @foreach($linkedFrom as $link)
                    @php
                        $targetDoc = $link->toDocument();
                    @endphp
                    @if($targetDoc)
                    <li class="flex items-center justify-between p-2 bg-gray-50 rounded-md border border-gray-100 hover:bg-gray-100 transition">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold uppercase px-2 py-0.5 rounded bg-gray-200 text-gray-700">
                                {{ $link->getToTypeLabel() }}
                            </span>
                            <span class="text-sm font-medium text-gray-900">
                                {{ $targetDoc->voucher_number ?? $targetDoc->contract_number ?? $targetDoc->job_number ?? '#' . $targetDoc->id }}
                            </span>
                            @if(method_exists($targetDoc, 'getStateLabel'))
                                @php
                                    $tColor = $targetDoc->getStateColor();
                                    $tC = $cMap[$tColor] ?? $cMap['gray'];
                                @endphp
                                <span class="text-xs px-1.5 py-0.5 rounded-full font-medium {{ $tC }}">
                                    {{ $targetDoc->getStateLabel() }}
                                </span>
                            @endif
                        </div>
                        <div>
                            @php
                                $routeName = match(get_class($targetDoc)) {
                                    \App\Models\JobOrder::class => 'job-orders.show',
                                    \App\Models\Contract::class => 'contracts.show',
                                    \App\Models\PurchaseRequisition::class => 'purchase-requisitions.show',
                                    \App\Models\PurchaseOrderHeader::class => 'purchase-orders.show',
                                    \App\Models\AccountsPayable::class => 'accounts-payable.show',
                                    \App\Models\AccountsReceivable::class => 'accounts-receivable.show',
                                    \App\Models\Proforma::class => 'proformas.show',
                                    default => null
                                };
                            @endphp
                            @if($routeName)
                            <a href="{{ route($routeName, $targetDoc->id) }}" class="text-xs text-blue-600 hover:underline font-semibold flex items-center gap-1">
                                View
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                            @endif
                        </div>
                    </li>
                    @endif
                @endforeach
            </ul>
        </div>
        @endif
    </div>
</div>
@endif
