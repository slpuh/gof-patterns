<?php

namespace App\Patterns\Behavioral\Observer;

use SplSubject;

class AirportAlertObserver implements \SplObserver
{
    private array $log = [];

    public function update(SplSubject $subject): void
    {

        /** @var AlertSubject $subject */
        $level = $subject->getAlertLevel();

        if ($level === AlertLevel::Orange) {
            $this->log[] = "[Аеропорт] Рівень '{$level->label()}': рейси скасовано, термінал закрито.";
        }
    }

    public function getLog(): array
    {
        return $this->log;
    }
}