<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Song extends Model
{
  /** @use HasFactory<\Database\Factories\SongFactory> */
  use HasFactory;
  use HasUuids;

  protected  $fillable = [
    "title",
    "length",
    "artist_id"
  ];


  public function getArtist(): BelongsTo
  {
    return $this->belongsTo(Artist::class);
  }
}
