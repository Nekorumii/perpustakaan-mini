<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Loan::with('book')->latest();

        if (in_array($request->status, ['Dipinjam', 'Dikembalikan'], true)) {
            $query->where('status', $request->status);
        }

        $loans = $query->paginate(10)->withQueryString();

        $summary = [
            'aktif' => Loan::where('status', 'Dipinjam')->count(),
            'selesai' => Loan::where('status', 'Dikembalikan')->count(),
            'terlambat' => Loan::where('status', 'Dipinjam')
                ->whereDate('tenggat_kembali', '<', today())
                ->count(),
        ];

        return view('loans.index', compact('loans', 'summary'));
    }

    public function store(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'nama_peminjam' => ['required', 'string', 'max:255'],
            'nim_kontak' => ['nullable', 'string', 'max:100'],
            'tgl_pinjam' => ['required', 'date'],
            'tenggat_kembali' => ['required', 'date', 'after_or_equal:tgl_pinjam'],
        ]);

        $berhasil = DB::transaction(function () use ($book, $validated) {
            $lockedBook = Book::lockForUpdate()->findOrFail($book->id);

            if ($lockedBook->stok < 1) {
                return false;
            }

            $lockedBook->decrement('stok');

            Loan::create([
                'book_id' => $lockedBook->id,
                'nama_peminjam' => $validated['nama_peminjam'],
                'nim_kontak' => $validated['nim_kontak'] ?? null,
                'tgl_pinjam' => $validated['tgl_pinjam'],
                'tenggat_kembali' => $validated['tenggat_kembali'],
                'status' => 'Dipinjam',
            ]);

            return true;
        });

        if (!$berhasil) {
            return redirect()
                ->route('books.show', $book)
                ->with('error', 'Stok buku sudah habis, peminjaman gagal diproses.');
        }

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'Peminjaman berhasil dicatat dan stok buku otomatis berkurang.');
    }

    public function returnBook(Loan $loan): RedirectResponse
    {
        $berhasil = DB::transaction(function () use ($loan) {
            $lockedLoan = Loan::lockForUpdate()->findOrFail($loan->id);

            if ($lockedLoan->status !== 'Dipinjam') {
                return false;
            }

            $lockedLoan->update([
                'status' => 'Dikembalikan',
                'tgl_dikembalikan' => now()->toDateString(),
            ]);

            $lockedLoan->book()->increment('stok');

            return true;
        });

        if (!$berhasil) {
            return back()->with('error', 'Buku ini sudah ditandai dikembalikan sebelumnya.');
        }

        return back()->with('success', 'Buku berhasil dikembalikan dan stok bertambah kembali.');
    }
}