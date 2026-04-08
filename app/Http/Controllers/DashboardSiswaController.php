<?php

namespace App\Http\Controllers;

use App\Models\Loan;

class DashboardSiswaController extends Controller
{
    public function index()
{
    $member = auth()->user()->member;

    if (!$member) {
        return redirect()->route('member.create');
    }

    $totalDipinjam = Loan::where('member_id', $member->id)
                        ->where('status', 'dipinjam')
                        ->count();

    $totalDikembalikan = Loan::where('member_id', $member->id)
                            ->where('status', 'dikembalikan')
                            ->count();

    $totalMenunggu = Loan::where('member_id', $member->id)
                        ->whereIn('status', ['menunggu','menunggu_konfirmasi'])
                        ->count();

    return view('siswa.dashboard', compact(
        'totalDipinjam',
        'totalDikembalikan',
        'totalMenunggu'
    ));
}
}