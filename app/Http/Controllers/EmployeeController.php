<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::where('role', 'user')->latest()->get();
        return view('superadmin.karyawan.index', compact('employees'));
    }

    public function create()
    {
        return view('superadmin.karyawan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|unique:users,nik|max:20',
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username|max:255',
            'email' => 'required|string|email|unique:users,email|max:255',
            'no_hp' => 'required|string|max:20',
            'jabatan' => 'required|string|in:koordinator,admin,editor,redaksi',
            'password' => 'required|string|min:8|confirmed',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except(['password', 'password_confirmation', 'foto_profil']);
        $data['password'] = Hash::make($request->password);
        $data['role'] = 'user'; // Ensure manually added are always 'user' role

        if ($request->hasFile('foto_profil')) {
            $filename = time() . '_' . $request->file('foto_profil')->getClientOriginalName();
            $request->file('foto_profil')->storeAs('public/foto_profil', $filename);
            $data['foto_profil'] = $filename;
        }

        User::create($data);

        return redirect()->route('superadmin.karyawan.index')->with('success', 'Karyawan berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->foto_profil) {
            Storage::delete('public/foto_profil/' . $user->foto_profil);
        }

        $user->delete();

        return redirect()->route('superadmin.karyawan.index')->with('success', 'Data karyawan berhasil dihapus!');
    }
}
