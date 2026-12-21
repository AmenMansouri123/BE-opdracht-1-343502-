<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use PDO;

class GeleverdeProductenController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Scenario 01 en 03 - Overzicht geleverde producten
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        // Startdatum en einddatum controleren
        $data = $request->validate([
            'startdatum' => [
                'nullable',
                'required_with:einddatum',
                'date_format:Y-m-d',
            ],
            'einddatum' => [
                'nullable',
                'required_with:startdatum',
                'date_format:Y-m-d',
                'after_or_equal:startdatum',
            ],
        ]);

        $startdatum = $data['startdatum'] ?? null;
        $einddatum = $data['einddatum'] ?? null;

        $resultaten = collect();

        // Alleen zoeken als beide datums zijn ingevuld
        if ($startdatum !== null && $einddatum !== null) {

            if (DB::connection()->getDriverName() === 'mysql') {

                // MySQL: Stored Procedure met PDO
                $pdo = DB::connection()->getPdo();

                $statement = $pdo->prepare(
                    'CALL GetOverzichtGeleverdeProducten(?, ?)'
                );

                $statement->bindValue(1, $startdatum, PDO::PARAM_STR);
                $statement->bindValue(2, $einddatum, PDO::PARAM_STR);

                try {
                    $statement->execute();

                    $resultaten = collect(
                        $statement->fetchAll(PDO::FETCH_OBJ)
                    );
                } finally {
                    $statement->closeCursor();
                }

            } else {

                // SQLite: voor automatische tests
                $resultaten = DB::table('productperleverancier as ppl')
                    ->join(
                        'leverancier as l',
                        'ppl.LeverancierId',
                        '=',
                        'l.Id'
                    )
                    ->join(
                        'product as p',
                        'ppl.ProductId',
                        '=',
                        'p.Id'
                    )
                    ->whereBetween('ppl.DatumLevering', [
                        $startdatum,
                        $einddatum
                    ])
                    ->select(
                        'l.Id as LeverancierId',
                        'l.Naam as NaamLeverancier',
                        'l.ContactPersoon',
                        'p.Id as ProductId',
                        'p.Naam as Productnaam'
                    )
                    ->selectRaw(
                        'SUM(ppl.Aantal) AS TotaalGeleverd'
                    )
                    ->groupBy(
                        'l.Id',
                        'l.Naam',
                        'l.ContactPersoon',
                        'p.Id',
                        'p.Naam'
                    )
                    ->orderBy('l.Naam')
                    ->orderBy('p.Naam')
                    ->get();
            }
        }

        // Pagination: maximaal 4 records per pagina
        $perPage = 4;
        $pagina = LengthAwarePaginator::resolveCurrentPage();

        $producten = new LengthAwarePaginator(
            $resultaten->forPage($pagina, $perPage)->values(),
            $resultaten->count(),
            $perPage,
            $pagina,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        // Scenario 03: geen leveringen in de gekozen periode
        $geenLeveringen = $startdatum !== null
            && $einddatum !== null
            && $resultaten->isEmpty();

        return view('geleverde-producten.index', compact(
            'producten',
            'startdatum',
            'einddatum',
            'geenLeveringen'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Scenario 02 - Specificatie geleverde producten
    |--------------------------------------------------------------------------
    */
    public function specificatie(
        Request $request,
        int $leverancierId,
        int $productId
    ) {
        // Datums valideren
        $data = $request->validate([
            'startdatum' => [
                'required',
                'date_format:Y-m-d',
            ],
            'einddatum' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:startdatum',
            ],
        ]);

        $startdatum = $data['startdatum'];
        $einddatum = $data['einddatum'];

        // Controleren of leverancier en product bestaan
        $leverancier = DB::table('leverancier')
            ->where('Id', $leverancierId)
            ->first();

        $product = DB::table('product')
            ->where('Id', $productId)
            ->first();

        abort_if(!$leverancier || !$product, 404);

        // Leveringen ophalen
        if (DB::connection()->getDriverName() === 'mysql') {

            // MySQL: Stored Procedure met PDO
            $pdo = DB::connection()->getPdo();

            $statement = $pdo->prepare(
                'CALL GetSpecificatieGeleverdeProducten(?, ?, ?, ?)'
            );

            $statement->bindValue(
                1,
                $leverancierId,
                PDO::PARAM_INT
            );

            $statement->bindValue(
                2,
                $productId,
                PDO::PARAM_INT
            );

            $statement->bindValue(
                3,
                $startdatum,
                PDO::PARAM_STR
            );

            $statement->bindValue(
                4,
                $einddatum,
                PDO::PARAM_STR
            );

            try {
                $statement->execute();

                $leveringen = collect(
                    $statement->fetchAll(PDO::FETCH_OBJ)
                );
            } finally {
                $statement->closeCursor();
            }

        } else {

            // SQLite: voor automatische tests
            $leveringen = DB::table('productperleverancier')
                ->where('LeverancierId', $leverancierId)
                ->where('ProductId', $productId)
                ->whereBetween('DatumLevering', [
                    $startdatum,
                    $einddatum
                ])
                ->orderBy('DatumLevering')
                ->orderBy('Id')
                ->get([
                    'DatumLevering',
                    'Aantal'
                ]);
        }

        // Geen leveringen gevonden
        abort_if($leveringen->isEmpty(), 404);

        // Totaal berekenen
        $totaalGeleverd = $leveringen->sum('Aantal');

        // Allergenen van het product ophalen
        $allergenen = DB::table('productperallergeen as pa')
            ->join(
                'allergeen as a',
                'pa.AllergeenId',
                '=',
                'a.Id'
            )
            ->where('pa.ProductId', $productId)
            ->pluck('a.Naam')
            ->implode(', ');

        // Gegevens naar de Blade-pagina sturen
        return view('geleverde-producten.specificatie', compact(
            'leverancier',
            'product',
            'leveringen',
            'totaalGeleverd',
            'startdatum',
            'einddatum',
            'allergenen'
        ));
    }
}
