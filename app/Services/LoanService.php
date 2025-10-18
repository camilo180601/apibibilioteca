<?php

namespace App\Services;

use App\Models\{Book, Loan, Member};
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LoanService {
    public function createLoan(int $bookId, int $memberId, int $days): Loan {
        return DB::transaction(function() use ($bookId,$memberId,$days){
            $book = Book::lockForUpdate()->findOrFail($bookId);
            if ($book->available < 1) abort(422, 'No hay copias disponibles.');

            $loan = Loan::create([
                'book_id' => $bookId,
                'member_id' => $memberId,
                'loaned_at' => now(),
                'due_at' => now()->addDays($days),
                'status' => 'active',
            ]);

            $book->decrement('available');

            return $loan->load(['book.author','member']);
        });
    }

    public function returnLoan(Loan $loan): Loan {
        return DB::transaction(function() use ($loan){
            if ($loan->status !== 'active') abort(422, 'El préstamo no está activo.');
            $loan->returned_at = now();

            $loan->status = $loan->returned_at->greaterThan($loan->due_at) ? 'overdue' : 'returned';
            $loan->save();

            $loan->book()->lockForUpdate()->first()->increment('available');

            return $loan->fresh(['book.author','member']);
        });
    }
}
