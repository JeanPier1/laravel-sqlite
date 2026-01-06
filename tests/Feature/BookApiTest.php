<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Book;

class BookApiTest extends TestCase
{
    use RefreshDatabase;
    /**
     * @test
     * Prueba que la ruta index devuelva un 200.
     */
    public function can_get_all_books()
    {
        Book::factory()->count(3)->create();

        $response = $this->getJson("/api/books");

        $response->assertStatus(200)->assertJsonCount(3);
    }

    /**
     * @test
     */
    public function can_create_a_book()
    {
        $bookData = [
            "title" => "El Hobbit",
            "author" => "J.R.R. Tolkien",
        ];

        $response = $this->postJson("/api/books", $bookData);
        $response->assertStatus(201);
        $this->assertDatabaseHas("books", $bookData);
    }

    /** @test */
    public function can_update_a_book()
    {
        $book = Book::factory()->create();
        $updatedData = ["title" => "Título Actualizado"];

        $response = $this->putJson("/api/books/{$book->id}", $updatedData);

        $response->assertStatus(200);
        $this->assertDatabaseHas("books", [
            "id" => $book->id,
            "title" => "Título Actualizado",
        ]);
    }

    /** @test */
    public function can_delete_a_book()
    {
        $book = Book::factory()->create();

        $response = $this->deleteJson("/api/books/{$book->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing("books", ["id" => $book->id]);
    }
}
