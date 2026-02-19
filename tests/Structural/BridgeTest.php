<?php

namespace Tests\Structural;

use App\Patterns\Structural\Bridge\AmericanFood;
use App\Patterns\Structural\Bridge\FinalCourse;
use App\Patterns\Structural\Bridge\FirstCourse;
use App\Patterns\Structural\Bridge\JapaneseFood;
use App\Patterns\Structural\Bridge\LunchInterface;
use App\Patterns\Structural\Bridge\SecondCourse;
use App\Patterns\Structural\Bridge\UkrainianFood;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class BridgeTest extends TestCase
{
    #[DataProvider('dishesProvider')]
    public function testCookContainsDishName(string $dishClass, LunchInterface $food, string $expected): void
    {
        $dish = new $dishClass($food);

        $this->assertStringContainsString($expected, $dish->cook());
        $this->assertStringContainsString($expected, $dish->serve());
    }

    public static function dishesProvider(): array
    {
        return [
            'ukrainian first'  => [FirstCourse::class,  new UkrainianFood(), 'Борщ'],
            'ukrainian second' => [SecondCourse::class,  new UkrainianFood(), 'Вареники'],
            'ukrainian final'  => [FinalCourse::class,   new UkrainianFood(), 'Сирники'],
            'japanese first'   => [FirstCourse::class,   new JapaneseFood(),  'Мисо суп'],
            'japanese second'  => [SecondCourse::class,   new JapaneseFood(),  'Суши'],
            'japanese final'   => [FinalCourse::class,    new JapaneseFood(),  'Моти'],
            'american first'   => [FirstCourse::class,   new AmericanFood(),  'Клем чаудер'],
            'american second'  => [SecondCourse::class,   new AmericanFood(),  'Стейк'],
            'american final'   => [FinalCourse::class,    new AmericanFood(),  'Чизкейк'],
        ];
    }

    public function testDifferentImplementationsAreIndependent(): void
    {
        $ukrainian = new FirstCourse(new UkrainianFood());
        $japanese = new FirstCourse(new JapaneseFood());

        $this->assertNotEquals($ukrainian->cook(), $japanese->cook());
        $this->assertNotEquals($ukrainian->serve(), $japanese->serve());
    }
}
