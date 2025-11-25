<?php

use App\Http\Controllers\ArtistController;
use App\Http\Controllers\SongController;
use App\Http\Controllers\UserController;
use App\Models\Artist;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;




// Route::get("/artists/{artist}", function (Artist $artist) {
//   return response()->json($artist);
// });

Route::get("/artists/{artist}", [ArtistController::class, "getArtist"]);
Route::get("/artists/{artist}/songs", [ArtistController::class, "getArtistSongs"]);

Route::middleware(['auth:api'])->group(function () {
  Route::get("/songs", [SongController::class, "getSongs"]);
  Route::post("/songs", [SongController::class, "addSong"]);
});


Route::post("/user", [UserController::class, "createUser"]);

Route::post("/login", [AuthController::class, "login"]);
