@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Peminjaman</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <div>
            <label for="member_id">Anggota</label>
            <select name="member_id" id="member_id" required>
                <option value="">-- Pilih Anggota --</option>

                @foreach ($members as $member)
                    <option value="{{ $member->id }}"
                        {{ old('member_id') == $member->id ? 'selected' : '' }}>
                        {{ $member->name }} - {{ $member->member_code }}
                    </option>
                @endforeach
            </select>
        </div>

        <h3>Buku yang Dipinjam</h3>

        @foreach ($books as $book)
            <div style="margin-bottom: 10px;">
                <label>
                    {{ $book->title }}
                    (Stok: {{ $book->stock }})
                </label>

                <input
                    type="hidden"
                    name="books[{{ $loop->index }}][book_id]"
                    value="{{ $book->id }}"
                >

                <input
                    type="number"
                    name="books[{{ $loop->index }}][quantity]"
                    min="0"
                    max="{{ $book->stock }}"
                    value="0"
                >
            </div>
        @endforeach

        <button type="submit">Simpan Peminjaman</button>
    </form>
</div>
@endsection
