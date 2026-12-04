<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Contracts\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::query()
            ->with('debtor')
            ->orderBy('id')
            ->paginate(25);

        return view('loans.index', compact('loans'));
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor');

        $payments = Payment::query()
            ->whereHas('paidPaymentSchedules.paymentSchedule', function ($query) use ($loan) {
                $query->where('loan_id', $loan->id);
            })
            ->orderBy('paid_at')
            ->orderBy('id')
            ->get();

        return view('loans.show', compact('loan', 'payments'));
    }
}
