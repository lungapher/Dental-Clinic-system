<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProcedureController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\InventoryCategoryController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\LabTestController;

Route::get('/', function () { return redirect('/login'); });

require __DIR__.'/auth.php';

Route::middleware(['auth','scope.branch'])->group(function() {
    Route::resource('branches', BranchController::class);
    Route::resource('patients', PatientController::class);
    Route::resource('procedures', ProcedureController::class);
    Route::resource('invoices', InvoiceController::class);
    Route::post('invoices/{invoice}/payments', [PaymentController::class, 'store'])->name('invoices.payments.store');
    Route::resource('inventory-categories', InventoryCategoryController::class);
    Route::resource('inventory-items', InventoryItemController::class);
    Route::resource('stocks', StockController::class)->only(['index','update']);
    Route::resource('lab-tests', LabTestController::class);
});
