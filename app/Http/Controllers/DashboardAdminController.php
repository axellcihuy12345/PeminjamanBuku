<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Loan;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $totalBuku = Book::count();
        $totalKategori = Category::count();
        $totalMember = Member::count();
        $totalPeminjaman = Loan::count();
        $totalDipinjam = Loan::where('status', 'dipinjam')->count();
        $totalKembali = Loan::where('status', 'kembali')->count();
        $totalMenunggu = Loan::whereIn('status', ['menunggu','menunggu_konfirmasi'])->count();

        $recentLoans = Loan::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalKategori',
            'totalMember',
            'totalPeminjaman',
            'totalDipinjam',
            'totalKembali',
            'totalMenunggu',
            'recentLoans'
        ));
    }
}