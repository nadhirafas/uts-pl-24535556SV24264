<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LoanLimitTest extends TestCase
{
    use RefreshDatabase;

    // AC2: pinjaman ke-4 ditolak 422 dan tidak ada pinjaman baru tersimpan
    public function test_pinjaman_ke_4_ditolak_422(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $books = Book::factory()->count(4)->create();

        foreach ($books->take(3) as $book) {
            $this->postJson("/api/books/{$book->id}/loans")->assertStatus(201);
        }

        $this->postJson("/api/books/{$books[3]->id}/loans")
            ->assertStatus(422)
            ->assertJsonValidationErrors(['loan']);

        $this->assertDatabaseCount('loans', 3);
    }
}
