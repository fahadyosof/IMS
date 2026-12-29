<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function list()
    {
        $users = User::select(
            'id',
            'name',
            'email',
            'role',
            'created_at'
        )->latest()->get();

        return response()->json([
            'users' => $users,
        ], 200);
    }
}
