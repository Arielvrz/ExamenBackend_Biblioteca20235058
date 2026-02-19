<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        // ── 10 clásicos cargados desde el CSV ─────────────────────────────
        $csvPath = database_path('data/libros.csv');

        if (! file_exists($csvPath)) {
            $this->command->error("No se encontró el archivo: {$csvPath}");
            return;
        }

        $file   = fopen($csvPath, 'r');
        $header = fgetcsv($file); // Lee y descarta la cabecera

        while (($row = fgetcsv($file)) !== false) {
            $data = array_combine($header, $row);

            Book::create([
                'title'            => $data['title'],
                'description'      => $data['description'],
                'isbn'             => $data['isbn'],
                'total_copies'     => (int) $data['total_copies'],
                'available_copies' => (int) $data['available_copies'],
                'status'           => $data['status'] === 'disponible' ? 'available' : 'unavailable',
            ]);
        }

        fclose($file);

        $this->command->info('✔ 10 clásicos cargados desde libros.csv');

        // ── 90 libros generados automáticamente con BookFactory ───────────
        Book::factory()->count(90)->create();

        $this->command->info('✔ 90 libros generados con BookFactory');
        $this->command->info('✔ Total en base de datos: ' . Book::count() . ' libros');
    }
}
