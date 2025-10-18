<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{Author, Book, Member};

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        Author::factory()->count(5)->create()->each(function ($a) {
            Book::factory()
                ->count(4)
                ->state(fn () => ['author_id' => $a->id])
                ->create();
        });

        Member::factory()->count(10)->create();
    }
}
