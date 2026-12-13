<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

uses(RefreshDatabase::class);

beforeEach(function () {

    // Tabellen maken voor SQLite tests
    Schema::create('product', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Naam');
        $table->string('Barcode')->default('');
    });

    Schema::create('allergeen', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Naam');
        $table->string('Omschrijving')->nullable();
    });

    Schema::create('productperallergeen', function (Blueprint $table) {
        $table->increments('Id');
        $table->unsignedInteger('ProductId');
        $table->unsignedInteger('AllergeenId');
    });

    Schema::create('magazijn', function (Blueprint $table) {
        $table->increments('Id');
        $table->unsignedInteger('ProductId');
        $table->integer('AantalAanwezig')->default(0);
    });

    Schema::create('contact', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Straat')->nullable();
        $table->integer('Huisnummer')->nullable();
        $table->string('Postcode')->nullable();
        $table->string('Stad')->nullable();
    });

    Schema::create('leverancier', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Naam');
        $table->string('ContactPersoon');
        $table->string('LeverancierNummer');
        $table->string('Mobiel');
        $table->unsignedInteger('ContactId')->nullable();
    });

    Schema::create('productperleverancier', function (Blueprint $table) {
        $table->increments('Id');
        $table->unsignedInteger('ProductId');
        $table->unsignedInteger('LeverancierId');
    });

    // Allergenen
    DB::table('allergeen')->insert([
        ['Id' => 4, 'Naam' => 'Lactose', 'Omschrijving' => 'Bevat lactose'],
        ['Id' => 5, 'Naam' => 'Soja', 'Omschrijving' => 'Bevat soja'],
    ]);

    // Producten
    DB::table('product')->insert([
        ['Id' => 11, 'Naam' => 'Honingdrop', 'Barcode' => '111'],
        ['Id' => 12, 'Naam' => 'Kruis Drop', 'Barcode' => '222'],
        ['Id' => 14, 'Naam' => 'Drop ninja’s', 'Barcode' => '333'],
        ['Id' => 15, 'Naam' => 'Testproduct A', 'Barcode' => '444'],
        ['Id' => 16, 'Naam' => 'Testproduct B', 'Barcode' => '555'],
    ]);

    // Producten aan allergenen koppelen
    DB::table('productperallergeen')->insert([
        ['ProductId' => 11, 'AllergeenId' => 4],
        ['ProductId' => 12, 'AllergeenId' => 4],
        ['ProductId' => 14, 'AllergeenId' => 5],
        ['ProductId' => 15, 'AllergeenId' => 4],
        ['ProductId' => 16, 'AllergeenId' => 4],
    ]);

    // Voorraad
    DB::table('magazijn')->insert([
        ['ProductId' => 11, 'AantalAanwezig' => 100],
        ['ProductId' => 12, 'AantalAanwezig' => 200],
        ['ProductId' => 14, 'AantalAanwezig' => 300],
        ['ProductId' => 15, 'AantalAanwezig' => 400],
        ['ProductId' => 16, 'AantalAanwezig' => 500],
    ]);

    // Leverancier zonder adres
    DB::table('leverancier')->insert([
        'Id' => 7,
        'Naam' => 'Hom Ken Food',
        'ContactPersoon' => 'Hom Ken',
        'LeverancierNummer' => 'L1029234599',
        'Mobiel' => '06-23458477',
        'ContactId' => null,
    ]);

    DB::table('productperleverancier')->insert([
        'ProductId' => 14,
        'LeverancierId' => 7,
    ]);

    // Inloggen
    $this->actingAs(User::factory()->create());
});

/*
|--------------------------------------------------------------------------
| Test 1 - Happy Scenario
|--------------------------------------------------------------------------
*/

test('lactose filter toont juiste producten met maximaal vier per pagina', function () {

    $response = $this->get(route('allergenen.index', [
        'allergeen' => 4,
    ]));

    $response->assertOk();

    $response->assertSee('Honingdrop');
    $response->assertSee('Kruis Drop');
    $response->assertDontSee('Drop ninja’s');

    $producten = $response->viewData('producten');

    expect($producten->count())->toBe(4);
    expect($producten->total())->toBe(4);
});

/*
|--------------------------------------------------------------------------
| Test 2 - Unhappy Scenario
|--------------------------------------------------------------------------
*/

test('leverancier zonder adres toont juiste melding', function () {

    $response = $this->get(
        route('allergenen.leverancier', 14)
    );

    $response->assertOk();

    $response->assertSee('Hom Ken Food');

    $response->assertSee(
        'Er zijn geen adresgegevens bekend'
    );
});
