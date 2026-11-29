<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leveranciers wijzigen - Jamin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            padding: 30px;
        }

        .container {
            max-width: 1150px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e8eef5;
        }

        .btn {
            display: inline-block;
            padding: 8px 12px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .pagination {
            margin-top: 25px;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Leveranciers wijzigen</h1>

    <table>
        <thead>
            <tr>
                <th>Naam</th>
                <th>Contactpersoon</th>
                <th>Leveranciernummer</th>
                <th>Mobiel</th>
                <th>Stad</th>
                <th>Acties</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($leveranciers as $leverancier)
                <tr>
                    <td>{{ $leverancier->Naam }}</td>
                    <td>{{ $leverancier->ContactPersoon }}</td>
                    <td>{{ $leverancier->LeverancierNummer }}</td>
                    <td>{{ $leverancier->Mobiel }}</td>
                    <td>{{ $leverancier->Stad ?? '-' }}</td>
                    <td>
                        <a class="btn"
                           href="{{ route('leveranciers.show', $leverancier->Id) }}">
                            Details
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        Geen leveranciers gevonden.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        <a href="{{ $leveranciers->previousPageUrl() ?? "#" }}">Vorige</a> | Pagina {{ $leveranciers->currentPage() }} van {{ $leveranciers->lastPage() }} | <a href="{{ $leveranciers->nextPageUrl() ?? "#" }}">Volgende</a>
    </div>

    <a class="back" href="{{ route('leveranciers.index') }}">
        Terug naar leveranciers
    </a>
</div>

</body>
</html>

