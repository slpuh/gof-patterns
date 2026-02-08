<?php

/**
 * CLI interface for working with design patterns
 *
 * Usage:
 * cli-patterns <command> [arguments]
 *
 * Commands:
 * list - List all patterns
 * demo <pattern> - Run a pattern demo
 * help - Show help
 */

require_once __DIR__ . '/../app/bootstrap.php';

use App\Helpers\PatternHelper;

class CLI
{
    private array $argv;
    private array $colors;

    public function __construct(array $argv)
    {
        $this->argv = $argv;
        $this->initColors();
    }

    private function initColors(): void
    {
        $this->colors = [
            'reset'   => "\033[0m",
            'bold'    => "\033[1m",
            'red'     => "\033[31m",
            'green'   => "\033[32m",
            'yellow'  => "\033[33m",
            'blue'    => "\033[34m",
            'magenta' => "\033[35m",
            'cyan'    => "\033[36m",
            'white'   => "\033[37m",
        ];
    }

    private function color(string $text, string $color): string
    {
        return $this->colors[$color] . $text . $this->colors['reset'];
    }

    public function run(): void
    {
        $command = $this->argv[1] ?? 'help';
        $argument = $this->argv[2] ?? null;

        try {
            match($command) {
                'list' => $this->listPatterns(),
                'demo' => $this->runDemo($argument),
                'help', '--help', '-h' => $this->showHelp(),
                default => $this->unknownCommand($command)
            };
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            exit(1);
        }
    }

    private function listPatterns(): void
    {
        $patterns = PatternHelper::getAllPatterns();

        echo "\n";
        echo $this->color("📚 Available Design Patterns", 'bold') . "\n";
        echo str_repeat("=", 70) . "\n\n";

        foreach ($patterns as $category => $patternList) {
            echo $this->color("  {$category}", 'cyan') .
                $this->color(" (" . count($patternList) . ")", 'white') . "\n";

            foreach ($patternList as $pattern) {
                $info = PatternHelper::getPatternInfo($category, $pattern);

                $badges = [];
                if (!empty($info['hasDemo'])) {
                    $badges[] = $this->color('✅', 'green');
                }

                $badgeStr = !empty($badges) ? ' ' . implode(' ', $badges) : '';

                echo "    • {$pattern}{$badgeStr}\n";
            }
            echo "\n";
        }

        echo $this->color("Legend:", 'yellow') . " ";
        echo $this->color("✅", 'green') . " = Has Demo\n";
    }

    /**
     * @throws Exception
     */
    private function runDemo(?string $pattern): void
    {
        if (!$pattern) {
            throw new \Exception(
                "Pattern name required.\n" .
                "Usage: cli-patterns demo <PatternName>\n" .
                "Example: cli-patterns demo Singleton"
            );
        }

        $patternData = PatternHelper::findPattern($pattern);

        if (!$patternData) {
            throw new \Exception(
                "Pattern '{$pattern}' not found.\n" .
                "Run 'cli-patterns list' to see available patterns."
            );
        }

        $output = PatternHelper::runDemo($patternData['category'], $pattern);

        echo "\n";
        echo str_repeat("=", 70) . "\n";
        echo $this->color("  ✅  {$pattern} Pattern Demo", 'bold') .
            $this->color(" ({$patternData['category']})", 'cyan') . "\n";
        echo str_repeat("=", 70) . "\n\n";

        foreach ($output as $line) {
            echo $line . "\n";
        }

        echo "\n" . str_repeat("=", 70) . "\n";
    }


    private function showHelp(): void
    {
        echo "\n";
        echo $this->color("╔════════════════════════════════════════════════════════════════╗", 'cyan') . "\n";
        echo $this->color("║       Design Patterns - CLI Tool                               ║", 'cyan') . "\n";
        echo $this->color("╚════════════════════════════════════════════════════════════════╝", 'cyan') . "\n";
        echo "\n";

        echo $this->color("Usage:", 'bold') . "\n";
        echo "  cli-patterns <command> [arguments]\n\n";

        echo $this->color("Commands:", 'bold') . "\n";
        echo "  " . $this->color("list", 'green') . "                   List all available patterns\n";
        echo "  " . $this->color("demo", 'green') . " <Pattern>         Run pattern demonstration\n";
        echo "  " . $this->color("help", 'green') . "                   Show this help\n";
        echo "\n";

        echo $this->color("Examples:", 'bold') . "\n";
        echo "  cli-patterns list\n";
        echo "  cli-patterns demo Singleton\n";
        echo "\n";

        echo $this->color("Or use Makefile shortcuts:", 'yellow') . "\n";
        echo "  make list\n";
        echo "  make demo pattern=Singleton\n";
        echo "\n";
    }

    /**
     * @throws Exception
     */
    private function unknownCommand(string $command): void
    {
        throw new \Exception(
            "Unknown command: '{$command}'\n" .
            "Run 'cli-patterns help' for available commands."
        );
    }

    private function error(string $message): void
    {
        echo "\n" . $this->color("❌ Error:", 'red') . " {$message}\n\n";
    }
}


$cli = new CLI($argv);
$cli->run();