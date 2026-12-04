<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    if (! Schema::hasTable('loans')) {
        return view('welcome', [
            'loans' => new LengthAwarePaginator([], 0, 25, 1, ['path' => url('/')]),
        ]);
    }

    return app(LoanController::class)->index();
});

Route::get('/debtor', [DebtorController::class, 'index'])->name('debtor.index');
Route::get('/debtor/{debtor}', [DebtorController::class, 'show'])->name('debtor.show');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');

Route::redirect('/debtors', '/debtor')->name('debtors.index');
Route::redirect('/debtors/{debtor}', '/debtor/{debtor}')->name('debtors.show');
