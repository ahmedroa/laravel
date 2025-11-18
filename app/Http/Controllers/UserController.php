<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function checkUser($id)
    {
        return response()->json([
            'message' => 'User found',
            'user' => $id
        ]);
    }
}
