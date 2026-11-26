<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LoanConflictTest extends TestCase
{
    use RefreshDatabase;

    // AC3: buku yang sedang dipinjam tidak bisa dipinjam lagi -> 409
    public function test_buku_yang_sedang_dipinjam_ditolak_409(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $book = Book::factory()->create();

        Sanctum::actingAs($a);
        $this->postJson("/api/books/{$book->id}/loans")->assertStatus(201);

        Sanctum::actingAs($b);
        $this->postJson("/api/books/{$book->id}/loans")
            ->assertStatus(409)
            ->assertJsonPath('message', 'Buku sedang dipinjam.');

        $this->assertDatabaseCount('loans', 1);
        $this->assertDatabaseHas('loans', ['book_id' => $book->id, 'user_id' => $a->id]);
    }
}
