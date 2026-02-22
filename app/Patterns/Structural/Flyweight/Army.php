<?php

namespace App\Patterns\Structural\Flyweight;

class Army
{
    /**
     * @var array
     */
    private array $units = [];
    private UnitTypeFactory $factory;

    public function __construct(private readonly string $name)
    {
        $this->factory = new UnitTypeFactory();
    }

    public function addUnit(
        float $x, float $y,
        string $typeName, string $texture, string $sound
    ): void {
        $type = $this->factory->getType($typeName, $texture, $sound);
        $this->units[] = new Unit($x, $y, $type);
    }

    public function move(float $x, float $y): void
    {
        foreach ($this->units as $unit) {
            $unit->move($x, $y);
        }
    }

    public function render(): string
    {
        $output = "\n>> Армія \"{$this->name}\":\n\n";
        foreach ($this->units as $unit) {
            $output .= $unit->render();
        }
        return $output;
    }

    public function showStats(): string
    {
        return "\n>> Статистика армії \"{$this->name}\": "
            . count($this->units) . " юнітів, "
            . "важких (текстура, звук): {$this->factory->getTypeCount()}\n";
    }
}
