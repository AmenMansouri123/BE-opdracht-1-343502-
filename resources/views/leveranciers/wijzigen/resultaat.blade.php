<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="refresh"
          content="3;url={{ route('leveranciers.show', $leverancierId) }}">

    <title>Wijziging leverancier - Jamin</title>
</head>
<body style="font-family: Arial; text-align: center; padding: 80px;">

    <h1>{{ $succes ? 'Wijziging geslaagd' : 'Wijziging mislukt' }}</h1>

    <p>{{ $melding }}</p>

    <p>Je gaat over 3 seconden terug naar de leverancier.</p>

    <a href="{{ route('leveranciers.show', $leverancierId) }}">
        Terug naar leverancier
    </a>

</body>
</html>