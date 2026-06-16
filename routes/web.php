<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanySettingController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\VatSettingController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('invoices.index');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/settings', [CompanySettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [CompanySettingController::class, 'update'])->name('settings.update');

    Route::get('/vat-settings', [VatSettingController::class, 'edit'])->name('vat.edit');
    Route::put('/vat-settings', [VatSettingController::class, 'update'])->name('vat.update');

    Route::resource('buyers', BuyerController::class);
    Route::resource('invoices', InvoiceController::class);
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

require __DIR__.'/auth.php';