<?php

use App\Http\Controllers\AllergenenController;
use App\Http\Controllers\GeleverdeProductenController;
use App\Http\Controllers\LeverancierController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [ProductController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Routes voor ingelogde gebruikers
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Magazijn overzicht
    |--------------------------------------------------------------------------
    */

    Route::get('/producten',
        [ProductController::class, 'index'])
        ->name('producten.index');

    /*
    |--------------------------------------------------------------------------
    | Leverantie informatie
    |--------------------------------------------------------------------------
    */

    Route::get('/producten/{id}/levering-info',
        [ProductController::class, 'leveringInfo'])
        ->name('producten.leveringInfo');

    /*
    |--------------------------------------------------------------------------
    | Allergenen informatie
    |--------------------------------------------------------------------------
    */

    Route::get('/producten/{id}/allergenen-info',
        [ProductController::class, 'allergenenInfo'])
        ->name('producten.allergenenInfo');

    /*
    |--------------------------------------------------------------------------
    | Opdracht 4 - Overzicht Allergenen
    |--------------------------------------------------------------------------
    */

    Route::get('/allergenen',
        [AllergenenController::class, 'index'])
        ->name('allergenen.index');

    Route::get('/allergenen/{productId}/leverancier',
        [AllergenenController::class, 'showLeverancier'])
        ->name('allergenen.leverancier');

    /*
    |--------------------------------------------------------------------------
    | Opdracht 5 - Overzicht geleverde producten
    |--------------------------------------------------------------------------
    */

    // Scenario 01 en 03: Overzicht en filteren op periode
    Route::get('/geleverde-producten',
        [GeleverdeProductenController::class, 'index'])
        ->name('geleverde-producten.index');

    // Scenario 02: Specificatie geleverde producten
    Route::get('/geleverde-producten/{leverancierId}/{productId}/specificatie',
        [GeleverdeProductenController::class, 'specificatie'])
        ->name('geleverde-producten.specificatie');

    /*
    |--------------------------------------------------------------------------
    | User Story 1 - Overzicht Leveranciers
    |--------------------------------------------------------------------------
    */

    Route::get('/leveranciers',
        [LeverancierController::class, 'index'])
        ->name('leveranciers.index');

    /*
    |--------------------------------------------------------------------------
    | Opdracht 3 - Wijzigen Leveranciers
    |--------------------------------------------------------------------------
    */

    // Overzicht leveranciers met maximaal 4 per pagina
    Route::get('/leveranciers/wijzigen',
        [LeverancierController::class, 'wijzigenIndex'])
        ->name('leveranciers.wijzigen.index');

    // Leverancier details bekijken
    Route::get('/leveranciers/{id}/details',
        [LeverancierController::class, 'show'])
        ->name('leveranciers.show');

    // Formulier leverancier wijzigen
    Route::get('/leveranciers/{id}/wijzigen',
        [LeverancierController::class, 'edit'])
        ->name('leveranciers.edit');

    // Gewijzigde leverancier opslaan
    Route::put('/leveranciers/{id}',
        [LeverancierController::class, 'update'])
        ->name('leveranciers.update');

    /*
    |--------------------------------------------------------------------------
    | User Story 1 - Geleverde producten
    |--------------------------------------------------------------------------
    */

    Route::get('/leveranciers/{id}/producten',
        [LeverancierController::class, 'producten'])
        ->name('leveranciers.producten');

    /*
    |--------------------------------------------------------------------------
    | User Story 2 - Levering product formulier
    |--------------------------------------------------------------------------
    */

    Route::get('/leveranciers/{leverancierId}/producten/{productId}/levering',
        [LeverancierController::class, 'createLevering'])
        ->name('leveranciers.levering.create');

    /*
    |--------------------------------------------------------------------------
    | User Story 2 - Nieuwe levering opslaan
    |--------------------------------------------------------------------------
    */

    Route::post('/leveranciers/{leverancierId}/producten/{productId}/levering',
        [LeverancierController::class, 'storeLevering'])
        ->name('leveranciers.levering.store');

});

/*
|--------------------------------------------------------------------------
| Authentication routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
