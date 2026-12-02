@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | Lending Demo</title>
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
        <main>
            {{ $slot }}
        </main>
    </body>
</html>
