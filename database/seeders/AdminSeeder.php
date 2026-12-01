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
        DB::table('admin')->insert([
            'name' => Str::random(1),
            'email' => Str::random(1).'@example.com',
            'password' => Hash::make('password'),
        ]);
    }
}