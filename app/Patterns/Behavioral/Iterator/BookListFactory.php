<?php

namespace App\Patterns\Behavioral\Iterator;

use Faker\Factory;
use Random\RandomException;

class BookListFactory
{
    /**
     * @throws RandomException
     */
    public static function create(int $count = 20, string $locale = 'en_US'): array
    {
        $faker = Factory::create($locale);
        $books = [];

        for ($i = 0; $i < $count; $i++) {
            $author = "{$faker->lastName} {$faker->firstName}";

            $words = $faker->words(random_int(1, 4));
            $title = implode(' ', array_map('ucfirst', $words));

            $year = $faker->numberBetween(1800, (int)date('Y'));

            $books[] = new Book($author, $title, $year);
        }

        return $books;
    }
}

