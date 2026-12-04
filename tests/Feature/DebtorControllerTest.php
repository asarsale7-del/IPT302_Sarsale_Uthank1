<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DebtorControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_debtors_are_listed_with_the_requested_columns_and_paginated(): void
    {
        $debtorId = $this->insertDebtor();
        for ($number = 2; $number <= 26; $number++) {
            $this->insertDebtor($number);
        }

        $this->get(route('debtor.index'))
            ->assertOk()
            ->assertSeeText('Total debtors: 26')
            ->assertSeeText('ID')
            ->assertSeeText('Name')
            ->assertSeeText('Address')
            ->assertSeeText('Phone')
            ->assertSeeText('Credit Limit')
            ->assertSeeText((string) $debtorId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Poblacion, Dauis, Bohol')
            ->assertSeeText('09000000001')
            ->assertSeeText('30,000.00')
            ->assertSee('page=2');
    }

    public function test_debtor_details_show_their_loans(): void
    {
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $this->get(route('debtor.show', $debtorId))
            ->assertOk()
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Loans')
            ->assertSeeText((string) $loanId)
            ->assertSeeText('Daily')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_loans_are_listed_with_the_requested_columns_and_detail_links(): void
    {
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('ID')
            ->assertSeeText('Debtor Name')
            ->assertSeeText('Type')
            ->assertSeeText('Terms')
            ->assertSeeText('Principal')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('6,500.00')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_loan_details_show_payments_linked_through_paid_schedules(): void
    {
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $scheduleId = DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => '2026-02-01',
            'payable' => 1000,
            'principal' => 900,
            'interest' => 100,
            'balance' => 5600,
        ]);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 12345,
            'paid_at' => '2026-02-01 10:30:00',
            'method' => 'cash',
            'amount' => 1000,
            'payor' => 'Ana Reyes',
        ]);
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => 1000,
            'principal' => 900,
            'interest' => 100,
        ]);

        $this->get(route('loans.show', $loanId))
            ->assertOk()
            ->assertSeeText('Payments')
            ->assertSeeText('2026-02-01')
            ->assertSeeText('12345')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('1,000.00');
    }

    public function test_missing_debtors_and_loans_return_not_found(): void
    {
        $this->get(route('debtor.show', 1))->assertNotFound();
        $this->get(route('loans.show', 1))->assertNotFound();
    }

    private function insertDebtor(int $number = 1): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => "ana{$number}@example.test",
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'daily',
            'principal' => 6500,
            'terms' => 60,
            'interest_rate' => 15,
            'start_date' => '2026-01-01',
            'end_date' => '2026-03-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }
}
