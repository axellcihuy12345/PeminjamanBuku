<?php

namespace App\Http\Controllers;

use App\Models\Member;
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
        'nis' => 'required|unique:members,nis',
        'no_telp' => 'required',
        'alamat' => 'required',
    ]);

    Member::create([
        'user_id' => auth()->id(),
        'nis' => $request->nis,
        'no_telp' => $request->no_telp,
        'alamat' => $request->alamat,
        'no_anggota' => 'AGT-' . rand(1000,9999),
        'status' => 'aktif',
    ]);

    return redirect()->route('member.dashboard');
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


