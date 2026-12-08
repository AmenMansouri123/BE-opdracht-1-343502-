<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class LeverancierController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | User Story 1 - Overzicht Leveranciers
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            // MySQL Stored Procedure
            $leveranciers = collect(
                DB::select('CALL GetLeveranciersOverzicht()')
            );
        } else {
            // SQLite voor automatische tests
            $leveranciers = DB::table('leverancier as l')
                ->leftJoin(
                    'productperleverancier as ppl',
                    'l.Id',
                    '=',
                    'ppl.LeverancierId'
                )
                ->select(
                    'l.Id',
                    'l.Naam',
                    'l.ContactPersoon',
                    'l.LeverancierNummer',
                    'l.Mobiel'
                )
                ->selectRaw(
                    'COUNT(DISTINCT ppl.ProductId) as AantalProducten'
                )
                ->groupBy(
                    'l.Id',
                    'l.Naam',
                    'l.ContactPersoon',
                    'l.LeverancierNummer',
                    'l.Mobiel'
                )
                ->orderByDesc('AantalProducten')
                ->get();
        }

        return view('leveranciers.index', compact('leveranciers'));
    }

    /*
    |--------------------------------------------------------------------------
    | Opdracht 3 - Overzicht leveranciers wijzigen
    |--------------------------------------------------------------------------
    */

    public function wijzigenIndex()
    {
        // Leveranciers ophalen met hun contactgegevens
        $leveranciers = DB::table('leverancier as l')
            ->leftJoin(
                'contact as c',
                'l.ContactId',
                '=',
                'c.Id'
            )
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
            ->orderBy('l.Id')
            ->paginate(4);

        return view(
            'leveranciers.wijzigen.index',
            compact('leveranciers')
        );
        
    }
    /*
|--------------------------------------------------------------------------
| Opdracht 3 - Leverancier Details
|--------------------------------------------------------------------------
*/

public function show($id)
{
    $leverancier = DB::table('leverancier as l')
        ->leftJoin('contact as c', 'l.ContactId', '=', 'c.Id')
        ->where('l.Id', $id)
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
        ->first();

    if (!$leverancier) {
        abort(404);
    }

    return view('leveranciers.wijzigen.show', compact('leverancier'));
}

/*
|--------------------------------------------------------------------------
| Opdracht 3 - Leverancier wijzigen formulier
|--------------------------------------------------------------------------
*/

public function edit($id)
{
    $leverancier = DB::table('leverancier as l')
        ->leftJoin('contact as c', 'l.ContactId', '=', 'c.Id')
        ->where('l.Id', $id)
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
        ->first();

    if (!$leverancier) {
        abort(404);
    }

    return view('leveranciers.wijzigen.edit', compact('leverancier'));
}

/*
|--------------------------------------------------------------------------
| Opdracht 3 - Leveranciergegevens opslaan
|--------------------------------------------------------------------------
*/


