<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
			'username' => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'role_id'  => 'required|exists:roles,id',
            'password' => 'required|string|min:6|confirmed',
        ], [
			'username.unique' => 'Username ini sudah terdaftar.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name'     => $validated['name'],
			'username' => $validated['username'],
            'email'    => $validated['email'],
            'role_id'  => $validated['role_id'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil ditambahkan!');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

	public function update(Request $request, $id)
	{
		$user = User::findOrFail($id);

		$rules = [
			'name'      => 'required|string|max:255',
			'username'  => 'required|string|max:255',
			'email'     => 'required|email|unique:users,email,' . $user->id,
			'role_id'   => 'required|exists:roles,id',
			'is_active' => 'required|boolean',
		];

		if ($request->filled('password')) {
			$rules['password'] = 'min:6|confirmed';
		}

		$validated = $request->validate($rules);

		$user->name      = $validated['name'];
		$user->username  = $validated['username'];
		$user->email     = $validated['email'];
		$user->role_id   = $validated['role_id'];
		$user->is_active = $validated['is_active'];

		if ($request->filled('password')) {
			$user->password = bcrypt($request->password);
		}

		$user->save();

		return redirect()
			->route('admin.users.index')
			->with('success', 'User berhasil diperbarui');
	}


    public function destroy(User $user)
    {
        $nama = $user->name;
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', "User {$nama} berhasil dihapus");
    }

    public function search(Request $request)
    {
        $keyword = $request->q;

        if (strlen($keyword) < 2) {
            return response()->json([]);
        }

        return User::with('role')
            ->where('name', 'like', "%{$keyword}%")
            ->orWhere('email', 'like', "%{$keyword}%")
            ->orderBy('name')
            ->limit(10)
            ->get([
                'id',
                'name',
                'email',
                'role_id'
            ]);
    }
}