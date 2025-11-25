<?php

namespace App\Http\Controllers;

use App\Events\ArtistsRetrieved;
use Illuminate\Http\Request;
use App\Models\Artist;
use App\Models\Song;

class ArtistController extends Controller
{
  //

  function getArtist(Request $request, Artist $artist)
  {
    ArtistsRetrieved::dispatch("Hey! All artists being fetched.");
    return response()->json($artist);

  }

  function getArtistSongs(Request $request, Artist $artist){

    try{
       $songs = $artist ->songs;

      foreach($songs as $song){
        echo($song->length);
        logger($song->length);
      }


      return response()->json($songs);
    }
    catch(\Throwable $err){

    }
  }
}
