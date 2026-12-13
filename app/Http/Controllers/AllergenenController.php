<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use PDO;

class AllergenenController extends Controller
{
    // Scenario 01: Overzicht Allergenen bekijken
    public function index(Request $request)
    {
        // Allergenen voor de keuzelijst
        $allergenen = DB::table('allergeen')
            ->select('Id', 'Naam')
            ->orderBy('Naam')
            ->get();

        // Geselecteerd allergeen controleren
        $data = $request->validate([
            'allergeen' => ['nullable', 'integer', 'exists:allergeen,Id'],
        ]);

        $allergeenId = isset($data['allergeen'])
            ? (int) $data['allergeen']
            : null;

        // SQLite: voor automatische tests
        if (DB::connection()->getDriverName() === 'sqlite') {

            $voorraad = DB::table('magazijn')
                ->select('ProductId')
                ->selectRaw('SUM(AantalAanwezig) AS AantalAanwezig')
                ->groupBy('ProductId');

            $query = DB::table('product as p')
                ->join(
                    'productperallergeen as pa',
                    'p.Id',
                    '=',
                    'pa.ProductId'
                )
                ->join(
                    'allergeen as a',
                    'pa.AllergeenId',
                    '=',
                    'a.Id'
                )
                ->leftJoinSub(
                    $voorraad,
                    'm',
                    'p.Id',
                    '=',
                    'm.ProductId'
                )
                ->select(
                    'p.Id',
                    'p.Naam',
                    'm.AantalAanwezig'
                )
                ->selectRaw(
                    "GROUP_CONCAT(DISTINCT a.Naam) AS Allergenen"
                )
                ->selectRaw(
                    "GROUP_CONCAT(DISTINCT a.Omschrijving) AS Omschrijving"
                )
                ->groupBy(
                    'p.Id',
                    'p.Naam',
                    'm.AantalAanwezig'
                );

            // Filter op bijvoorbeeld Lactose
            if ($allergeenId !== null) {
                $query->whereExists(function ($subquery) use ($allergeenId) {
                    $subquery->selectRaw('1')
                        ->from('productperallergeen as filter_pa')
                        ->whereColumn('filter_pa.ProductId', 'p.Id')
                        ->where('filter_pa.AllergeenId', $allergeenId);
                });
            }

            $producten = $query
                ->orderBy('p.Naam')
                ->paginate(4)
                ->withQueryString();

            return view('allergenen.index', compact(
                'producten',
                'allergenen'
            ));
        }

        // MySQL: Stored Procedure met PDO
        $pdo = DB::connection()->getPdo();

        $statement = $pdo->prepare(
            'CALL GetOverzichtAllergenen(?)'
        );

        $statement->bindValue(
            1,
            $allergeenId,
            $allergeenId === null
                ? PDO::PARAM_NULL
                : PDO::PARAM_INT
        );

        $statement->execute();

        $resultaten = collect(
            $statement->fetchAll(PDO::FETCH_OBJ)
        );

        $statement->closeCursor();

        // Maximaal 4 producten per pagina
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

        return view('allergenen.index', compact(
            'producten',
            'allergenen'
        ));
    }

    // Scenario 02 en 03: Leveranciergegevens bekijken
    public function showLeverancier($productId)
    {
        // Controleren of het product bestaat
        $product = DB::table('product')
            ->where('Id', $productId)
            ->first();

        abort_if(!$product, 404);

        // SQLite: voor automatische tests
        if (DB::connection()->getDriverName() === 'sqlite') {

            $leverancier = DB::table('productperleverancier as ppl')
                ->join(
                    'leverancier as l',
                    'ppl.LeverancierId',
                    '=',
                    'l.Id'
                )
                ->leftJoin(
                    'contact as c',
                    'l.ContactId',
                    '=',
                    'c.Id'
                )
                ->where('ppl.ProductId', $productId)
                ->select(
                    'l.Id',
                    'l.Naam',
                    'l.ContactPersoon',
                    'l.LeverancierNummer',
                    'l.Mobiel',
                    'c.Straat',
                    'c.Huisnummer',
                    'c.Postcode',
                    'c.Stad'
                )
                ->orderBy('ppl.Id')
                ->first();

        } else {

            // MySQL: Stored Procedure met PDO
            $pdo = DB::connection()->getPdo();

            $statement = $pdo->prepare(
                'CALL GetLeverancierPerProduct(?)'
            );

            $statement->bindValue(
                1,
                (int) $productId,
                PDO::PARAM_INT
            );

            $statement->execute();

            $leverancier = $statement->fetch(PDO::FETCH_OBJ);

            $statement->closeCursor();
        }

        // Controleren of leverancier bestaat
        abort_if(!$leverancier, 404);

        // Scenario 03: Geen adresgegevens bekend
        $geenAdres = empty($leverancier->Straat)
            && empty($leverancier->Huisnummer)
            && empty($leverancier->Postcode)
            && empty($leverancier->Stad);

        return view('allergenen.leverancier', compact(
            'product',
            'leverancier',
            'geenAdres'
        ));
    }
}
