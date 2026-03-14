<?php

namespace App\Patterns\Behavioral\Observer;

use SplObserver;

class AlertSubject implements \SplSubject
{
    private \SplObjectStorage $observers;
    private AlertLevel $alertLevel;

    public function __construct()
    {
        $this->observers = new \SplObjectStorage();
    }

    public function attach(SplObserver $observer): void
    {
        $this->observers->attach($observer);
    }

    public function detach(SplObserver $observer): void
    {
        $this->observers->detach($observer);
    }

    public function notify(): void
    {
        foreach ($this->observers as $observer) {
            $observer->update($this);
        }
    }

    public function setAlertLevel(AlertLevel $level): void
    {
        $this->alertLevel = $level;
        $this->notify();
    }

    public function getAlertLevel(): AlertLevel
    {
        return $this->alertLevel;
    }
}
