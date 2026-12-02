<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Loans | Lentrix</title>
        <style>
            table {
                width: 100%;
                border-collapse: collapse;
            }

            th,
            td {
                border: 1px solid #999;
                padding: 8px;
            }
        </style>
    </head>
    <body>
        <nav>
            <a href="{{ route('loans.index') }}">Loans</a> |
            <a href="{{ route('debtors.index') }}">Debtors</a>
        </nav>
        <hr>

        <h1>Loans</h1>

        <form method="GET" action="{{ route('loans.index') }}">
            <label for="type">Filter Type:</label>
            <select id="type" name="type">
                <option value="">All Types</option>
                <option value="daily" @selected(request('type') === 'daily')>Daily</option>
                <option value="weekly" @selected(request('type') === 'weekly')>Weekly</option>
                <option value="monthly" @selected(request('type') === 'monthly')>Monthly</option>
            </select>
            <button type="submit">Filter</button>
        </form>

        <br>

        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Debtor</th>
                    <th scope="col">Type</th>
                    <th scope="col">Terms</th>
                    <th scope="col">Principal</th>
                    <th scope="col">Balance</th>
                    <th scope="col">#</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td>{{ $loan->id }}</td>
                        <td>{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</td>
                        <td>{{ ucfirst($loan->type) }}</td>
                        <td>{{ $loan->terms }}</td>
                        <td>{{ number_format($loan->principal, 2) }}</td>
                        <td>{{ number_format($loan->balance, 2) }}</td>
                        <td>{{ ($loans->currentPage() - 1) * $loans->perPage() + $loop->iteration }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No loans found.</td>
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
    </body>
</html>
