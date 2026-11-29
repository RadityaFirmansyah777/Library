<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with([
            'member',
            'user',
            'details.book',
        ])->latest()->paginate(10);

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::orderBy('name')->get();

        $books = Book::where('stock', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => [
                'required',
                'exists:members,id',
            ],
            'books' => [
                'required',
                'array',
            ],
            'books.*.book_id' => [
                'required',
                'exists:books,id',
                'distinct',
            ],
            'books.*.quantity' => [
                'required',
                'integer',
                'min:0',
            ],
        ]);

        $selectedBooks = collect($validated['books'])
            ->filter(fn ($item) => (int) $item['quantity'] > 0)
            ->values();

        if ($selectedBooks->isEmpty()) {
            throw ValidationException::withMessages([
                'books' => 'Pilih minimal satu buku untuk dipinjam.',
            ]);
        }

        DB::transaction(function () use ($validated, $selectedBooks) {
            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'member_id' => $validated['member_id'],
                'borrowing_date' => now()->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'status' => 'borrowed',
            ]);

            foreach ($selectedBooks as $item) {
                $book = Book::whereKey($item['book_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $item['quantity'];

                if ($book->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'books' => "Stok buku {$book->title} tidak mencukupi.",
                    ]);
                }

                $borrowing->details()->create([
                    'book_id' => $book->id,
                    'quantity' => $quantity,
                ]);

                $book->decrement('stock', $quantity);
            }
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Peminjaman berhasil disimpan.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($borrowing->status === 'returned') {
                throw ValidationException::withMessages([
                    'borrowing' => 'Buku ini sudah dikembalikan.',
                ]);
            }

            $borrowing->load('details');

            foreach ($borrowing->details as $detail) {
                $book = Book::whereKey($detail->book_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $book->increment('stock', $detail->quantity);
            }

            $borrowing->update([
                'status' => 'returned',
                'return_date' => now()->toDateString(),
            ]);
        });

        return redirect()
            ->route('borrowings.index')
            ->with('success', 'Buku berhasil dikembalikan.');
    }
}
