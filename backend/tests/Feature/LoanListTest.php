<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LoanListTest extends TestCase
{
    use RefreshDatabase;

    // AC5: daftar pinjaman hanya milik pengguna yang login
    public function test_daftar_pinjaman_hanya_milik_sendiri(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $books = Book::factory()->count(3)->create();

        Sanctum::actingAs($a);
        $this->postJson("/api/books/{$books[0]->id}/loans")->assertStatus(201);
        $this->postJson("/api/books/{$books[1]->id}/loans")->assertStatus(201);

        Sanctum::actingAs($b);
        $this->postJson("/api/books/{$books[2]->id}/loans")->assertStatus(201);

        Sanctum::actingAs($a);
        $response = $this->getJson('/api/loans')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $ids = collect($response->json('data'))->pluck('book_id')->all();
        $this->assertEqualsCanonicalizing([$books[0]->id, $books[1]->id], $ids);
    }
}
