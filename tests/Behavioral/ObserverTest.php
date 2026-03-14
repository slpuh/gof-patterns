<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\Observer\AlertLevel;
use App\Patterns\Behavioral\Observer\AlertSubject;
use App\Patterns\Behavioral\Observer\AirportAlertObserver;
use App\Patterns\Behavioral\Observer\RoadServiceAlertObserver;
use App\Patterns\Behavioral\Observer\SchoolAlertObserver;
use PHPUnit\Framework\TestCase;

class ObserverTest extends TestCase
{
    public function testSchoolReactsToYellow(): void
    {
        $service = new AlertSubject();
        $school = new SchoolAlertObserver();
        $service->attach($school);

        $service->setAlertLevel(AlertLevel::Yellow);

        $this->assertCount(1, $school->getLog());
    }

    public function testAirportReactsToOrange(): void
    {
        $service = new AlertSubject();
        $airport = new AirportAlertObserver();
        $service->attach($airport);

        $service->setAlertLevel(AlertLevel::Orange);

        $this->assertCount(1, $airport->getLog());
    }

    public function testRoadServiceReactsToRed(): void
    {
        $service = new AlertSubject();
        $roadService = new RoadServiceAlertObserver();
        $service->attach($roadService);

        $service->setAlertLevel(AlertLevel::Red);

        $this->assertCount(1, $roadService->getLog());
    }

    public function testSchoolDoesNotReactToRed(): void
    {
        $service = new AlertSubject();
        $school = new SchoolAlertObserver();
        $service->attach($school);

        $service->setAlertLevel(AlertLevel::Red);

        $this->assertCount(0, $school->getLog());
    }

    public function testDetachedObserverDoesNotReceiveNotification(): void
    {
        $service = new AlertSubject();
        $school = new SchoolAlertObserver();
        $service->attach($school);
        $service->detach($school);

        $service->setAlertLevel(AlertLevel::Yellow);

        $this->assertCount(0, $school->getLog());
    }
}