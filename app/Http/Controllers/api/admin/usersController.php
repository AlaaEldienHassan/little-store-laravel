<?php

namespace App\Http\Controllers\api\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class usersController extends Controller
{
    public function index()
    {
        $users = User::all();
        return response()->json([
            'message' => "users retrieved successfully",
            'data' => $users
        ], 200);
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', "max:150"],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', "min:8"],
            'role' => ['required', 'in:admin,customer']
        ]);

        $user = User::create($data);

        return response()->json([
            'message' => 'user add success',
            'data' => $user
        ], 201);

    }

    public function update(request $request, $id)
    {

        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'no data found',
                'data' => null,
            ], 404);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'string', "max:150"],
            'email' => ['sometimes', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['sometimes', 'string', "min:8"],
            'role' => ['sometimes', 'in:admin,customer']
        ]);


        $user->update($data);

        return response()->json([
            'message' => 'user updated success',
            'data' => $user
        ], 200);

    }

    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'message' => 'no data found',
                'data' => null,
            ], 404);
        }

        $user->delete();
        return response()->json([
            'message' => 'user deleted successfully',
            'data' => $user
        ], 200);
    }
}