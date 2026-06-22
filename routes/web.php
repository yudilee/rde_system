<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\JobOrderController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PurchaseRequisitionController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\AccountsPayableController;
use App\Http\Controllers\AccountsReceivableController;
use App\Http\Controllers\TaxInController;
use App\Http\Controllers\TaxOutController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockTakeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\NumberSequenceController;
use App\Http\Controllers\ConstantController;
use App\Http\Controllers\FifoLayerController;
use App\Http\Controllers\AverageCostController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\MaterialRequirementController;
use App\Http\Controllers\MaterialRequisitionController;
use App\Http\Controllers\RequisitionOrderController;
use App\Http\Controllers\MaterialListController;
use App\Http\Controllers\MaterialGroupController;
use App\Http\Controllers\ScheduleEmployeeController;
use App\Http\Controllers\ScheduleTemplateController;
use App\Http\Controllers\TimeHindranceController;
use App\Http\Controllers\GiroOutController;
use App\Http\Controllers\ProspectController;
use App\Http\Controllers\VisitHistoryController;
use App\Http\Controllers\AccountMappingController;
use App\Http\Controllers\ProformaController;
use App\Http\Controllers\ProformaMaterialController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\LedgerAdjustmentController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TimeRecordController;
use App\Http\Controllers\JobDeliveryController;
use App\Http\Controllers\JobDescriptionController;
use App\Http\Controllers\JobDescriptionCodeController;
use App\Http\Controllers\JobOperationController;
use App\Http\Controllers\JobUnitController;
use App\Http\Controllers\JobProfileController;
use App\Http\Controllers\UserSessionController;
use App\Http\Controllers\TimeInController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\DatabaseDocumentationController;
use App\Http\Controllers\TimelineController;
use App\Http\Controllers\DownPaymentController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\VendorPaymentController;
use App\Http\Controllers\GeneralEntryController;
use App\Http\Controllers\OtherTransactionController;
use App\Http\Controllers\TransactionReportController;
use App\Http\Controllers\PartReplacementController;
use App\Http\Controllers\GaransiFakturController;
use App\Http\Controllers\GapFakturController;
use App\Http\Controllers\VendorPeriodBalanceController;
use App\Http\Controllers\StockDifferenceController;
use App\Http\Controllers\JobMaterialController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ContractJobController;
use App\Http\Controllers\GiroInController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\JobDetailController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/production', [\App\Http\Controllers\ProductionDashboardController::class, 'index'])->name('dashboard.production');
    Route::get('/search', [\App\Http\Controllers\SearchController::class, 'search'])->name('global-search');
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    Route::resource('parts', PartController::class)->except('destroy');
    Route::get('parts/{part}/stock-history', [PartController::class, 'stockHistory'])->name('parts.stock-history');

    Route::resource('customers', CustomerController::class)->except('destroy');
    Route::resource('vendors', VendorController::class)->except('destroy');
    Route::resource('job-orders', JobOrderController::class)->except('destroy');
    Route::resource('contracts', ContractController::class)->except('destroy');
    Route::resource('bom', \App\Http\Controllers\BomController::class)->except('destroy');
    Route::resource('purchase-orders', PurchaseOrderController::class)->except('destroy');
    Route::resource('purchase-requisitions', PurchaseRequisitionController::class)->except('destroy');
    Route::post('purchase-requisitions/{purchase_requisition}/create-po', [PurchaseRequisitionController::class, 'createPo'])->name('purchase-requisitions.create-po');
    Route::post('approval-requests/{approval_request}/action', [\App\Http\Controllers\ApprovalRequestController::class, 'action'])->name('approval-requests.action');
    Route::get('transactions/print-invoice', [TransactionController::class, 'printInvoice'])->name('transactions.print-invoice');
    Route::get('transactions/print-do', [TransactionController::class, 'printDeliveryOrder'])->name('transactions.print-do');

    // --- Financial transaction routes protected by period lock ---
    Route::middleware(['period.lock'])->group(function () {
        Route::resource('transactions', TransactionController::class)->except('destroy');
        Route::resource('accounts-payable', AccountsPayableController::class)->except('destroy');
        Route::resource('accounts-receivable', AccountsReceivableController::class)->except('destroy');
        Route::resource('tax-in', TaxInController::class)->except('destroy');
        Route::resource('tax-out', TaxOutController::class)->except('destroy');
        Route::resource('vendor-payments', VendorPaymentController::class)->except('destroy');
        Route::resource('customer-payments', CustomerPaymentController::class)->except('destroy');
        Route::resource('down-payments', DownPaymentController::class)->except('destroy');
        Route::resource('ledgers', LedgerController::class)->except('destroy');
        Route::resource('ledger-adjustments', LedgerAdjustmentController::class)->except('destroy');
        Route::resource('general-entries', GeneralEntryController::class)->except('destroy');
        Route::resource('other-transactions', OtherTransactionController::class)->except('destroy');
        Route::resource('giro-in', GiroInController::class)->except('destroy');
        Route::resource('giro-out', GiroOutController::class)->except('destroy');
        Route::resource('stock-takes', StockTakeController::class)->except('destroy');
        Route::post('stock-takes/{stock_take}/post', [StockTakeController::class, 'post'])->name('stock-takes.post');
        Route::resource('goods-receipts', \App\Http\Controllers\GoodsReceiptController::class)->except('destroy');
        Route::post('goods-receipts/{goods_receipt}/post', [\App\Http\Controllers\GoodsReceiptController::class, 'post'])->name('goods-receipts.post');
    });

    Route::post('job-units/batch-destroy', [JobUnitController::class, 'batchDestroy'])->name('job-units.batch-destroy')->middleware('role:admin');
    Route::patch('job-units/{jobUnit}/status', [JobUnitController::class, 'updateStatus'])->name('job-units.update-status');
    Route::resource('employees', EmployeeController::class)->except('destroy');
    Route::resource('number-sequences', NumberSequenceController::class)->only(['index', 'edit', 'update']);
    Route::resource('constants', ConstantController::class)->only(['index', 'edit', 'update']);
    Route::resource('fifo-layers', FifoLayerController::class)->only(['index']);
    Route::resource('average-costs', AverageCostController::class)->only(['index']);
    Route::resource('activity-logs', ActivityLogController::class)->only(['index']);
    Route::resource('material-requirements', MaterialRequirementController::class)->except('destroy');
    Route::resource('material-requisitions', MaterialRequisitionController::class)->except('destroy');
    Route::resource('requisition-orders', RequisitionOrderController::class)->except('destroy');
    Route::resource('material-lists', MaterialListController::class)->except('destroy');
    Route::resource('material-groups', MaterialGroupController::class)->except('destroy');
    Route::resource('schedule-employees', ScheduleEmployeeController::class)->except('destroy');
    Route::resource('schedule-templates', ScheduleTemplateController::class)->except('destroy');
    Route::resource('time-hindrances', TimeHindranceController::class)->except('destroy');
    Route::resource('schedules', ScheduleController::class)->except('destroy');
    Route::resource('time-records', TimeRecordController::class)->except('destroy');
    Route::get('time-kiosk', [\App\Http\Controllers\TimeRecordController::class, 'kiosk'])->name('time-kiosk');
    Route::post('time-kiosk/start-stop', [\App\Http\Controllers\TimeRecordController::class, 'kioskStartStop'])->name('time-kiosk.start-stop');
    Route::post('job-deliveries/{job_delivery}/generate-invoice', [JobDeliveryController::class, 'generateInvoice'])->name('job-deliveries.generate-invoice');
    Route::resource('job-deliveries', JobDeliveryController::class)->except('destroy');
    Route::resource('job-descriptions', JobDescriptionController::class)->except('destroy');
    Route::resource('job-description-codes', JobDescriptionCodeController::class)->except('destroy');
    Route::resource('job-operations', JobOperationController::class)->except('destroy');
    Route::resource('job-units', JobUnitController::class)->except('destroy');
    Route::resource('job-profiles', JobProfileController::class)->except('destroy');
    Route::resource('user-sessions', UserSessionController::class)->except('destroy');
    Route::resource('time-in', TimeInController::class)->except('destroy');
    Route::resource('audit-logs', AuditLogController::class)->only(['index']);
    Route::resource('database-documentation', DatabaseDocumentationController::class)->except('destroy');
    Route::resource('prospects', ProspectController::class)->except('destroy');
    Route::resource('visit-history', VisitHistoryController::class)->except('destroy');
    Route::resource('account-mappings', AccountMappingController::class)->except('destroy');
    Route::resource('proformas', ProformaController::class)->except('destroy');
    Route::resource('proforma-materials', ProformaMaterialController::class)->except('destroy');
    Route::resource('transaction-reports', TransactionReportController::class)->except('destroy');
    Route::resource('part-replacements', PartReplacementController::class)->except('destroy');
    Route::resource('garansi-faktur', GaransiFakturController::class)->except('destroy');
    Route::resource('gap-faktur', GapFakturController::class)->except('destroy');
    Route::resource('vendor-period-balances', VendorPeriodBalanceController::class)->except('destroy');
    Route::resource('stock-differences', StockDifferenceController::class)->except('destroy');
    Route::resource('job-materials', JobMaterialController::class)->except('destroy');
    Route::resource('accounts', AccountController::class)->except('destroy');
    Route::resource('contract-jobs', ContractJobController::class)->except('destroy');
    Route::resource('groups', GroupController::class)->except('destroy');
    Route::resource('job-details', JobDetailController::class)->except('destroy');
    Route::get('job-orders/{jobOrder}/print-spk', [JobOrderController::class, 'printSpk'])->name('job-orders.print-spk');
    Route::post('job-orders/{jobOrder}/plan-procurement', [JobOrderController::class, 'planProcurement'])->name('job-orders.plan-procurement');
    Route::get('purchase-orders/{purchase_order}/print-po', [PurchaseOrderController::class, 'printPo'])->name('purchase-orders.print-po');

    // Timeline
    Route::post('timeline', [TimelineController::class, 'store'])->name('timeline.store');
    Route::delete('timeline/{timelineEntry}', [TimelineController::class, 'destroy'])->name('timeline.destroy');
    Route::get('timeline/{timelineEntry}/download', [TimelineController::class, 'download'])->name('timeline.download');

    // Workflow
    Route::post('workflow/transition', [\App\Http\Controllers\WorkflowController::class, 'transition'])->name('workflow.transition');

    // Production Board (Kanban)
    Route::get('production/board', [\App\Http\Controllers\ProductionBoardController::class, 'board'])->name('production.board');
    Route::post('production/board/advance', [\App\Http\Controllers\ProductionBoardController::class, 'advance'])->name('production.board.advance');
    Route::get('production/board/details/{unit}/{transition}', [\App\Http\Controllers\ProductionBoardController::class, 'getTransitionDetails'])->name('production.board.details');

    // Production Gantt
    Route::get('production/gantt', [\App\Http\Controllers\ProductionGanttController::class, 'gantt'])->name('production.gantt');

    // Production Stage Configuration Settings
    Route::get('system/production-stages', [\App\Http\Controllers\StageConfigurationController::class, 'index'])->name('system.production-stages');
    Route::post('system/production-stages', [\App\Http\Controllers\StageConfigurationController::class, 'store'])->name('system.production-stages.store');
    Route::put('system/production-stages/{stage}', [\App\Http\Controllers\StageConfigurationController::class, 'update'])->name('system.production-stages.update');
    Route::post('system/production-transitions', [\App\Http\Controllers\StageConfigurationController::class, 'storeTransition'])->name('system.production-transitions.store');
    Route::delete('system/production-transitions/{transition}', [\App\Http\Controllers\StageConfigurationController::class, 'destroyTransition'])->name('system.production-transitions.destroy');

    // Approval Workflow Settings
    Route::get('system/approval-workflows', [\App\Http\Controllers\ApprovalWorkflowConfigurationController::class, 'index'])->name('system.approval-workflows');
    Route::post('system/approval-workflows', [\App\Http\Controllers\ApprovalWorkflowConfigurationController::class, 'store'])->name('system.approval-workflows.store');
    Route::put('system/approval-workflows/{workflow}', [\App\Http\Controllers\ApprovalWorkflowConfigurationController::class, 'update'])->name('system.approval-workflows.update');
    Route::post('system/approval-workflow-steps', [\App\Http\Controllers\ApprovalWorkflowConfigurationController::class, 'storeStep'])->name('system.approval-workflows.store-step');
    Route::delete('system/approval-workflow-steps/{step}', [\App\Http\Controllers\ApprovalWorkflowConfigurationController::class, 'destroyStep'])->name('system.approval-workflows.destroy-step');

    // Period Closing
    Route::get('system/period-closing', [\App\Http\Controllers\PeriodController::class, 'index'])->name('system.period-closing');
    Route::post('system/period-closing/run', [\App\Http\Controllers\PeriodController::class, 'run'])->name('system.period-closing.run');
    Route::post('system/period-closing/close', [\App\Http\Controllers\PeriodController::class, 'close'])->name('system.period-closing.close');
    Route::get('system/period-closing/{period}/errors', [\App\Http\Controllers\PeriodController::class, 'errors'])->name('system.period-closing.errors');

    // Batch operations
    Route::post('parts/batch-delete', [PartController::class, 'batchDestroy'])->name('parts.batch-destroy')->middleware('role:admin');
    Route::post('material-requirements/batch-delete', [MaterialRequirementController::class, 'batchDestroy'])->name('material-requirements.batch-destroy')->middleware('role:admin');
    Route::post('material-requirements/batch-create-pr', [MaterialRequirementController::class, 'batchCreatePr'])->name('material-requirements.batch-create-pr');
    Route::post('material-requisitions/batch-delete', [MaterialRequisitionController::class, 'batchDestroy'])->name('material-requisitions.batch-destroy')->middleware('role:admin');
    Route::post('requisition-orders/batch-delete', [RequisitionOrderController::class, 'batchDestroy'])->name('requisition-orders.batch-destroy')->middleware('role:admin');
    Route::post('material-lists/batch-delete', [MaterialListController::class, 'batchDestroy'])->name('material-lists.batch-destroy')->middleware('role:admin');
    Route::post('material-groups/batch-delete', [MaterialGroupController::class, 'batchDestroy'])->name('material-groups.batch-destroy')->middleware('role:admin');
    Route::post('schedule-employees/batch-delete', [ScheduleEmployeeController::class, 'batchDestroy'])->name('schedule-employees.batch-destroy')->middleware('role:admin');
    Route::post('schedule-templates/batch-delete', [ScheduleTemplateController::class, 'batchDestroy'])->name('schedule-templates.batch-destroy')->middleware('role:admin');
    Route::post('time-hindrances/batch-delete', [TimeHindranceController::class, 'batchDestroy'])->name('time-hindrances.batch-destroy')->middleware('role:admin');
    Route::post('giro-out/batch-delete', [GiroOutController::class, 'batchDestroy'])->name('giro-out.batch-destroy')->middleware('role:admin');
    Route::post('prospects/batch-delete', [ProspectController::class, 'batchDestroy'])->name('prospects.batch-destroy')->middleware('role:admin');
    Route::post('account-mappings/batch-delete', [AccountMappingController::class, 'batchDestroy'])->name('account-mappings.batch-destroy')->middleware('role:admin');
    Route::post('proformas/batch-delete', [ProformaController::class, 'batchDestroy'])->name('proformas.batch-destroy')->middleware('role:admin');
    Route::post('proforma-materials/batch-delete', [ProformaMaterialController::class, 'batchDestroy'])->name('proforma-materials.batch-destroy')->middleware('role:admin');
    Route::post('ledgers/batch-delete', [LedgerController::class, 'batchDestroy'])->name('ledgers.batch-destroy')->middleware('role:admin');
    Route::post('ledger-adjustments/batch-delete', [LedgerAdjustmentController::class, 'batchDestroy'])->name('ledger-adjustments.batch-destroy')->middleware('role:admin');
    Route::post('schedules/batch-delete', [ScheduleController::class, 'batchDestroy'])->name('schedules.batch-destroy')->middleware('role:admin');
    Route::post('time-records/batch-delete', [TimeRecordController::class, 'batchDestroy'])->name('time-records.batch-destroy')->middleware('role:admin');
    Route::post('job-deliveries/batch-delete', [JobDeliveryController::class, 'batchDestroy'])->name('job-deliveries.batch-destroy')->middleware('role:admin');
    Route::post('job-descriptions/batch-delete', [JobDescriptionController::class, 'batchDestroy'])->name('job-descriptions.batch-destroy')->middleware('role:admin');
    Route::post('job-description-codes/batch-delete', [JobDescriptionCodeController::class, 'batchDestroy'])->name('job-description-codes.batch-destroy')->middleware('role:admin');
    Route::post('job-operations/batch-delete', [JobOperationController::class, 'batchDestroy'])->name('job-operations.batch-destroy')->middleware('role:admin');
    Route::post('customers/batch-delete', [CustomerController::class, 'batchDestroy'])->name('customers.batch-destroy')->middleware('role:admin');
    Route::post('vendors/batch-delete', [VendorController::class, 'batchDestroy'])->name('vendors.batch-destroy')->middleware('role:admin');
    Route::post('contracts/batch-delete', [ContractController::class, 'batchDestroy'])->name('contracts.batch-destroy')->middleware('role:admin');
    Route::post('employees/batch-delete', [EmployeeController::class, 'batchDestroy'])->name('employees.batch-destroy')->middleware('role:admin');
    Route::post('purchase-orders/batch-delete', [PurchaseOrderController::class, 'batchDestroy'])->name('purchase-orders.batch-destroy')->middleware('role:admin');
    Route::post('stock-takes/batch-delete', [StockTakeController::class, 'batchDestroy'])->name('stock-takes.batch-destroy')->middleware('role:admin');
    Route::post('job-profiles/batch-delete', [JobProfileController::class, 'batchDestroy'])->name('job-profiles.batch-destroy')->middleware('role:admin');
    Route::post('user-sessions/batch-delete', [UserSessionController::class, 'batchDestroy'])->name('user-sessions.batch-destroy')->middleware('role:admin');
    Route::post('time-in/batch-delete', [TimeInController::class, 'batchDestroy'])->name('time-in.batch-destroy')->middleware('role:admin');
    Route::post('database-documentation/batch-delete', [DatabaseDocumentationController::class, 'batchDestroy'])->name('database-documentation.batch-destroy')->middleware('role:admin');
    Route::post('down-payments/batch-delete', [DownPaymentController::class, 'batchDestroy'])->name('down-payments.batch-destroy')->middleware('role:admin');
    Route::post('customer-payments/batch-delete', [CustomerPaymentController::class, 'batchDestroy'])->name('customer-payments.batch-destroy')->middleware('role:admin');
    Route::post('vendor-payments/batch-delete', [VendorPaymentController::class, 'batchDestroy'])->name('vendor-payments.batch-destroy')->middleware('role:admin');
    Route::post('general-entries/batch-delete', [GeneralEntryController::class, 'batchDestroy'])->name('general-entries.batch-destroy')->middleware('role:admin');
    Route::post('other-transactions/batch-delete', [OtherTransactionController::class, 'batchDestroy'])->name('other-transactions.batch-destroy')->middleware('role:admin');
    Route::post('transaction-reports/batch-delete', [TransactionReportController::class, 'batchDestroy'])->name('transaction-reports.batch-destroy')->middleware('role:admin');
    Route::post('part-replacements/batch-delete', [PartReplacementController::class, 'batchDestroy'])->name('part-replacements.batch-destroy')->middleware('role:admin');
    Route::post('garansi-faktur/batch-delete', [GaransiFakturController::class, 'batchDestroy'])->name('garansi-faktur.batch-destroy')->middleware('role:admin');
    Route::post('gap-faktur/batch-delete', [GapFakturController::class, 'batchDestroy'])->name('gap-faktur.batch-destroy')->middleware('role:admin');
    Route::post('vendor-period-balances/batch-delete', [VendorPeriodBalanceController::class, 'batchDestroy'])->name('vendor-period-balances.batch-destroy')->middleware('role:admin');
    Route::post('stock-differences/batch-delete', [StockDifferenceController::class, 'batchDestroy'])->name('stock-differences.batch-destroy')->middleware('role:admin');
    Route::post('job-materials/batch-delete', [JobMaterialController::class, 'batchDestroy'])->name('job-materials.batch-destroy')->middleware('role:admin');
    Route::post('accounts/batch-delete', [AccountController::class, 'batchDestroy'])->name('accounts.batch-destroy')->middleware('role:admin');
    Route::post('contract-jobs/batch-delete', [ContractJobController::class, 'batchDestroy'])->name('contract-jobs.batch-destroy')->middleware('role:admin');
    Route::post('giro-in/batch-delete', [GiroInController::class, 'batchDestroy'])->name('giro-in.batch-destroy')->middleware('role:admin');
    Route::post('groups/batch-delete', [GroupController::class, 'batchDestroy'])->name('groups.batch-destroy')->middleware('role:admin');
    Route::post('job-details/batch-delete', [JobDetailController::class, 'batchDestroy'])->name('job-details.batch-destroy')->middleware('role:admin');
    Route::post('material-lists/batch-delete', [MaterialListController::class, 'batchDestroy'])->name('material-lists.batch-destroy')->middleware('role:admin');
    Route::post('material-requisitions/batch-delete', [MaterialRequisitionController::class, 'batchDestroy'])->name('material-requisitions.batch-destroy')->middleware('role:admin');
    Route::post('requisition-orders/batch-delete', [RequisitionOrderController::class, 'batchDestroy'])->name('requisition-orders.batch-destroy')->middleware('role:admin');

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('stock-valuation', [ReportController::class, 'stockValuation'])->name('stock-valuation');
        Route::get('purchasing', [ReportController::class, 'purchasing'])->name('purchasing');
        Route::get('sales', [ReportController::class, 'sales'])->name('sales');
        Route::get('job-costing', [ReportController::class, 'jobCosting'])->name('job-costing');
        Route::get('transaction-register', [ReportController::class, 'transactionRegister'])->name('transaction-register');
        Route::get('ap-aging', [ReportController::class, 'apAging'])->name('ap-aging');
        Route::get('ar-aging', [ReportController::class, 'arAging'])->name('ar-aging');
        Route::get('inventory-movement', [ReportController::class, 'inventoryMovement'])->name('inventory-movement');
        Route::get('general-ledger', [ReportController::class, 'generalLedger'])->name('general-ledger');
        Route::get('trial-balance', [ReportController::class, 'trialBalance'])->name('trial-balance');
        Route::get('income-statement', [ReportController::class, 'incomeStatement'])->name('income-statement');
        Route::get('balance-sheet', [ReportController::class, 'balanceSheet'])->name('balance-sheet');
        Route::get('cash-flow', [ReportController::class, 'cashFlow'])->name('cash-flow');
        Route::get('bom-cost-analysis', [ReportController::class, 'bomCostAnalysis'])->name('bom-cost-analysis');
        Route::get('vendor-performance', [ReportController::class, 'vendorPerformance'])->name('vendor-performance');
    });
});

