<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

uses(RefreshDatabase::class);

beforeEach(function () {

    // Tabellen voor SQLite tests

    Schema::create('leverancier', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Naam');
        $table->string('ContactPersoon');
    });

    Schema::create('product', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Naam');
    });

    Schema::create('productperleverancier', function (Blueprint $table) {
        $table->increments('Id');
        $table->unsignedInteger('LeverancierId');
        $table->unsignedInteger('ProductId');
        $table->date('DatumLevering');
        $table->integer('Aantal');
    });

    Schema::create('allergeen', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Naam');
    });

    Schema::create('productperallergeen', function (Blueprint $table) {
        $table->increments('Id');
        $table->unsignedInteger('ProductId');
        $table->unsignedInteger('AllergeenId');
    });

    // Leverancier
    DB::table('leverancier')->insert([
        'Id' => 1,
        'Naam' => 'Venco',
        'ContactPersoon' => 'Bert van Linge',
    ]);

    // Producten
    DB::table('product')->insert([
        ['Id' => 1, 'Naam' => 'Mintnopjes'],
        ['Id' => 2, 'Naam' => 'Schoolkrijt'],
        ['Id' => 3, 'Naam' => 'Honingdrop'],
        ['Id' => 4, 'Naam' => 'Zure Beren'],
        ['Id' => 5, 'Naam' => 'Cola Flesjes'],
    ]);

    // Twee leveringen Mintnopjes: 23 + 21 = 44
    DB::table('productperleverancier')->insert([
        [
            'LeverancierId' => 1,
            'ProductId' => 1,
            'DatumLevering' => '2023-04-09',
            'Aantal' => 23,
        ],
        [
            'LeverancierId' => 1,
            'ProductId' => 1,
            'DatumLevering' => '2023-04-18',
            'Aantal' => 21,
        ],
        [
            'LeverancierId' => 1,
            'ProductId' => 2,
            'DatumLevering' => '2023-04-10',
            'Aantal' => 10,
        ],
        [
            'LeverancierId' => 1,
            'ProductId' => 3,
            'DatumLevering' => '2023-04-11',
            'Aantal' => 15,
        ],
        [
            'LeverancierId' => 1,
            'ProductId' => 4,
            'DatumLevering' => '2023-04-12',
            'Aantal' => 20,
        ],
        [
            'LeverancierId' => 1,
            'ProductId' => 5,
            'DatumLevering' => '2023-04-13',
            'Aantal' => 25,
        ],
    ]);

    // Allergenen Mintnopjes
    DB::table('allergeen')->insert([
        ['Id' => 1, 'Naam' => 'Gelatine'],
        ['Id' => 2, 'Naam' => 'Gluten'],
        ['Id' => 3, 'Naam' => 'AZO-Kleurstof'],
    ]);

    DB::table('productperallergeen')->insert([
        ['ProductId' => 1, 'AllergeenId' => 1],
        ['ProductId' => 1, 'AllergeenId' => 2],
        ['ProductId' => 1, 'AllergeenId' => 3],
    ]);

    // Inloggen als gebruiker
    $this->actingAs(User::factory()->create());
});

/*
|--------------------------------------------------------------------------
| Test 1 - Happy Scenario
|--------------------------------------------------------------------------
*/

test('overzicht toont Mintnopjes met totaal 44', function () {

    $response = $this->get(route('geleverde-producten.index', [
        'startdatum' => '2023-04-08',
        'einddatum' => '2023-04-19',
    ]));

    $response->assertOk();

    $response->assertSee('Mintnopjes');
    $response->assertSee('Venco');

    $producten = $response->viewData('producten');

    $mintnopjes = $producten->getCollection()
        ->firstWhere('Productnaam', 'Mintnopjes');

    expect($mintnopjes)->not->toBeNull();
    expect((int) $mintnopjes->TotaalGeleverd)->toBe(44);
});

/*
|--------------------------------------------------------------------------
| Test 2 - Specificatie
|--------------------------------------------------------------------------
*/

test('specificatie toont twee leveringen van Mintnopjes', function () {

    $response = $this->get(
        route('geleverde-producten.specificatie', [
            'leverancierId' => 1,
            'productId' => 1,
            'startdatum' => '2023-04-08',
            'einddatum' => '2023-04-19',
        ])
    );

    $response->assertOk();

    $response->assertSee('Mintnopjes');
    $response->assertSee('Gelatine');
    $response->assertSee('Gluten');
    $response->assertSee('AZO-Kleurstof');

    $leveringen = $response->viewData('leveringen');

    expect($leveringen->count())->toBe(2);

    expect($leveringen->pluck('Aantal')->map(fn ($aantal) => (int) $aantal)->all())
        ->toBe([23, 21]);

    expect((int) $response->viewData('totaalGeleverd'))
        ->toBe(44);
});

/*
|--------------------------------------------------------------------------
| Test 3 - Unhappy Scenario
|--------------------------------------------------------------------------
*/

test('geen leveringen toont juiste melding', function () {

    $response = $this->get(route('geleverde-producten.index', [
        'startdatum' => '2024-05-07',
        'einddatum' => '2025-05-14',
    ]));

    $response->assertOk();

    $response->assertSee(
        'Er zijn geen leveringen geweest van producten in deze periode'
    );

    expect($response->viewData('producten')->total())->toBe(0);
});

/*
|--------------------------------------------------------------------------
| Test 4 - Datumvalidatie
|--------------------------------------------------------------------------
*/

test('einddatum mag niet voor startdatum liggen', function () {

    $response = $this->get(route('geleverde-producten.index', [
        'startdatum' => '2023-04-19',
        'einddatum' => '2023-04-08',
    ]));

    $response->assertSessionHasErrors('einddatum');
});

/*
|--------------------------------------------------------------------------
| Test 5 - Pagination
|--------------------------------------------------------------------------
*/

test('overzicht toont maximaal vier producten per pagina', function () {

    $response = $this->get(route('geleverde-producten.index', [
        'startdatum' => '2023-04-08',
        'einddatum' => '2023-04-19',
    ]));

    $response->assertOk();

    $producten = $response->viewData('producten');

    expect($producten->count())->toBe(4);
    expect($producten->total())->toBe(5);
    expect($producten->lastPage())->toBe(2);
});
