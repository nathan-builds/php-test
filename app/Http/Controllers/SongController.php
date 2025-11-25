<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;



class SongController extends Controller
{
  //
  function getSongs(Request $request)
  {
    logger("We have the user of");
    logger($request->user());
    $songs = Song::all();
    return response()->json($songs);
  }

  function addSong(Request $request)
  {

    logger("Creating song");
    $request->validate([
      "title" => ["required", "string"],
      "length" => ["required", "integer"],
      "artist_id" => ["required", "uuid"]
    ]);

    $song = Song::create([
      "title" => $request->input("title"),
      "length" => $request->input("length"),
      "artist_id" => $request->input("artist_id")
    ]);

    return response()->json($song);
  }
}
