<aside class="w-64 bg-gray-800 text-white min-h-screen flex-shrink-0 hidden lg:block">
    <div class="p-4 border-b border-gray-700">
        <a href="{{ route('dashboard') }}" class="text-xl font-bold tracking-wider">RDE System</a>
    </div>
    <nav class="p-2 space-y-1" x-data="{
        openMenus: JSON.parse(localStorage.getItem('sidebarMenus') || '{}'),
        toggle(menu) {
            this.openMenus[menu] = !this.openMenus[menu];
            localStorage.setItem('sidebarMenus', JSON.stringify(this.openMenus));
        }
    }">
        <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('dashboard') ? 'bg-gray-700' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>
        <a href="{{ route('dashboard.production') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('dashboard.production') ? 'bg-gray-700' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2z"/></svg>
            Production Dashboard
        </a>

        <div>
            <button @click="toggle('master')" class="w-full flex items-center justify-between px-3 py-2 rounded hover:bg-gray-700">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Master Data
                </span>
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openMenus['master']}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openMenus['master']" class="mt-1 space-y-1 pl-10">
                <a href="{{ route('parts.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('parts.*') ? 'bg-gray-700' : '' }}">Parts</a>
                <a href="{{ route('customers.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('customers.*') ? 'bg-gray-700' : '' }}">Customers</a>
                <a href="{{ route('vendors.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('vendors.*') ? 'bg-gray-700' : '' }}">Vendors</a>
                <a href="{{ route('employees.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('employees.*') ? 'bg-gray-700' : '' }}">Employees</a>
                <a href="{{ route('material-groups.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('material-groups.*') ? 'bg-gray-700' : '' }}">Material Groups</a>
                <a href="{{ route('account-mappings.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('account-mappings.*') ? 'bg-gray-700' : '' }}">Account Mappings</a>
                <a href="{{ route('accounts.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('accounts.*') ? 'bg-gray-700' : '' }}">Accounts</a>
                <a href="{{ route('groups.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('groups.*') ? 'bg-gray-700' : '' }}">Groups</a>
            </div>
        </div>

        <div>
            <button @click="toggle('jobs')" class="w-full flex items-center justify-between px-3 py-2 rounded hover:bg-gray-700">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Jobs
                </span>
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openMenus['jobs']}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openMenus['jobs']" class="mt-1 space-y-1 pl-10">
                <a href="{{ route('job-orders.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('job-orders.*') ? 'bg-gray-700' : '' }}">Job Orders</a>
                <a href="{{ route('job-units.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('job-units.*') ? 'bg-gray-700' : '' }}">Job Units</a>
                <a href="{{ route('contracts.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('contracts.*') ? 'bg-gray-700' : '' }}">Contracts</a>
                <a href="{{ route('job-deliveries.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('job-deliveries.*') ? 'bg-gray-700' : '' }}">Job Deliveries</a>
                <a href="{{ route('job-descriptions.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('job-descriptions.*') ? 'bg-gray-700' : '' }}">Job Descriptions</a>
                <a href="{{ route('job-description-codes.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('job-description-codes.*') ? 'bg-gray-700' : '' }}">Job Desc Codes</a>
                <a href="{{ route('job-operations.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('job-operations.*') ? 'bg-gray-700' : '' }}">Job Operations</a>
                <a href="{{ route('job-profiles.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('job-profiles.*') ? 'bg-gray-700' : '' }}">Job Profiles</a>
                <a href="{{ route('job-materials.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('job-materials.*') ? 'bg-gray-700' : '' }}">Job Materials</a>
                <a href="{{ route('job-details.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('job-details.*') ? 'bg-gray-700' : '' }}">Job Details</a>
                <a href="{{ route('contract-jobs.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('contract-jobs.*') ? 'bg-gray-700' : '' }}">Contract Jobs</a>
            </div>
        </div>

        <div>
            <button @click="toggle('purchasing')" class="w-full flex items-center justify-between px-3 py-2 rounded hover:bg-gray-700">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Purchasing
                </span>
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openMenus['purchasing']}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openMenus['purchasing']" class="mt-1 space-y-1 pl-10">
                <a href="{{ route('purchase-requisitions.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('purchase-requisitions.*') ? 'bg-gray-700' : '' }}">Requisitions</a>
                <a href="{{ route('purchase-orders.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('purchase-orders.*') ? 'bg-gray-700' : '' }}">Purchase Orders</a>
                <a href="{{ route('goods-receipts.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('goods-receipts.*') ? 'bg-gray-700' : '' }}">Goods Receipts</a>
                <a href="{{ route('material-requisitions.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('material-requisitions.*') ? 'bg-gray-700' : '' }}">Material Requisitions</a>
                <a href="{{ route('requisition-orders.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('requisition-orders.*') ? 'bg-gray-700' : '' }}">Requisition Orders</a>
                <a href="{{ route('material-requirements.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('material-requirements.*') ? 'bg-gray-700' : '' }}">Material Requirements</a>
                <a href="{{ route('material-lists.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('material-lists.*') ? 'bg-gray-700' : '' }}">Material Lists</a>
                <a href="{{ route('transaction-reports.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('transaction-reports.*') ? 'bg-gray-700' : '' }}">Transaction Reports</a>
            </div>
        </div>

        <div>
            <button @click="toggle('inventory')" class="w-full flex items-center justify-between px-3 py-2 rounded hover:bg-gray-700">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Inventory
                </span>
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openMenus['inventory']}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openMenus['inventory']" class="mt-1 space-y-1 pl-10">
                <a href="{{ route('transactions.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('transactions.*') ? 'bg-gray-700' : '' }}">Transactions</a>
                <a href="{{ route('stock-takes.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('stock-takes.*') ? 'bg-gray-700' : '' }}">Stock Take</a>
                <a href="{{ route('fifo-layers.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('fifo-layers.*') ? 'bg-gray-700' : '' }}">FIFO Layers</a>
                <a href="{{ route('average-costs.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('average-costs.*') ? 'bg-gray-700' : '' }}">Average Costs</a>
                <a href="{{ route('stock-differences.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('stock-differences.*') ? 'bg-gray-700' : '' }}">Stock Differences</a>
                <a href="{{ route('part-replacements.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('part-replacements.*') ? 'bg-gray-700' : '' }}">Part Replacements</a>
            </div>
        </div>

        <div>
            <button @click="toggle('scheduling')" class="w-full flex items-center justify-between px-3 py-2 rounded hover:bg-gray-700">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Scheduling
                </span>
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openMenus['scheduling']}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openMenus['scheduling']" class="mt-1 space-y-1 pl-10">
                <a href="{{ route('schedules.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('schedules.*') ? 'bg-gray-700' : '' }}">Job Schedule</a>
                <a href="{{ route('time-records.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('time-records.*') ? 'bg-gray-700' : '' }}">Time Recording</a>
                <a href="{{ route('schedule-templates.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('schedule-templates.*') ? 'bg-gray-700' : '' }}">Schedule Templates</a>
                <a href="{{ route('schedule-employees.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('schedule-employees.*') ? 'bg-gray-700' : '' }}">Schedule Employees</a>
                <a href="{{ route('time-hindrances.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('time-hindrances.*') ? 'bg-gray-700' : '' }}">Time Hindrances</a>
                <a href="{{ route('time-in.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('time-in.*') ? 'bg-gray-700' : '' }}">Time In</a>
            </div>
        </div>

        <div>
            <button @click="toggle('sales')" class="w-full flex items-center justify-between px-3 py-2 rounded hover:bg-gray-700">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Sales & CRM
                </span>
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openMenus['sales']}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openMenus['sales']" class="mt-1 space-y-1 pl-10">
                <a href="{{ route('prospects.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('prospects.*') ? 'bg-gray-700' : '' }}">Prospects</a>
                <a href="{{ route('visit-history.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('visit-history.*') ? 'bg-gray-700' : '' }}">Visit History</a>
                <a href="{{ route('proformas.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('proformas.*') ? 'bg-gray-700' : '' }}">Proformas</a>
            </div>
        </div>

        <div>
            <button @click="toggle('finance')" class="w-full flex items-center justify-between px-3 py-2 rounded hover:bg-gray-700">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Finance
                </span>
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openMenus['finance']}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openMenus['finance']" class="mt-1 space-y-1 pl-10">
                <a href="{{ route('accounts-payable.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('accounts-payable.*') ? 'bg-gray-700' : '' }}">AP</a>
                <a href="{{ route('accounts-receivable.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('accounts-receivable.*') ? 'bg-gray-700' : '' }}">AR</a>
                <a href="{{ route('tax-in.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('tax-in.*') ? 'bg-gray-700' : '' }}">Tax In</a>
                <a href="{{ route('tax-out.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('tax-out.*') ? 'bg-gray-700' : '' }}">Tax Out</a>
                <a href="{{ route('giro-out.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('giro-out.*') ? 'bg-gray-700' : '' }}">Giro Out</a>
                <a href="{{ route('giro-in.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('giro-in.*') ? 'bg-gray-700' : '' }}">Giro In</a>
                <a href="{{ route('ledgers.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('ledgers.*') ? 'bg-gray-700' : '' }}">Ledgers</a>
                <a href="{{ route('ledger-adjustments.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('ledger-adjustments.*') ? 'bg-gray-700' : '' }}">Ledger Adjustments</a>
                <a href="{{ route('down-payments.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('down-payments.*') ? 'bg-gray-700' : '' }}">Down Payments</a>
                <a href="{{ route('customer-payments.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('customer-payments.*') ? 'bg-gray-700' : '' }}">Customer Payments</a>
                <a href="{{ route('vendor-payments.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('vendor-payments.*') ? 'bg-gray-700' : '' }}">Vendor Payments</a>
                <a href="{{ route('general-entries.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('general-entries.*') ? 'bg-gray-700' : '' }}">General Entries</a>
                <a href="{{ route('other-transactions.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('other-transactions.*') ? 'bg-gray-700' : '' }}">Other Transactions</a>
                <a href="{{ route('garansi-faktur.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('garansi-faktur.*') ? 'bg-gray-700' : '' }}">Garansi Faktur</a>
                <a href="{{ route('gap-faktur.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('gap-faktur.*') ? 'bg-gray-700' : '' }}">Gap Faktur</a>
                <a href="{{ route('vendor-period-balances.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('vendor-period-balances.*') ? 'bg-gray-700' : '' }}">Vendor Period Balances</a>
            </div>
        </div>

        <div>
            <button @click="toggle('reports')" class="w-full flex items-center justify-between px-3 py-2 rounded hover:bg-gray-700">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Reports
                </span>
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openMenus['reports']}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openMenus['reports']" class="mt-1 space-y-1 pl-10">
                <a href="{{ route('reports.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('reports.index') ? 'bg-gray-700' : '' }}">All Reports</a>
                <a href="{{ route('reports.stock-valuation') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('reports.stock-valuation') ? 'bg-gray-700' : '' }}">Stock Valuation</a>
                <a href="{{ route('reports.purchasing') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('reports.purchasing') ? 'bg-gray-700' : '' }}">Purchasing</a>
                <a href="{{ route('reports.sales') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('reports.sales') ? 'bg-gray-700' : '' }}">Sales</a>
                <a href="{{ route('reports.job-costing') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('reports.job-costing') ? 'bg-gray-700' : '' }}">Job Costing</a>
                <a href="{{ route('reports.transaction-register') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('reports.transaction-register') ? 'bg-gray-700' : '' }}">Transaction Register</a>
                <a href="{{ route('reports.ap-aging') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('reports.ap-aging') ? 'bg-gray-700' : '' }}">AP Aging</a>
                <a href="{{ route('reports.ar-aging') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('reports.ar-aging') ? 'bg-gray-700' : '' }}">AR Aging</a>
                <a href="{{ route('reports.inventory-movement') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('reports.inventory-movement') ? 'bg-gray-700' : '' }}">Inventory Movement</a>
            </div>
        </div>

        <a href="{{ route('activity-logs.index') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('activity-logs.*') ? 'bg-gray-700' : '' }}">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Activity Log
        </a>

        <div>
            <button @click="toggle('settings')" class="w-full flex items-center justify-between px-3 py-2 rounded hover:bg-gray-700">
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Settings
                </span>
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openMenus['settings']}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div class="mt-1 space-y-1 pl-10" x-show="openMenus['settings']">
                <a href="{{ route('system.approval-workflows') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('system.approval-workflows*') ? 'bg-gray-700' : '' }}">Approval Workflows</a>
                <a href="{{ route('system.period-closing') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('system.period-closing*') ? 'bg-gray-700' : '' }}">Period Closing</a>
                <a href="{{ route('number-sequences.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('number-sequences.*') ? 'bg-gray-700' : '' }}">Number Sequences</a>
                <a href="{{ route('constants.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('constants.*') ? 'bg-gray-700' : '' }}">Constants</a>
                <a href="{{ route('user-sessions.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('user-sessions.*') ? 'bg-gray-700' : '' }}">User Sessions</a>
                <a href="{{ route('audit-logs.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('audit-logs.*') ? 'bg-gray-700' : '' }}">Audit Logs</a>
                <a href="{{ route('database-documentation.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('database-documentation.*') ? 'bg-gray-700' : '' }}">Database Docs</a>
                @can('admin')
                <a href="{{ route('users.index') }}" class="block px-3 py-2 text-sm rounded hover:bg-gray-700 {{ request()->routeIs('users.*') ? 'bg-gray-700' : '' }}">Users</a>
                @endcan
            </div>
        </div>
    </nav>
</aside>
