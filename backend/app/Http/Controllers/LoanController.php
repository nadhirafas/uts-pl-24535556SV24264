<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    // AC1, AC2, AC3: pinjam buku
    public function store(Request $request, Book $book): JsonResponse
    {
        $user = $request->user();

        try {
            $loan = DB::transaction(function () use ($user, $book) {
                // Kunci baris pengguna supaya dua permintaan bersamaan dari
                // pengguna yang sama tidak bisa sama-sama lolos pemeriksaan batas.
                User::whereKey($user->id)->lockForUpdate()->first();

                if (Loan::where('user_id', $user->id)->count() >= Loan::MAX_ACTIVE) {
                    throw ValidationException::withMessages([
                        'loan' => 'Batas pinjaman '.Loan::MAX_ACTIVE.' buku sudah tercapai.',
                    ]);
                }

                $now = now();

                return Loan::create([
                    'user_id' => $user->id,
                    'book_id' => $book->id,
                    'borrowed_at' => $now,
                    'due_at' => $now->copy()->addDays(Loan::LOAN_DAYS),
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            // UNIQUE(book_id) di database menolak pinjaman kedua untuk buku yang sama
            Log::warning('loan.conflict', [
                'user_id' => $user->id,
                'action' => 'meminjam buku',
                'book_id' => $book->id,
                'reason' => 'buku sedang dipinjam',
            ]);

            return response()->json(['message' => 'Buku sedang dipinjam.'], 409);
        }

        Log::info('loan.created', [
            'user_id' => $user->id,
            'action' => 'meminjam buku',
            'book_id' => $book->id,
            'reason' => 'permintaan POST /api/books/{id}/loans dari pengguna terautentikasi',
        ]);

        return response()->json(['data' => $loan], 201);
    }

    // AC5: daftar pinjaman milik sendiri
    public function index(Request $request): JsonResponse
    {
        $loans = Loan::with('book')
            ->where('user_id', $request->user()->id)
            ->orderBy('due_at')
            ->get();

        return response()->json(['data' => $loans]);
    }

    // AC6: kembalikan buku (hanya peminjam)
    public function destroy(Request $request, Loan $loan): JsonResponse
    {
        $user = $request->user();

        if ((int) $loan->user_id !== (int) $user->id) {
            Log::warning('loan.return_denied', [
                'user_id' => $user->id,
                'action' => 'mengembalikan buku',
                'loan_id' => $loan->id,
                'reason' => 'pengguna bukan peminjam buku ini',
            ]);

            return response()->json(['message' => 'Hanya peminjam yang boleh mengembalikan buku ini.'], 403);
        }

        $loan->delete();

        Log::info('loan.returned', [
            'user_id' => $user->id,
            'action' => 'mengembalikan buku',
            'loan_id' => $loan->id,
            'reason' => 'permintaan DELETE /api/loans/{id} oleh peminjam',
        ]);

        return response()->json(['message' => 'Buku dikembalikan.']);
    }
}
