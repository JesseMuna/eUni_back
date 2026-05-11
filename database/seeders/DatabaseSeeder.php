<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Course::create(['name' => 'Computer Science', 'code' => 'CS101'])
            ->units()->createMany([
                ['name' => 'Data Structures', 'code' => 'CS101-U1'],
                ['name' => 'Algorithms',      'code' => 'CS101-U2'],
                ['name' => 'Databases',       'code' => 'CS101-U3'],
            ]);

        Course::create(['name' => 'Mathematics', 'code' => 'MTH101'])
            ->units()->createMany([
                ['name' => 'Calculus',   'code' => 'MTH101-U1'],
                ['name' => 'Algebra',    'code' => 'MTH101-U2'],
                ['name' => 'Statistics', 'code' => 'MTH101-U3'],
            ]);
        User::factory()->create([
            'name' => 'Jesse Muna',
            'email' => 'Jessephillip148@gmail.com',
            'role' => 'admin',
            'phoneNumber' => '0742800865',
            'password' => '1234',
            'university' => 'University Of Nairobi'
        ]);
    }
}
