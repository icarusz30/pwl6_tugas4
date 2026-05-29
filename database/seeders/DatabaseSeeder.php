<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = fake('id_ID');
        $now = now();

        Schema::disableForeignKeyConstraints();

        foreach (['returns', 'loan_detail', 'loans', 'books', 'bookshelfs', 'categories', 'users'] as $table) {
            DB::table($table)->truncate();
        }

        Schema::enableForeignKeyConstraints();

        $makeNpm = fn (int $angkatan, int $urutan): int => (int) sprintf('55201%02d%03d', $angkatan, $urutan);

        $users = [[
            'npm' => $makeNpm(24, 97),
            'username' => 'mhs5520124097',
            'first_name' => 'Mahasiswa',
            'last_name' => '5520124097',
            'email' => '5520124097@student.example.test',
            'email_verified_at' => $now,
            'password' => Hash::make('password'),
            'created_at' => $now,
            'updated_at' => $now,
        ]];

        $usedNpm = [$makeNpm(24, 97) => true];

        while (count($users) < 50) {
            $npm = $makeNpm($faker->numberBetween(21, 25), $faker->numberBetween(1, 999));

            if (isset($usedNpm[$npm])) {
                continue;
            }

            $usedNpm[$npm] = true;
            $firstName = $faker->firstName();
            $lastName = $faker->lastName();

            $users[] = [
                'npm' => $npm,
                'username' => 'mhs'.$npm,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $npm.'@student.example.test',
                'email_verified_at' => $now,
                'password' => Hash::make('password'),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('users')->insert($users);

        $categories = [];
        $bookshelfs = [];

        for ($i = 1; $i <= 50; $i++) {
            $categories[] = [
                'id' => $i,
                'category' => 'Kategori '.str_pad((string) $i, 3, '0', STR_PAD_LEFT).' - '.Str::title($faker->unique()->words(2, true)),
            ];

            $bookshelfs[] = [
                'id' => $i,
                'code' => 'BS'.str_pad((string) $i, 3, '0', STR_PAD_LEFT),
                'name' => 'Rak '.Str::upper($faker->unique()->bothify('?##')),
            ];
        }

        DB::table('categories')->insert($categories);
        DB::table('bookshelfs')->insert($bookshelfs);

        $books = [];

        for ($i = 1; $i <= 50; $i++) {
            $books[] = [
                'id' => $i,
                'title' => Str::title($faker->sentence($faker->numberBetween(2, 5))),
                'author' => $faker->name(),
                'year' => $faker->numberBetween(1995, (int) date('Y')),
                'publisher' => $faker->company(),
                'city' => $faker->city(),
                'cover' => $faker->imageUrl(640, 900, 'books', true),
                'category_id' => $faker->numberBetween(1, 50),
                'bookshelf_id' => $faker->numberBetween(1, 50),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('books')->insert($books);

        $npms = array_column($users, 'npm');
        $loans = [];
        $loanDetails = [];
        $returns = [];

        for ($i = 1; $i <= 50; $i++) {
            $loanAt = Carbon::now()->subDays($faker->numberBetween(1, 120));
            $returnAt = (clone $loanAt)->addDays($faker->numberBetween(3, 14));
            $charge = $faker->boolean(35);

            $loans[] = [
                'id' => $i,
                'user_npm' => $npms[array_rand($npms)],
                'loan_at' => $loanAt->toDateString(),
                'return_at' => $returnAt->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $loanDetails[] = [
                'id' => $i,
                'loan_id' => $i,
                'book_id' => $faker->numberBetween(1, 50),
                'is_return' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $returns[] = [
                'id' => $i,
                'loan_detail_id' => $i,
                'charge' => $charge,
                'amount' => $charge ? $faker->numberBetween(5000, 50000) : 0,
            ];
        }

        DB::table('loans')->insert($loans);
        DB::table('loan_detail')->insert($loanDetails);
        DB::table('returns')->insert($returns);
    }
}
