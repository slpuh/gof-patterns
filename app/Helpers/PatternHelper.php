<?php

namespace App\Helpers;

use Exception;

class PatternHelper
{
    private const CATEGORIES = ['Creational', 'Structural', 'Behavioral'];

    private static function getPatternsDir(): string
    {
        return __DIR__ . '/../Patterns';
    }

    /**
     * Получить все паттерны
     */
    public static function getAllPatterns(): array
    {
        $patternsDir = self::getPatternsDir();
        $result = [];

        foreach (self::CATEGORIES as $category) {
            $categoryPath = $patternsDir . '/' . $category;

            if (!is_dir($categoryPath)) {
                continue;
            }

            $patterns = array_filter(
                scandir($categoryPath),
                fn($item) => $item !== '.' && $item !== '..'
                    && is_dir($categoryPath . '/' . $item)
            );

            $result[$category] = array_values($patterns);
        }

        return $result;
    }

    public static function findPattern(string $patternName): ?array
    {
        $patternsDir = self::getPatternsDir();

        foreach (self::CATEGORIES as $category) {
            $patternPath = $patternsDir . '/' . $category . '/' . $patternName;

            if (is_dir($patternPath)) {
                return [
                    'name' => $patternName,
                    'category' => $category,
                    'path' => $patternPath
                ];
            }
        }

        return null;
    }

    public static function getPatternInfo(string $category, string $name): ?array
    {
        $patternPath = self::getPatternsDir() . "/{$category}/{$name}";

        if (!is_dir($patternPath)) {
            return null;
        }

        $testPath = __DIR__ . "/../../tests/{$category}/{$name}Test.php";

        return [
            'name' => $name,
            'category' => $category,
            'hasDemo' => class_exists("App\\Patterns\\{$category}\\{$name}\\Demo"),
            'hasTests' => file_exists($testPath)
        ];
    }

    /**
     * @throws Exception
     */
    public static function runDemo(string $category, string $name): array
    {
        $demoClass = "App\\Patterns\\{$category}\\{$name}\\Demo";

        if (!class_exists($demoClass)) {
            throw new Exception("Class Demo not found for pattern {$name}");
        }

        if (!method_exists($demoClass, 'run')) {
            throw new Exception("The run() method is missing from the class Demo");
        }

        return $demoClass::run();
    }
}