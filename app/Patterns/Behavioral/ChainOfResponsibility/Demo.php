<?php

namespace App\Patterns\Behavioral\ChainOfResponsibility;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Chain Of Responsibility Pattern Demo ===\n";

        $police    = new PoliceHandler();
        $fire      = new FireHandler();
        $ambulance = new AmbulanceHandler();

        $police->setNext($fire)->setNext($ambulance);

        $requests = [
            ['issue' => 'crime',   'level' => 2],
            ['issue' => 'fire',    'level' => 3],
            ['issue' => 'medical', 'level' => 1],
        ];

        foreach ($requests as $request) {
            $output[] = str_repeat('-', 40);
            $output[] = $police->handle($request);
        }

        $output[] = str_repeat('-', 40);
        $output[] = "\nНевідомий запит:";

        try {
            $output[] = $police->handle(['issue' => 'flood', 'level' => 5]);
        } catch (\RuntimeException $e) {
            $output[] = $e->getMessage();
        }

        return $output;
    }
}

