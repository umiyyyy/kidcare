<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function getUsers()
    {
        return response()->json([
            'status' => 'success',
            'data' => User::all()
        ]);
    }

    public function addUser(Request $request)
    {
        $user = User::create($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $user
        ]);
    }
}
