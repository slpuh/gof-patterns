<?php

namespace App\Patterns\Structural\Bridge;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $ukrainian = new UkrainianFood();
        $japanese = new JapaneseFood();
        $american = new AmericanFood();

        $output[] = "=== Bridge Pattern Demo ===\n";

        $output[] = str_repeat('-', 40);
        $output[] = "=== Перша страва — різні кухні ===\n";

        $ukrainianFirst = new FirstCourse($ukrainian);
        $output[] = $ukrainianFirst->cook();
        $output[] = $ukrainianFirst->serve();

        $japaneseFirst = new FirstCourse($japanese);
        $output[] = $japaneseFirst->cook();
        $output[] = $japaneseFirst->serve();

        $americanFirst = new FirstCourse($american);
        $output[] = $americanFirst->cook();
        $output[] = $americanFirst->serve();

        $output[] = str_repeat('-', 40);
        $output[] = "=== Японська кухня — всі страви ===\n";

        $output[] = $japaneseFirst->cook();
        $output[] = $japaneseFirst->serve();

        $japaneseSecond = new SecondCourse($japanese);
        $output[] = $japaneseSecond->cook();
        $output[] = $japaneseSecond->serve();

        $japaneseFinal = new FinalCourse($japanese);
        $output[] = $japaneseFinal->cook();
        $output[] = $japaneseFinal->serve();

        return $output;
    }
}