<x-layouts.app title="Loan details">
    <h1>Loan Details</h1>

    <dl>
        <dt>ID</dt>
        <dd>{{ $loan->id }}</dd>
        <dt>Debtor</dt>
        <dd><a href="{{ route('debtor.show', $loan->debtor) }}">{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</a></dd>
        <dt>Type</dt>
        <dd>{{ ucfirst($loan->type) }}</dd>
        <dt>Terms</dt>
        <dd>{{ $loan->terms }}</dd>
        <dt>Principal</dt>
        <dd>₱{{ number_format($loan->principal, 2) }}</dd>
        <dt>Interest Rate</dt>
        <dd>{{ $loan->interest_rate }}%</dd>
        <dt>Status</dt>
        <dd>{{ ucfirst($loan->status) }}</dd>
        <dt>Start Date</dt>
        <dd>{{ $loan->start_date }}</dd>
        <dt>End Date</dt>
        <dd>{{ $loan->end_date }}</dd>
    </dl>

    <h2>Payments</h2>
    <table>
        <thead>
            <tr>
                <th scope="col">Date</th>
                <th scope="col">OR No</th>
                <th scope="col">Payee</th>
                <th scope="col">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                <tr>
                    <td>{{ $payment->paid_at->format('Y-m-d') }}</td>
                    <td>{{ $payment->receipt_no }}</td>
                    <td>{{ $payment->payor }}</td>
                    <td>₱{{ number_format($payment->amount, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No payments recorded for this loan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p><a href="{{ route('loans.index') }}">Back to Loans</a></p>
</x-layouts.app>
