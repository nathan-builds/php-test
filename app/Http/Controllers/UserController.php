<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
  //

  function createUser(Request $request)
  {
    $userData = $request->validate([
      'email' => ["required", "email"],
      'password' => ["required"],
      'name' => ["required", "string"]
    ]);

    $user = User::create([
      'email' => $userData['email'],
      'password' => ($userData['password']),
      'name' => $userData['name']
    ]);

    return response()->json(["user" => $user, "msg" => "User created!"]);
  }
}
