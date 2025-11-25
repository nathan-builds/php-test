<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
  //

  function login(Request $request)
  {
    $credentials = $request->validate([
      'email' => ["required", "email"],
      'password' => ["required"]
    ]);

    $user = User::where('email', $credentials['email'])->first();
    logger($user);
    if ($user === null) {
      $res = ["msg" => "Could not find email"];
      return response()->json(["msg" => "Could not find email"], 404);
    }

    if (!Auth::attempt($credentials)) {
      return response()->json(["msg" => "Invalid credentials for login"], 404);
    }
    $token =  $user->createToken("A baller token")->accessToken;
    return response()->json(["token" => $token]);
  }
}
