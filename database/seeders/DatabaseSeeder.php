<?php


namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Crear 5 autores
        $authors = Author::factory(5)->create();

        // Crear 20 libros asociados a autores existentes
        Book::factory(20)->create([
            'author_id' => $authors->random()->id,
        ]);
    }
}