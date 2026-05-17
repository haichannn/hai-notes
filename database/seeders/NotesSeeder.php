<?php

namespace Database\Seeders;

use App\Models\Notes;
use App\Models\User;
use Illuminate\Database\Seeder;

class NotesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Notes::factory()->count(10)->recycle(User::all())->create();
    }
}
