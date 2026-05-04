<?php

namespace Database\Seeders;

use App\Models\Notes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Notes::create([
            'title' => 'Belajar Laravel',
            'content' => 'Belajar laravel asik'
        ]);

        Notes::factory(5)->create();
    }
}
