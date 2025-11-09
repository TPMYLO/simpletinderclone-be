<?php

namespace Database\Seeders;

use App\Models\Person;
use App\Models\UserInteraction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PeopleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "🌱 Seeding people data...\n";

        // Get database driver name
        $driver = DB::getDriverName();

        // Disable foreign key checks based on database driver
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        } elseif ($driver === 'pgsql') {
            // PostgreSQL doesn't need to disable FK for CASCADE truncate
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
        }

        // Truncate tables (with CASCADE for PostgreSQL)
        if ($driver === 'pgsql') {
            DB::statement('TRUNCATE TABLE user_interactions RESTART IDENTITY CASCADE;');
            DB::statement('TRUNCATE TABLE people RESTART IDENTITY CASCADE;');
        } else {
            UserInteraction::truncate();
            Person::truncate();
        }

        // Re-enable foreign key checks
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        $people = [
            [
                'name' => 'Sarah Johnson',
                'age' => 25,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=1',
                    'https://i.pravatar.cc/300?img=2',
                    'https://i.pravatar.cc/300?img=3'
                ],
                'location' => 'Jakarta, Indonesia',
                'likes_count' => 45
            ],
            [
                'name' => 'Michael Chen',
                'age' => 28,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=12',
                    'https://i.pravatar.cc/300?img=13'
                ],
                'location' => 'Bandung, Indonesia',
                'likes_count' => 32
            ],
            [
                'name' => 'Emma Rodriguez',
                'age' => 23,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=5',
                    'https://i.pravatar.cc/300?img=6',
                    'https://i.pravatar.cc/300?img=7',
                    'https://i.pravatar.cc/300?img=8'
                ],
                'location' => 'Surabaya, Indonesia',
                'likes_count' => 67
            ],
            [
                'name' => 'David Kim',
                'age' => 30,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=15',
                    'https://i.pravatar.cc/300?img=16'
                ],
                'location' => 'Bali, Indonesia',
                'likes_count' => 89
            ],
            [
                'name' => 'Sofia Martinez',
                'age' => 26,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=9',
                    'https://i.pravatar.cc/300?img=10',
                    'https://i.pravatar.cc/300?img=11'
                ],
                'location' => 'Yogyakarta, Indonesia',
                'likes_count' => 23
            ],
            [
                'name' => 'James Wilson',
                'age' => 27,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=17',
                    'https://i.pravatar.cc/300?img=18'
                ],
                'location' => 'Medan, Indonesia',
                'likes_count' => 41
            ],
            [
                'name' => 'Olivia Brown',
                'age' => 24,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=19',
                    'https://i.pravatar.cc/300?img=20'
                ],
                'location' => 'Semarang, Indonesia',
                'likes_count' => 56
            ],
            [
                'name' => 'Alexander Lee',
                'age' => 29,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=21',
                    'https://i.pravatar.cc/300?img=22',
                    'https://i.pravatar.cc/300?img=23'
                ],
                'location' => 'Makassar, Indonesia',
                'likes_count' => 78
            ],
            [
                'name' => 'Isabella Garcia',
                'age' => 22,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=24',
                    'https://i.pravatar.cc/300?img=25'
                ],
                'location' => 'Palembang, Indonesia',
                'likes_count' => 34
            ],
            [
                'name' => 'Daniel Anderson',
                'age' => 31,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=26',
                    'https://i.pravatar.cc/300?img=27'
                ],
                'location' => 'Tangerang, Indonesia',
                'likes_count' => 12
            ],
            [
                'name' => 'Ava Taylor',
                'age' => 26,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=28',
                    'https://i.pravatar.cc/300?img=29',
                    'https://i.pravatar.cc/300?img=30'
                ],
                'location' => 'Jakarta, Indonesia',
                'likes_count' => 55
            ],
            [
                'name' => 'Ethan Moore',
                'age' => 29,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=31',
                    'https://i.pravatar.cc/300?img=32'
                ],
                'location' => 'Surabaya, Indonesia',
                'likes_count' => 63
            ],
            [
                'name' => 'Mia Jackson',
                'age' => 24,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=33',
                    'https://i.pravatar.cc/300?img=34'
                ],
                'location' => 'Bali, Indonesia',
                'likes_count' => 48
            ],
            [
                'name' => 'Noah Martin',
                'age' => 27,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=35',
                    'https://i.pravatar.cc/300?img=36'
                ],
                'location' => 'Bandung, Indonesia',
                'likes_count' => 71
            ],
            [
                'name' => 'Charlotte White',
                'age' => 25,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=37',
                    'https://i.pravatar.cc/300?img=38',
                    'https://i.pravatar.cc/300?img=39'
                ],
                'location' => 'Yogyakarta, Indonesia',
                'likes_count' => 82
            ],
            [
                'name' => 'Liam Harris',
                'age' => 30,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=40',
                    'https://i.pravatar.cc/300?img=41'
                ],
                'location' => 'Medan, Indonesia',
                'likes_count' => 39
            ],
            [
                'name' => 'Amelia Clark',
                'age' => 23,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=42',
                    'https://i.pravatar.cc/300?img=43'
                ],
                'location' => 'Semarang, Indonesia',
                'likes_count' => 57
            ],
            [
                'name' => 'William Lewis',
                'age' => 28,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=44',
                    'https://i.pravatar.cc/300?img=45'
                ],
                'location' => 'Makassar, Indonesia',
                'likes_count' => 64
            ],
            [
                'name' => 'Sophia Robinson',
                'age' => 26,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=46',
                    'https://i.pravatar.cc/300?img=47',
                    'https://i.pravatar.cc/300?img=48'
                ],
                'location' => 'Palembang, Indonesia',
                'likes_count' => 91
            ],
            [
                'name' => 'Benjamin Walker',
                'age' => 31,
                'pictures' => [
                    'https://i.pravatar.cc/300?img=49',
                    'https://i.pravatar.cc/300?img=50'
                ],
                'location' => 'Tangerang, Indonesia',
                'likes_count' => 28
            ],
        ];

        foreach ($people as $person) {
            Person::create($person);
        }

        echo "✅ Seeded " . count($people) . " people successfully!\n";
    }
}
