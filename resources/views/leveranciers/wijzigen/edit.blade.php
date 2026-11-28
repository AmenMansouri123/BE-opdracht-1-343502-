<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wijzig Leveranciergegevens - Jamin</title>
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

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input {
            box-sizing: border-box;
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 10px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-dark {
            background: #374151;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Wijzig Leveranciergegevens</h1>

    <form method="POST"
          action="{{ route('leveranciers.update', $leverancier->Id) }}">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="Naam">Naam</label>
            <input id="Naam" type="text" name="Naam"
                   value="{{ old('Naam', $leverancier->Naam) }}"
                   maxlength="100" required>
            @error('Naam')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="ContactPersoon">Contactpersoon</label>
            <input id="ContactPersoon" type="text" name="ContactPersoon"
                   value="{{ old('ContactPersoon', $leverancier->ContactPersoon) }}"
                   maxlength="100" required>
            @error('ContactPersoon')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="LeverancierNummer">Leveranciernummer</label>
            <input id="LeverancierNummer" type="text" name="LeverancierNummer"
                   value="{{ old('LeverancierNummer', $leverancier->LeverancierNummer) }}"
                   maxlength="20" required>
            @error('LeverancierNummer')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="Mobiel">Mobiel</label>
            <input id="Mobiel" type="text" name="Mobiel"
                   value="{{ old('Mobiel', $leverancier->Mobiel) }}"
                   maxlength="20" required>
            @error('Mobiel')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="Straat">Straatnaam</label>
            <input id="Straat" type="text" name="Straat"
                   value="{{ old('Straat', $leverancier->Straat) }}"
                   maxlength="100" required>
            @error('Straat')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="Huisnummer">Huisnummer</label>
            <input id="Huisnummer" type="number" name="Huisnummer"
                   value="{{ old('Huisnummer', $leverancier->Huisnummer) }}"
                   min="1" required>
            @error('Huisnummer')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="Postcode">Postcode</label>
            <input id="Postcode" type="text" name="Postcode"
                   value="{{ old('Postcode', $leverancier->Postcode) }}"
                   maxlength="10" required>
            @error('Postcode')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="Stad">Stad</label>
            <input id="Stad" type="text" name="Stad"
                   value="{{ old('Stad', $leverancier->Stad) }}"
                   maxlength="100" required>
            @error('Stad')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="buttons">
            <button type="submit" class="btn">Sla op</button>

            <a class="btn btn-dark"
               href="{{ route('leveranciers.show', $leverancier->Id) }}">
                Terug
            </a>

            <a class="btn btn-dark"
               href="{{ route('dashboard') }}">
                Home
            </a>
        </div>
    </form>
</div>

</body>
</html>
