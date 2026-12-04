<x-layouts.app title="Loans">
    <h1>Loans</h1>

    <table>
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Debtor Name</th>
                <th scope="col">Type</th>
                <th scope="col">Terms</th>
                <th scope="col">Principal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td><a href="{{ route('loans.show', $loan) }}">{{ $loan->id }}</a></td>
                    <td>{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</td>
                    <td>{{ ucfirst($loan->type) }}</td>
                    <td>{{ $loan->terms }}</td>
                    <td>₱{{ number_format($loan->principal, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No loans found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($loans->hasPages())
        <nav aria-label="Pagination">
            @if ($loans->onFirstPage())
                <span>Previous</span>
            @else
                <a href="{{ $loans->previousPageUrl() }}">Previous</a>
            @endif

            <span> | Page {{ $loans->currentPage() }} of {{ $loans->lastPage() }} | </span>

            @if ($loans->hasMorePages())
                <a href="{{ $loans->nextPageUrl() }}">Next</a>
            @else
                <span>Next</span>
            @endif
        </nav>
    @endif
</x-layouts.app>
