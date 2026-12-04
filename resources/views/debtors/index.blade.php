<x-layouts.app title="Debtors">
    <h1>Debtors</h1>
    <p>Total debtors: {{ number_format($debtors->total()) }}</p>

    <table>
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Address</th>
                <th scope="col">Phone</th>
                <th scope="col">Credit Limit</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($debtors as $debtor)
                <tr>
                    <td><a href="{{ route('debtor.show', $debtor) }}">{{ $debtor->id }}</a></td>
                    <td>{{ $debtor->fname }} {{ $debtor->lname }}</td>
                    <td>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</td>
                    <td>{{ $debtor->cell_no }}</td>
                    <td>₱{{ number_format($debtor->credit_limit, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No debtors to display.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($debtors->hasPages())
        <nav aria-label="Pagination">
            @if ($debtors->onFirstPage())
                <span>Previous</span>
            @else
                <a href="{{ $debtors->previousPageUrl() }}">Previous</a>
            @endif

            <span> | Page {{ $debtors->currentPage() }} of {{ $debtors->lastPage() }} | </span>

            @if ($debtors->hasMorePages())
                <a href="{{ $debtors->nextPageUrl() }}">Next</a>
            @else
                <span>Next</span>
            @endif
        </nav>
    @endif
</x-layouts.app>
