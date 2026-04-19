<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Bookshelf;
use App\Models\Category;
use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\LoanReturn;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LibrarySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $faker = fake('id_ID');

        $categories = collect();
        foreach (range(1, 6) as $_) {
            $categories->push(Category::create([
                'category' => $faker->unique()->word(),
            ]));
        }

        $bookshelves = collect();
        foreach (range(1, 6) as $_) {
            $bookshelves->push(Bookshelf::create([
                'code' => $faker->unique()->bothify('BSH-####'),
                'name' => $faker->words(2, true),
            ]));
        }

        $users = User::factory(20)->create();

        $books = collect();
        foreach (range(1, 60) as $_) {
            $books->push(Book::create([
                'title' => $faker->sentence(3),
                'author' => $faker->name(),
                'year' => $faker->year(),
                'publisher' => $faker->company(),
                'city' => $faker->city(),
                'cover' => $faker->imageUrl(300, 450, 'books', true),
                'category_id' => $categories->random()->id,
                'bookshelf_id' => $bookshelves->random()->id,
            ]));
        }

        $loans = collect();
        foreach (range(1, 25) as $_) {
            $user = $users->random();
            $loanAt = $faker->dateTimeBetween('-180 days', 'now');
            $returnAt = (clone $loanAt)->modify('+'.$faker->numberBetween(7, 30).' days');

            $loans->push(Loan::create([
                'user_npm' => $user->npm,
                'loan_at' => $loanAt->format('Y-m-d'),
                'return_at' => $returnAt->format('Y-m-d'),
            ]));
        }

        foreach ($loans as $loan) {
            $selectedBooks = $books->shuffle()->take($faker->numberBetween(1, 4));
            foreach ($selectedBooks as $book) {
                $loanDetail = LoanDetail::create([
                    'loan_id' => $loan->id,
                    'book_id' => $book->id,
                    'is_return' => $faker->boolean(80),
                ]);

                if ($loanDetail->is_return) {
                    LoanReturn::create([
                        'loan_detail_id' => $loanDetail->id,
                        'charge' => $faker->boolean(30),
                        'amount' => $faker->boolean(30) ? $faker->numberBetween(5000, 200000) : 0,
                    ]);
                }
            }
        }
    }
}
