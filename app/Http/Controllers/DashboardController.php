<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function index()
    {
        $title = 'Library Dashboard';
        $description = 'Ringkasan aktivitas dan kondisi perpustakaan.';

        // Statistik utama
        $totalBooks = Book::count();
        $totalBookStock = Book::sum('stock');
        $totalCategories = Category::count();
        $totalMembers = Member::count();
        $totalBorrowings = Borrowing::count();

        // Statistik transaksi
        $activeBorrowings = Borrowing::where('status', 'borrowed')
            ->count();

        $overdueBorrowings = Borrowing::where('status', 'borrowed')
            ->whereDate('due_date', '<', today())
            ->count();

        $dueSoonBorrowings = Borrowing::where('status', 'borrowed')
            ->whereDate('due_date', '>=', today())
            ->whereDate('due_date', '<=', today()->addDays(3))
            ->count();

        // Stok buku rendah
        $lowStockBooks = Book::where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

            // Anggota terbaru
        $recentMembers = Member::latest()
            ->take(5)
            ->get();

        // Aktivitas terbaru
        $recentBorrowings = Borrowing::with([
            'member',
            'user',
            'details.book'
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'title',
            'description',
            'totalBooks',
            'totalBookStock',
            'totalCategories',
            'totalMembers',
            'totalBorrowings',
            'activeBorrowings',
            'overdueBorrowings',
            'dueSoonBorrowings',
            'lowStockBooks',
            'recentBorrowings'
        ));
    }
}
