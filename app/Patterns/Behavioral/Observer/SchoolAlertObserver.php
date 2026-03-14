<?php

namespace App\Patterns\Behavioral\Observer;

use SplSubject;

class SchoolAlertObserver implements \SplObserver
{
    private array $log = [];

    public function update(SplSubject $subject): void
    {
        /** @var AlertSubject $subject */
        $level = $subject->getAlertLevel();

        if ($level === AlertLevel::Yellow) {
            $this->log[] = "[Школа] Рівень '{$level->label()}': учнів відправлено додому.";
        }
    }

    public function getLog(): array
    {
        return $this->log;
    }
}