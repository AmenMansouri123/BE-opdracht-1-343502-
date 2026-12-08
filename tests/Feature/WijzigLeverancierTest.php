<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

uses(RefreshDatabase::class);

beforeEach(function () {

    // Contact tabel maken voor SQLite tests
    Schema::create('contact', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Straat', 100);
        $table->integer('Huisnummer');
        $table->string('Postcode', 10);
        $table->string('Stad', 100);
        $table->dateTime('DatumGewijzigd')->nullable();
    });

    // Leverancier tabel maken
    Schema::create('leverancier', function (Blueprint $table) {
        $table->increments('Id');
        $table->string('Naam', 100);
        $table->string('ContactPersoon', 100);
        $table->string('LeverancierNummer', 20);
        $table->string('Mobiel', 20);
        $table->unsignedInteger('ContactId');
        $table->dateTime('DatumGewijzigd')->nullable();

        $table->foreign('ContactId')
            ->references('Id')
            ->on('contact');
    });

    // Testgegevens toevoegen
    DB::table('contact')->insert([
        'Id' => 2,
        'Straat' => 'Den Dolderpad',
        'Huisnummer' => 2,
        'Postcode' => '1067RC',
        'Stad' => 'Utrecht',
    ]);

    DB::table('leverancier')->insert([
        'Id' => 2,
        'Naam' => 'Astra Sweets',
        'ContactPersoon' => 'Jasper del Monte',
        'LeverancierNummer' => 'L1029284315',
        'Mobiel' => '06-39398734',
        'ContactId' => 2,
    ]);

    // Inloggen als manager
    $manager = User::factory()->create([
        'rolename' => 'manager',
    ]);

    $this->actingAs($manager);
});

// Gegevens die we naar het formulier sturen
function gewijzigdeLeverancierGegevens(): array
{
    return [
        'Naam' => 'Astra Sweets',
        'ContactPersoon' => 'Jasper del Monte',
        'LeverancierNummer' => 'L1029284315',
        'Mobiel' => '06-39398825',
        'Straat' => 'Den Dolderlaan',
        'Huisnummer' => 2,
        'Postcode' => '1067RC',
        'Stad' => 'Utrecht',
    ];
}

/*
|--------------------------------------------------------------------------
| Test 1 - Happy Scenario
|--------------------------------------------------------------------------
*/

test('manager kan leverancier en contactgegevens wijzigen', function () {

    $response = $this->put(
        route('leveranciers.update', 2),
        gewijzigdeLeverancierGegevens()
    );

    $response->assertOk();

    $response->assertSee('De wijzigingen zijn doorgevoerd');

    $this->assertDatabaseHas('leverancier', [
        'Id' => 2,
        'Mobiel' => '06-39398825',
    ]);

    $this->assertDatabaseHas('contact', [
        'Id' => 2,
        'Straat' => 'Den Dolderlaan',
    ]);
});

/*
|--------------------------------------------------------------------------
| Test 2 - Unhappy Scenario
|--------------------------------------------------------------------------
*/

test('databasefout voorkomt opslaan van wijzigingen', function () {

    // SQLite databasefout simuleren bij contact-update
    DB::unprepared("
        CREATE TRIGGER fout_contact_update
        BEFORE UPDATE ON contact
        BEGIN
            SELECT RAISE(ABORT, 'Simulatie databasefout');
        END;
    ");

    $response = $this->put(
        route('leveranciers.update', 2),
        gewijzigdeLeverancierGegevens()
    );

    $response->assertOk();

    $response->assertSee('Wijziging mislukt');

    // Oude gegevens moeten behouden blijven
    $this->assertDatabaseHas('leverancier', [
        'Id' => 2,
        'Mobiel' => '06-39398734',
    ]);

    $this->assertDatabaseHas('contact', [
        'Id' => 2,
        'Straat' => 'Den Dolderpad',
    ]);
});
