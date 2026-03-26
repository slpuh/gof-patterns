<?php

namespace App\Patterns\Behavioral\State;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== State Pattern Demo ===\n";

        $output[] = str_repeat('-', 40);

        $oven = new Oven();

        try {
            $oven->bake();
        } catch (InvalidOvenStateException $e) {
            $output[] = "\nСпроба випікати в холодній печі: " . $e->getMessage();
        }

        $oven->heatUp();
        $output[] = "\nПіч прогріта — стан: ReadyOvenState";

        $output[] = $oven->bake();

        $oven->overheat();
        $output[] = "\nПіч перегрілася — стан: OverheatedOvenState";

        try {
            $oven->bake();
        } catch (InvalidOvenStateException $e) {
            $output[] = "\nСпроба випікати в перегрітій печі: " . $e->getMessage();
        }

        $oven->heatUp();
        $output[] = "\nПіч знову готова — стан: ReadyOvenState";
        $output[] = $oven->bake();

        $output[] = str_repeat('-', 40);

        return $output;
    }
}