// Admin-only routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);

    Route::delete('parts/{part}', [PartController::class, 'destroy'])->name('parts.destroy');
    Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::delete('vendors/{vendor}', [VendorController::class, 'destroy'])->name('vendors.destroy');
    Route::delete('job-orders/{jobOrder}', [JobOrderController::class, 'destroy'])->name('job-orders.destroy');
    Route::delete('contracts/{contract}', [ContractController::class, 'destroy'])->name('contracts.destroy');
    Route::delete('employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
    Route::delete('purchase-orders/{purchase_order}', [PurchaseOrderController::class, 'destroy'])->name('purchase-orders.destroy');
    Route::delete('purchase-requisitions/{purchase_requisition}', [PurchaseRequisitionController::class, 'destroy'])->name('purchase-requisitions.destroy');
    Route::delete('transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    Route::delete('stock-takes/{stock_take}', [StockTakeController::class, 'destroy'])->name('stock-takes.destroy');
    Route::delete('material-requirements/{material_requirement}', [MaterialRequirementController::class, 'destroy'])->name('material-requirements.destroy');
    Route::delete('material-requisitions/{material_requisition}', [MaterialRequisitionController::class, 'destroy'])->name('material-requisitions.destroy');
    Route::delete('requisition-orders/{requisition_order}', [RequisitionOrderController::class, 'destroy'])->name('requisition-orders.destroy');
    Route::delete('material-lists/{material_list}', [MaterialListController::class, 'destroy'])->name('material-lists.destroy');
    Route::delete('material-groups/{material_group}', [MaterialGroupController::class, 'destroy'])->name('material-groups.destroy');
    Route::delete('schedule-employees/{schedule_employee}', [ScheduleEmployeeController::class, 'destroy'])->name('schedule-employees.destroy');
    Route::delete('schedule-templates/{schedule_template}', [ScheduleTemplateController::class, 'destroy'])->name('schedule-templates.destroy');
    Route::delete('time-hindrances/{time_hindrance}', [TimeHindranceController::class, 'destroy'])->name('time-hindrances.destroy');
    Route::delete('giro-out/{giro_out}', [GiroOutController::class, 'destroy'])->name('giro-out.destroy');
    Route::delete('prospects/{prospect}', [ProspectController::class, 'destroy'])->name('prospects.destroy');
    Route::delete('visit-history/{visit_history}', [VisitHistoryController::class, 'destroy'])->name('visit-history.destroy');
    Route::delete('account-mappings/{account_mapping}', [AccountMappingController::class, 'destroy'])->name('account-mappings.destroy');
    Route::delete('proformas/{proforma}', [ProformaController::class, 'destroy'])->name('proformas.destroy');
    Route::delete('proforma-materials/{proforma_material}', [ProformaMaterialController::class, 'destroy'])->name('proforma-materials.destroy');
    Route::delete('ledgers/{ledger}', [LedgerController::class, 'destroy'])->name('ledgers.destroy');
    Route::delete('ledger-adjustments/{ledger_adjustment}', [LedgerAdjustmentController::class, 'destroy'])->name('ledger-adjustments.destroy');
    Route::delete('schedules/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
    Route::delete('time-records/{time_record}', [TimeRecordController::class, 'destroy'])->name('time-records.destroy');
    Route::delete('job-deliveries/{job_delivery}', [JobDeliveryController::class, 'destroy'])->name('job-deliveries.destroy');
    Route::delete('job-descriptions/{job_description}', [JobDescriptionController::class, 'destroy'])->name('job-descriptions.destroy');
    Route::delete('job-description-codes/{job_description_code}', [JobDescriptionCodeController::class, 'destroy'])->name('job-description-codes.destroy');
    Route::delete('job-operations/{job_operation}', [JobOperationController::class, 'destroy'])->name('job-operations.destroy');
    Route::delete('job-units/{jobUnit}', [JobUnitController::class, 'destroy'])->name('job-units.destroy');
    Route::delete('job-profiles/{jobProfile}', [JobProfileController::class, 'destroy'])->name('job-profiles.destroy');
    Route::delete('user-sessions/{userSession}', [UserSessionController::class, 'destroy'])->name('user-sessions.destroy');
    Route::delete('time-in/{timeIn}', [TimeInController::class, 'destroy'])->name('time-in.destroy');
    Route::delete('database-documentation/{databaseDocumentation}', [DatabaseDocumentationController::class, 'destroy'])->name('database-documentation.destroy');
    Route::delete('down-payments/{downPayment}', [DownPaymentController::class, 'destroy'])->name('down-payments.destroy');
    Route::delete('customer-payments/{customerPayment}', [CustomerPaymentController::class, 'destroy'])->name('customer-payments.destroy');
    Route::delete('vendor-payments/{vendorPayment}', [VendorPaymentController::class, 'destroy'])->name('vendor-payments.destroy');
    Route::delete('general-entries/{generalEntry}', [GeneralEntryController::class, 'destroy'])->name('general-entries.destroy');
    Route::delete('other-transactions/{otherTransaction}', [OtherTransactionController::class, 'destroy'])->name('other-transactions.destroy');
    Route::delete('transaction-reports/{transactionReport}', [TransactionReportController::class, 'destroy'])->name('transaction-reports.destroy');
    Route::delete('part-replacements/{partReplacement}', [PartReplacementController::class, 'destroy'])->name('part-replacements.destroy');
    Route::delete('garansi-faktur/{garansiFaktur}', [GaransiFakturController::class, 'destroy'])->name('garansi-faktur.destroy');
    Route::delete('gap-faktur/{gapFaktur}', [GapFakturController::class, 'destroy'])->name('gap-faktur.destroy');
    Route::delete('vendor-period-balances/{vendorPeriodBalance}', [VendorPeriodBalanceController::class, 'destroy'])->name('vendor-period-balances.destroy');
    Route::delete('stock-differences/{stockDifference}', [StockDifferenceController::class, 'destroy'])->name('stock-differences.destroy');
    Route::delete('job-materials/{jobMaterial}', [JobMaterialController::class, 'destroy'])->name('job-materials.destroy');
    Route::delete('accounts/{account}', [AccountController::class, 'destroy'])->name('accounts.destroy');
    Route::delete('contract-jobs/{contractJob}', [ContractJobController::class, 'destroy'])->name('contract-jobs.destroy');
    Route::delete('giro-in/{giroIn}', [GiroInController::class, 'destroy'])->name('giro-in.destroy');
    Route::delete('groups/{group}', [GroupController::class, 'destroy'])->name('groups.destroy');
    Route::delete('job-details/{jobDetail}', [JobDetailController::class, 'destroy'])->name('job-details.destroy');
    Route::delete('material-lists/{materialList}', [MaterialListController::class, 'destroy'])->name('material-lists.destroy');
    Route::delete('material-requisitions/{materialRequisition}', [MaterialRequisitionController::class, 'destroy'])->name('material-requisitions.destroy');
    Route::delete('requisition-orders/{requisitionOrder}', [RequisitionOrderController::class, 'destroy'])->name('requisition-orders.destroy');
});

// Customer Portal Routes
Route::prefix('portal')->name('portal.')->group(function () {
    Route::get('login', [\App\Http\Controllers\CustomerPortalController::class, 'showLoginForm'])->name('login');
    Route::post('login', [\App\Http\Controllers\CustomerPortalController::class, 'login'])->name('login.post');
    Route::post('logout', [\App\Http\Controllers\CustomerPortalController::class, 'logout'])->name('logout');

    Route::middleware('portal.auth')->group(function () {
        Route::get('jobs', [\App\Http\Controllers\CustomerPortalController::class, 'jobs'])->name('jobs');
        Route::get('jobs/{id}', [\App\Http\Controllers\CustomerPortalController::class, 'jobShow'])->name('jobs.show');
        Route::get('jobs/{id}/timeline', [\App\Http\Controllers\CustomerPortalController::class, 'jobTimeline'])->name('jobs.timeline');
        Route::get('invoices', [\App\Http\Controllers\CustomerPortalController::class, 'invoices'])->name('invoices');
    });
});

require __DIR__.'/auth.php';
