<?php

namespace App\Patterns\Behavioral\Observer;

use SplSubject;

class RoadServiceAlertObserver implements \SplObserver
{
    private array $log = [];

    public function update(SplSubject $subject): void
    {
        /** @var AlertSubject $subject */
        $level = $subject->getAlertLevel();

        if ($level === AlertLevel::Red) {
            $this->log[] = "[Дорожня служба] Рівень '{$level->label()}': перекрито небезпечні ділянки доріг.";
        }
    }

    public function getLog(): array
    {
        return $this->log;
    }
}