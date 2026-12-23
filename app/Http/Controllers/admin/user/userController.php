<?php

namespace App\Http\Controllers\admin\user;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class userController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', "max:150"],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', "min:8"],
            'role' => ['required', 'in:admin,customer']
        ]);

        user::create($data);
        return redirect()->route('users.index.admin')->with('success', 'تم اضافه مستخدم بنجاح');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'name' => ['required', 'string', "max:150"],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', "min:8"],
            'role' => ['required', 'in:admin,customer']
        ]);

        $user->update($data);
        return redirect()->route('users.index.admin')->with('success', 'تم تعديل بيانات المستخدم بنجاح');

    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index.admin')->with('success', 'تم مسح المستخدم بنجاح');

    }
}