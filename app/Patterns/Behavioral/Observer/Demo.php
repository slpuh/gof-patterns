<?php

namespace App\Patterns\Behavioral\Observer;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Observer Pattern Demo ===\n";

        $service = new AlertSubject();

        $school = new SchoolAlertObserver();
        $airport = new AirportAlertObserver();
        $roadService = new RoadServiceAlertObserver();

        $service->attach($school);
        $service->attach($airport);
        $service->attach($roadService);

        $output[] = "\n[Рівень: " . AlertLevel::Yellow->label() . "]";
        $service->setAlertLevel(AlertLevel::Yellow);

        self::collectLog($school->getLog(), $output);

        $output[] = "\n[Рівень: " . AlertLevel::Orange->label() . "]";
        $service->setAlertLevel(AlertLevel::Orange);

        self::collectLog($airport->getLog(), $output);

        $output[] = "\n[Рівень: " . AlertLevel::Red->label() . "]";
        $service->setAlertLevel(AlertLevel::Red);

        self::collectLog($roadService->getLog(), $output);

        $output[] = str_repeat('-', 40);

        return $output;
    }

    private static function collectLog(array $log, array &$output): void
    {
        foreach ($log as $entry) {
            $output[] = $entry;
        }
    }
}