public function update(Request $request, $id)
{
    // Alleen een manager mag leveranciers wijzigen
    /** @var \App\Models\User|null $user */
    $user = $request->user();

    abort_unless(
        $user !== null && $user->rolename === 'manager',
        403,
        'Alleen een manager mag leveranciers wijzigen.'
    );

    // Formuliergegevens controleren
    $gegevens = $request->validate([
        'Naam' => ['required', 'string', 'max:100'],
        'ContactPersoon' => ['required', 'string', 'max:100'],
        'LeverancierNummer' => ['required', 'string', 'max:20'],
        'Mobiel' => ['required', 'string', 'max:20'],
        'Straat' => ['required', 'string', 'max:100'],
        'Huisnummer' => ['required', 'integer', 'min:1'],
        'Postcode' => ['required', 'string', 'max:10'],
        'Stad' => ['required', 'string', 'max:100'],
    ]);

    $leverancier = DB::table('leverancier')
        ->where('Id', $id)
        ->first();

    if (!$leverancier) {
        abort(404);
    }

    try {
        // Alleen voor lokale demonstratie van Unhappy Scenario
if (app()->environment('local') && (int) $id === 5) {
    throw new \Illuminate\Database\QueryException(
        DB::getDefaultConnection(),
        'CALL WijzigLeverancier',
        [],
        new \PDOException('Test: databasefout')
    );
}
        if (DB::connection()->getDriverName() === 'mysql') {

            /*
            |--------------------------------------------------------------------------
            | MySQL - Stored Procedure
            |--------------------------------------------------------------------------
            */

            DB::statement(
                'CALL WijzigLeverancier(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $gegevens['Naam'],
                    $gegevens['ContactPersoon'],
                    $gegevens['LeverancierNummer'],
                    $gegevens['Mobiel'],
                    $gegevens['Straat'],
                    $gegevens['Huisnummer'],
                    $gegevens['Postcode'],
                    $gegevens['Stad'],
                ]
            );

        } else {

            /*
            |--------------------------------------------------------------------------
            | SQLite - Automatische tests
            |--------------------------------------------------------------------------
            */

            DB::transaction(function () use ($id, $gegevens) {

                $leverancier = DB::table('leverancier')
                    ->where('Id', $id)
                    ->lockForUpdate()
                    ->first();

                if (!$leverancier || !$leverancier->ContactId) {
                    abort(404);
                }

                $contact = DB::table('contact')
                    ->where('Id', $leverancier->ContactId)
                    ->lockForUpdate()
                    ->first();

                if (!$contact) {
                    abort(404);
                }

                DB::table('leverancier')
                    ->where('Id', $id)
                    ->update([
                        'Naam' => $gegevens['Naam'],
                        'ContactPersoon' => $gegevens['ContactPersoon'],
                        'LeverancierNummer' => $gegevens['LeverancierNummer'],
                        'Mobiel' => $gegevens['Mobiel'],
                        'DatumGewijzigd' => now(),
                    ]);

                DB::table('contact')
                    ->where('Id', $leverancier->ContactId)
                    ->update([
                        'Straat' => $gegevens['Straat'],
                        'Huisnummer' => $gegevens['Huisnummer'],
                        'Postcode' => $gegevens['Postcode'],
                        'Stad' => $gegevens['Stad'],
                        'DatumGewijzigd' => now(),
                    ]);
            });
        }

        // Happy Scenario
        return view('leveranciers.wijzigen.resultaat', [
            'leverancierId' => $id,
            'succes' => true,
            'melding' => 'De wijzigingen zijn doorgevoerd',
        ]);

    } catch (QueryException $e) {

        report($e);

        // Unhappy Scenario
        return view('leveranciers.wijzigen.resultaat', [
            'leverancierId' => $id,
            'succes' => false,
            'melding' => 'Door een technische storing is het niet mogelijk de wijziging door te voeren. Probeer het op een later moment nog eens.',
        ]);
    }
}

    /*
    |--------------------------------------------------------------------------
    | User Story 1 - Geleverde producten
    |--------------------------------------------------------------------------
    */

    public function producten($id)
    {
        $leverancier = DB::table('leverancier')
            ->where('Id', $id)
            ->first();

        if (!$leverancier) {
            abort(404);
        }

        if (DB::connection()->getDriverName() === 'mysql') {
            // MySQL Stored Procedure met parameter
            $producten = collect(
                DB::select('CALL GetGeleverdeProducten(?)', [$id])
            );
        } else {
            // SQLite voor automatische tests
            $producten = DB::table('productperleverancier as ppl')
                ->join('product as p', 'ppl.ProductId', '=', 'p.Id')
                ->leftJoin('magazijn as m', 'p.Id', '=', 'm.ProductId')
                ->where('ppl.LeverancierId', $id)
                ->select(
                    'p.Id',
                    'p.Naam',
                    'm.VerpakkingsEenheid',
                    'm.AantalAanwezig'
                )
                ->selectRaw(
                    'MAX(ppl.DatumLevering) as LaatsteLevering'
                )
                ->groupBy(
                    'p.Id',
                    'p.Naam',
                    'm.VerpakkingsEenheid',
                    'm.AantalAanwezig'
                )
                ->orderByDesc('m.AantalAanwezig')
                ->get();
        }

        return view('leveranciers.producten', compact(
            'leverancier',
            'producten'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | User Story 2 - Levering formulier
    |--------------------------------------------------------------------------
    */

    public function createLevering($leverancierId, $productId)
    {
        $leverancier = DB::table('leverancier')
            ->where('Id', $leverancierId)
            ->first();

        if (!$leverancier) {
            abort(404);
        }

        $product = DB::table('productperleverancier as ppl')
            ->join('product as p', 'p.Id', '=', 'ppl.ProductId')
            ->where('ppl.LeverancierId', $leverancierId)
            ->where('ppl.ProductId', $productId)
            ->select('p.Id', 'p.Naam', 'p.IsActief')
            ->first();

        if (!$product) {
            abort(404);
        }

        return view('leveranciers.levering', compact(
            'leverancier',
            'product'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | User Story 2 - Nieuwe levering opslaan
    |--------------------------------------------------------------------------
    */

    public function storeLevering(
        Request $request,
        $leverancierId,
        $productId
    ) {
        // Controle van formuliergegevens
        $gegevens = $request->validate([
            'aantal' => ['required', 'integer', 'min:1'],
            'datum' => ['required', 'date'],
        ]);

        // Controle of product bij leverancier hoort
        $product = DB::table('product as p')
            ->join(
                'productperleverancier as ppl',
                'p.Id',
                '=',
                'ppl.ProductId'
            )
            ->where('p.Id', $productId)
            ->where('ppl.LeverancierId', $leverancierId)
            ->select('p.Id', 'p.Naam', 'p.IsActief')
            ->first();

        if (!$product) {
            abort(404);
        }

        /*
        |--------------------------------------------------------------------------
        | MySQL - Stored Procedure
        |--------------------------------------------------------------------------
        */

        if (DB::connection()->getDriverName() === 'mysql') {
            try {
                // Transactie wordt door de procedure beheerd
                DB::statement(
                    'CALL VoegNieuweLeveringToe(?, ?, ?, ?)',
                    [
                        $leverancierId,
                        $productId,
                        $gegevens['aantal'],
                        $gegevens['datum'],
                    ]
                );
            } catch (QueryException $e) {
                // Product kan ondertussen inactief zijn geworden
                if (
                    $e->getCode() === '45000' &&
                    str_contains(
                        $e->getMessage(),
                        'Product is niet actief'
                    )
                ) {
                    $product = DB::table('product')
                        ->where('Id', $productId)
                        ->first();

                    return view('leveranciers.inactief', [
                        'product' => $product,
                        'leverancierId' => $leverancierId,
                    ]);
                }

                report($e);

                return back()
                    ->withErrors([
                        'levering' => 'De levering kon niet worden opgeslagen.',
                    ])
                    ->withInput();
            }
        } else {

            /*
            |--------------------------------------------------------------------------
            | SQLite - Automatische Laravel tests
            |--------------------------------------------------------------------------
            */

            $resultaat = DB::transaction(function () use (
                $leverancierId,
                $productId,
                $gegevens
            ) {
                $product = DB::table('product')
                    ->where('Id', $productId)
                    ->lockForUpdate()
                    ->first();

                if (!$product) {
                    abort(404);
                }

                $levering = DB::table('productperleverancier')
                    ->where('LeverancierId', $leverancierId)
                    ->where('ProductId', $productId)
                    ->lockForUpdate()
                    ->first();

                if (!$levering) {
                    abort(404);
                }

                if (!(bool) $product->IsActief) {
                    return 'inactief';
                }

                $magazijn = DB::table('magazijn')
                    ->where('ProductId', $productId)
                    ->lockForUpdate()
                    ->first();

                if (!$magazijn) {
                    abort(404, 'Geen magazijnrecord gevonden.');
                }

                $nu = now();

                DB::table('magazijn')
                    ->where('Id', $magazijn->Id)
                    ->update([
                        'AantalAanwezig' =>
                            ($magazijn->AantalAanwezig ?? 0)
                            + $gegevens['aantal'],
                        'DatumGewijzigd' => $nu,
                    ]);

                DB::table('productperleverancier')
                    ->where('Id', $levering->Id)
                    ->update([
                        'DatumLevering' => $nu->toDateString(),
                        'DatumEerstVolgendeLevering' =>
                            $gegevens['datum'],
                        'DatumGewijzigd' => $nu,
                    ]);

                return 'opgeslagen';
            });

            if ($resultaat === 'inactief') {
                return view('leveranciers.inactief', [
                    'product' => $product,
                    'leverancierId' => $leverancierId,
                ]);
            }
        }

        return redirect()
            ->route('leveranciers.producten', $leverancierId)
            ->with(
                'success',
                'De nieuwe levering is opgeslagen.'
            );
    }
}
