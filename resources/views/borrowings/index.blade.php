
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Peminjaman</h1>

    @if (session('success'))
        <div style="color: green;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <a href="{{ route('borrowings.create') }}">
        + Tambah Peminjaman
    </a>

    <table border="1" cellpadding="10" cellspacing="0"
           style="width: 100%; margin-top: 15px;">

        <thead>
            <tr>
                <th>ID</th>
                <th>Anggota</th>
                <th>Petugas</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($borrowings as $borrowing)
                <tr>
                    <td>{{ $borrowing->id }}</td>

                    <td>
                        {{ $borrowing->member->name ?? '-' }}
                    </td>

                    <td>
                        {{ $borrowing->user->name ?? '-' }}
                    </td>

                    <td>
                        @foreach ($borrowing->details as $detail)
                            {{ $detail->book->title ?? 'Buku tidak ditemukan' }}
                            ({{ $detail->quantity }} buah)
                            <br>
                        @endforeach
                    </td>

                    <td>{{ $borrowing->borrowing_date }}</td>

                    <td>{{ $borrowing->due_date }}</td>

                    <td>{{ ucfirst($borrowing->status) }}</td>

                    <td>
                        @if ($borrowing->status === 'borrowed')
                            <form
                                action="{{ route('borrowings.return', $borrowing->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit">
                                    Kembalikan
                                </button>
                            </form>
                        @else
                            Sudah dikembalikan
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">
                        Belum ada transaksi peminjaman.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 15px;">
        {{ $borrowings->links() }}
    </div>
</div>
@endsection
