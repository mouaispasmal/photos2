<!-- Pour lancer le server sur mac : /Applications/MAMP/bin/php/php8.2.20/bin/php artisan serve -->
<!-- Ne pas commit les fichier DS.stor |  -->

<!-- Pour lancer le server sur mac : /Applications/MAMP/bin/php/php8.2.20/bin/php artisan serve -->
<!-- Ne pas commit les fichier DS.stor |  -->

<?php

use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\PhotoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route pour afficher la page d'accueil (layout de base)
// Route pour afficher la page d'accueil (layout de base)
Route::get('/', function () {
    return view('welcome'); // Page principale
})->name('home');

// Routes accessibles par tous (par exemple, la page d'accueil, la liste des albums, etc.)
Route::get('/', [AlbumController::class, 'index'])->name('albums.index');

// Routes nécessitant une authentification
Route::resource('albums', AlbumController::class);
Route::resource('photos', PhotoController::class);

// Route for attaching a tag to a photo
Route::post('photos/{photo}/tags', [TagController::class, 'attachToPhoto'])->name('tag.attach');

// Route for detaching a tag from a photo
Route::delete('photos/{photo}/tags/{tag}', [TagController::class, 'detachFromPhoto'])->name('tag.detach');



