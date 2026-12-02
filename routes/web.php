<?php

use App\Http\Controllers\DebtorController;
use App\Models\Loan;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;

$loansPage = function () {
    if (! Schema::hasTable('loans')) {
        $loans = new LengthAwarePaginator([], 0, 25, 1, [
            'path' => url('/loans'),
            'pageName' => 'page',
        ]);

        return view('welcome', ['loans' => $loans]);
    }

    $query = Loan::query()
        ->with(['debtor', 'paymentSchedules'])
        ->latest('id');

    if (request()->filled('type')) {
        $query->where('type', request('type'));
    }

    $loans = $query->paginate(25)->withQueryString();

    return view('welcome', ['loans' => $loans]);
};

Route::get('/', $loansPage);
Route::get('/loans', $loansPage)->name('loans.index');

Route::resource('debtors', DebtorController::class)->only(['index', 'show']);
