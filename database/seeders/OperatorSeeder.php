<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        DB::table('operator')->insert([
            'name' => Str::random(5),
            'email' => Str::random(5).'@example.com',
            'password' => Hash::make('password'),
        ]);
    }
}