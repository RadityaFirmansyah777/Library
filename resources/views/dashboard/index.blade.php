
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .dashboard-container {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
    }

    .dashboard-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
    }

    .dashboard-card h2 {
        font-size: 28px;
        margin: 8px 0;
    }

    .dashboard-card p {
        color: #6b7280;
        margin: 0;
    }

    .dashboard-section {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        overflow-x: auto;
    }

    .dashboard-section table {
        width: 100%;
        border-collapse: collapse;
    }

    .dashboard-section th,
    .dashboard-section td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .dashboard-section th {
        color: #6b7280;
        font-size: 13px;
    }

    .dashboard-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        background: #f3f4f6;
    }

    .dashboard-links {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .dashboard-links a {
        padding: 10px 15px;
        background: #2563eb;
        color: white;
        border-radius: 8px;
        text-decoration: none;
    }

    .dashboard-links a:hover {
        opacity: .85;
    }

    @media (max-width: 600px) {
        .dashboard-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>

<div class="dashboard-container">

    <div>
        <h2>{{ $title }}</h2>
        <p>{{ $description }}</p>
    </div>

    <section>
        <h3>Ringkasan Perpustakaan</h3>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <p>Judul Buku</p>
                <h2>{{ $totalBooks }}</h2>
            </div>

            <div class="dashboard-card">
                <p>Total Stok Buku</p>
                <h2>{{ $totalBookStock }}</h2>
            </div>

            <div class="dashboard-card">
                <p>Kategori</p>
                <h2>{{ $totalCategories }}</h2>
            </div>

            <div class="dashboard-card">
                <p>Anggota</p>
                <h2>{{ $totalMembers }}</h2>
            </div>

            <div class="dashboard-card">
                <p>Total Peminjaman</p>
                <h2>{{ $totalBorrowings }}</h2>
            </div>

            <div class="dashboard-card">
                <p>Sedang Dipinjam</p>
                <h2>{{ $activeBorrowings }}</h2>
            </div>
        </div>
    </section>

    <section>
        <h3>Monitoring Transaksi</h3>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <p>Peminjaman Terlambat</p>
                <h2>{{ $overdueBorrowings }}</h2>
            </div>

            <div class="dashboard-card">
                <p>Jatuh Tempo 3 Hari</p>
                <h2>{{ $dueSoonBorrowings }}</h2>
            </div>
        </div>
    </section>

    <section class="dashboard-section">
        <h3>Perhatian: Stok Buku Rendah</h3>

        <table>
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Sisa Stok</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($lowStockBooks as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->stock }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Semua stok buku dalam kondisi aman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="dashboard-section">
        <h3>Aktivitas Peminjaman Terbaru</h3>

        <table>
            <thead>
                <tr>
                    <th>Anggota</th>
                    <th>Petugas</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($recentBorrowings as $borrowing)
                    <tr>
                        <td>{{ $borrowing->member->name ?? '-' }}</td>
                        <td>{{ $borrowing->user->name ?? '-' }}</td>
                        <td>{{ $borrowing->borrowing_date }}</td>
                        <td>{{ $borrowing->due_date }}</td>
                        <td>
                            @if ($borrowing->status === 'returned')
                                <span class="dashboard-badge">Returned</span>
                            @elseif ($borrowing->due_date < today()->toDateString())
                                <span class="dashboard-badge">Overdue</span>
                            @else
                                <span class="dashboard-badge">Borrowed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada aktivitas peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section>
        <h3>Akses Cepat</h3>

        <div class="dashboard-links">
            <a href="{{ route('books.index') }}">Data Buku</a>
            <a href="{{ route('categories.index') }}">Kategori</a>
            <a href="{{ route('members.index') }}">Anggota</a>
            <a href="{{ route('borrowings.index') }}">Peminjaman</a>
        </div>
    </section>

</div>
@endsection
