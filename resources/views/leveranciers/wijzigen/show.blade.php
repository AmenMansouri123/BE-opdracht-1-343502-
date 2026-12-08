<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leverancier Details - Jamin</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
        }

        h1 {
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            border: 1px solid #ddd;
            padding: 14px;
        }

        td:first-child {
            background: #f3f4f6;
            font-weight: bold;
            width: 40%;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .btn {
            padding: 10px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn-dark {
            background: #374151;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Leverancier Details</h1>

    <table>
        <tr>
            <td>Naam</td>
            <td>{{ $leverancier->Naam }}</td>
        </tr>
        <tr>
            <td>Contactpersoon</td>
            <td>{{ $leverancier->ContactPersoon }}</td>
        </tr>
        <tr>
            <td>Leveranciernummer</td>
            <td>{{ $leverancier->LeverancierNummer }}</td>
        </tr>
        <tr>
            <td>Mobiel</td>
            <td>{{ $leverancier->Mobiel }}</td>
        </tr>
        <tr>
            <td>Straatnaam</td>
            <td>{{ $leverancier->Straat }}</td>
        </tr>
        <tr>
            <td>Huisnummer</td>
            <td>{{ $leverancier->Huisnummer }}</td>
        </tr>
        <tr>
            <td>Postcode</td>
            <td>{{ $leverancier->Postcode }}</td>
        </tr>
        <tr>
            <td>Stad</td>
            <td>{{ $leverancier->Stad }}</td>
        </tr>
    </table>

    <div class="buttons">
        <a class="btn"
           href="{{ route('leveranciers.edit', $leverancier->Id) }}">
            Wijzig
        </a>

        <a class="btn btn-dark"
           href="{{ route('leveranciers.wijzigen.index') }}">
            Terug
        </a>

        <a class="btn btn-dark"
           href="{{ route('dashboard') }}">
            Home
        </a>
    </div>

</div>

</body>
</html>
