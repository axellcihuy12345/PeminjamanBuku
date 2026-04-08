<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function index()
        {
            if (Auth::user()->role !== 'admin') {
                abort(403);
            }
    
            $members = Member::with('user')->get();
    
            return view('admin.members.index', compact('members'));
        }
        
    public function create()
    {
        return view('member.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'no_telp' => 'required',
        'alamat' => 'required',
    ]);

    if (Member::where('user_id', auth()->id())->exists()) {
    return back()->with('error', 'Kamu sudah terdaftar sebagai anggota');
}

    Member::create([
        'user_id' => auth()->id(),
        'nis' => auth()->user()->username,
        'no_telp' => $request->no_telp,
        'alamat' => $request->alamat,
        'no_anggota' => 'AGT-' . rand(1000,9999),
        'status' => 'aktif',
    ]);

    return redirect()->route('member.dashboard');
}

    public function storeAdmin(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:members,nis',
            'password' => 'required',
            'no_telp' => 'required',
            'alamat' => 'required',
        ]);

        $user = User::create([
            'username' => $request->nis,
            'nama' => $request->nama,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        Member::create([
            'user_id' => $user->id,
            'nis' => $request->nis,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'no_anggota' => 'AGT-' . rand(1000,9999),
            'status' => 'aktif',
        ]);

        return redirect()->route('members.index')
            ->with('success','Anggota berhasil ditambahkan');
    }

    public function createAdmin()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('admin.members.create');
    }

    public function edit(Member $member)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'nis' => 'required',
            'no_telp' => 'required',
            'alamat' => 'required',
        ]);

        $member->update([
            'nis' => $request->nis,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui');
    }

        public function destroy(Member $member)
        {
            if (Auth::user()->role !== 'admin') {
                abort(403);
            }

            $member->delete();

            return redirect()->route('members.index')
                ->with('success', 'Anggota berhasil dihapus');
        }
}


