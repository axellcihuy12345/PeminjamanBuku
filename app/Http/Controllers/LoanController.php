<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Carbon\Carbon;

class LoanController extends Controller
{

public function index()
{
    $member = Member::where('user_id', auth()->id())->first();

    $loans = Loan::where('member_id', $member->id)
                 ->with('book')
                 ->latest()
                 ->get();

    return view('siswa.loans.index', compact('loans'));
}
    public function store($bookId)
{
    $member = Member::where('user_id', auth()->id())->first();
    $book = Book::findOrFail($bookId);

    if ($book->stok <= 0) {
        return back()->with('error', 'Stok buku habis!');
    }

    $alreadyBorrowed = Loan::where('member_id', $member->id)
        ->where('book_id', $bookId)
        ->whereIn('status', ['dipinjam', 'menunggu'])
        ->exists();

    if ($alreadyBorrowed) {
        return back()->with('error', 'Kamu sudah meminjam / menunggu buku ini!');
    }

    $activeLoans = Loan::where('member_id', $member->id)
        ->where('status', 'dipinjam')
        ->count();

    if ($activeLoans >= 3) {
        return back()->with('error', 'Maksimal 3 buku aktif!');
    }

    Loan::create([
        'member_id' => $member->id,
        'book_id' => $bookId,
        'tanggal_pinjam' => now(),
        'tanggal_kembali' => now()->addDays(7),
        'status' => 'menunggu',
    ]);

    return back()->with('success', 'Permintaan peminjaman dikirim, menunggu ACC admin');
}

public function returnBook(Loan $loan)
{
    $loan->update([
        'status' => 'menunggu_konfirmasi'
    ]);

    return back()->with('success', 'Menunggu konfirmasi admin.');
}

public function laporan()
{
    $loans = Loan::with(['book', 'member'])->latest()->get();

    $totalDipinjam = Loan::where('status', 'dipinjam')->count();
    $totalDikembalikan = Loan::where('status', 'dikembalikan')->count();

    // Statistik per bulan
    $statistik = Loan::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get();

    return view('admin.laporan.index', compact(
        'loans',
        'totalDipinjam',
        'totalDikembalikan',
        'statistik'
    ));
}

public function approve($id)
{
    $loan = Loan::findOrFail($id);
    $book = $loan->book;

    if ($book->stok <= 0) {
        return back()->with('error', 'Stok habis, tidak bisa ACC.');
    }

    $book->decrement('stok');

    $loan->update([
        'status' => 'dipinjam'
    ]);

    return back()->with('success', 'Peminjaman disetujui.');
}

public function approveReturn($id)
{
    $loan = Loan::findOrFail($id);
    $book = $loan->book;

    $book->increment('stok');

    $loan->update([
        'status' => 'dikembalikan',
        'tanggal_pengembalian' => now()
    ]);

    return back()->with('success', 'Pengembalian dikonfirmasi.');
}
}
