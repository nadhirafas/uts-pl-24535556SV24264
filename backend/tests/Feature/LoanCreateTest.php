<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LoanCreateTest extends TestCase
{
    use RefreshDatabase;

    // AC1: pinjam buku yang tersedia -> 201, jatuh tempo 7 hari
    public function test_pinjam_buku_tersedia_201_dan_jatuh_tempo_7_hari(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $book = Book::factory()->create();

        $this->postJson("/api/books/{$book->id}/loans")
            ->assertStatus(201)
            ->assertJsonPath('data.user_id', $user->id)
            ->assertJsonPath('data.book_id', $book->id);

        $loan = Loan::firstOrFail();
        $this->assertEquals(7, $loan->borrowed_at->diffInDays($loan->due_at));
    }

    // AC4: tanpa token -> 401
    public function test_pinjam_tanpa_token_401(): void
    {
        $book = Book::factory()->create();

        $this->postJson("/api/books/{$book->id}/loans")->assertStatus(401);

        $this->assertDatabaseCount('loans', 0);
    }
}
