<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LoanReturnTest extends TestCase
{
    use RefreshDatabase;

    // AC6: peminjam mengembalikan -> 200 dan buku bisa dipinjam lagi
    public function test_peminjam_mengembalikan_buku_lalu_buku_tersedia_lagi(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $book = Book::factory()->create();

        Sanctum::actingAs($a);
        $loanId = $this->postJson("/api/books/{$book->id}/loans")->json('data.id');

        $this->deleteJson("/api/loans/{$loanId}")->assertOk();
        $this->assertDatabaseCount('loans', 0);

        Sanctum::actingAs($b);
        $this->postJson("/api/books/{$book->id}/loans")->assertStatus(201);
    }

    // AC6: anggota lain tidak boleh mengembalikan -> 403
    public function test_pengguna_lain_tidak_boleh_mengembalikan_403(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $book = Book::factory()->create();

        Sanctum::actingAs($a);
        $loanId = $this->postJson("/api/books/{$book->id}/loans")->json('data.id');

        Sanctum::actingAs($b);
        $this->deleteJson("/api/loans/{$loanId}")->assertStatus(403);

        $this->assertDatabaseCount('loans', 1);
    }
}
