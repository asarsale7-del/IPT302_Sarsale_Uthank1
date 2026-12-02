<x-layouts.app title="Debtors">
    <h1>Debtors</h1>
    <p>Total debtors: {{ number_format($debtors->total()) }}</p>

    <table>
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Location</th>
                <th scope="col">Occupation</th>
                <th scope="col">Credit limit</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($debtors as $debtor)
                <tr>
                    <td>{{ $debtor->lname }}, {{ $debtor->fname }}</td>
                    <td>{{ $debtor->town }}, {{ $debtor->province }}</td>
                    <td>{{ $debtor->occupation }}</td>
                    <td>₱{{ number_format($debtor->credit_limit, 2) }}</td>
                    <td><a href="{{ route('debtors.show', $debtor) }}">View</a></td>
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
