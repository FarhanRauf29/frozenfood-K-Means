<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $data = User::where('deleted', 0)->where('status', 1)
            ->where('id', '!=', Auth::id())->get();

        return view('pages.user.user', compact('data'));
    }

    public function detail($id)
    {
        $user = User::findOrFail($id);
        $datastaff = Staff::where('email', $user->email)->first();

        if (!$datastaff) {
            return back()->with('Failed', 'Data tidak ditemukan.');
        }

        return view('pages.user.userdetail', compact('user', 'datastaff'));
    }

    public function create()
    {
        return view('pages.user.usercreate');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'namalengkap' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:admin,stafgudang,kepalagudang',
            'password' => 'required|min:6|confirmed',
        ]);

        $staff = Staff::where('email', $validatedData['email'])
            ->orWhere('namalengkap', $validatedData['namalengkap'])
            ->first();

        if (!$staff) {
            return back()->with('Failed', 'Data Anda tidak terdaftar sebagai staff.');
        }

        $user = User::create([
            'name' => $validatedData['namalengkap'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => $validatedData['role'],
            'status' => 1,
        ]);

        return redirect('/user')->with('Success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('pages.user.useredit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,stafgudang,kepalagudang',
        ]);

        $user->update([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'role' => $validatedData['role'],
            'status' => 1,
        ]);

        return redirect('/user')->with('Success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->update(['deleted' => 1, 'status' => 0]);

        return redirect('/user')->with('Success', 'User berhasil dihapus.');
    }
}
