<x-layouts.app title="Debtor details">
    <h1>Debtor Details</h1>

    <h2>Debtor Info</h2>
    <dl>
        <dt>ID</dt>
        <dd>{{ $debtor->id }}</dd>
        <dt>Name</dt>
        <dd>{{ $debtor->fname }} {{ $debtor->lname }}</dd>
        <dt>Address</dt>
        <dd>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
        <dt>Phone</dt>
        <dd>{{ $debtor->cell_no }}</dd>
        <dt>Credit Limit</dt>
        <dd>₱{{ number_format($debtor->credit_limit, 2) }}</dd>
    </dl>

    <h2>Loans</h2>
    <table>
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Type</th>
                <th scope="col">Terms</th>
                <th scope="col">Principal</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($debtor->loans as $loan)
                <tr>
                    <td><a href="{{ route('loans.show', $loan) }}">{{ $loan->id }}</a></td>
                    <td>{{ ucfirst($loan->type) }}</td>
                    <td>{{ $loan->terms }}</td>
                    <td>₱{{ number_format($loan->principal, 2) }}</td>
                    <td>{{ ucfirst($loan->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No loans found for this debtor.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p><a href="{{ route('debtor.index') }}">Back to Debtors</a></p>
</x-layouts.app>
