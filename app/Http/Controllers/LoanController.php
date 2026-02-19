<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\JsonResponse;

class LoanController extends Controller
{
    // POST /api/loans
    public function store(StoreLoanRequest $request): JsonResponse
    {
        $book = Book::findOrFail($request->book_id);

        if ($book->available_copies <= 0) {
            return response()->json([
                'message' => 'No hay copias disponibles para este libro.',
            ], 422);
        }

        $loan = Loan::create([
            'borrower_name' => $request->borrower_name,
            'loaned_at'     => now(),
            'book_id'       => $book->id,
        ]);

        $book->available_copies -= 1;

        if ($book->available_copies === 0) {
            $book->status = 'unavailable';
        }

        $book->save();

        return response()->json([
            'message' => 'Préstamo registrado exitosamente.',
            'loan'    => [
                'id'            => $loan->id,
                'borrower_name' => $loan->borrower_name,
                'loaned_at'     => $loan->loaned_at,
                'book_id'       => $loan->book_id,
            ],
        ], 201);
    }

    // POST /api/returns/{loan_id}
    public function return(int $loanId): JsonResponse
    {
        $loan = Loan::findOrFail($loanId);

        if (! is_null($loan->returned_at)) {
            return response()->json([
                'message' => 'Este préstamo ya fue devuelto anteriormente.',
            ], 422);
        }

        $loan->returned_at = now();
        $loan->save();

        $book = $loan->book;
        $book->available_copies += 1;

        if ($book->status === 'unavailable') {
            $book->status = 'available';
        }

        $book->save();

        return response()->json([
            'message' => 'Devolución registrada exitosamente.',
            'loan'    => [
                'id'            => $loan->id,
                'borrower_name' => $loan->borrower_name,
                'loaned_at'     => $loan->loaned_at,
                'returned_at'   => $loan->returned_at,
                'book_id'       => $loan->book_id,
            ],
        ], 200);
    }
}
