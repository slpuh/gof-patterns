<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\TemplateMethod\DateFileWriter;
use App\Patterns\Behavioral\TemplateMethod\TimeFileWriter;
use PHPUnit\Framework\TestCase;

class TemplateMethodTest extends TestCase
{
    private string $logsDir;

    protected function setUp(): void
    {
        $this->logsDir = __DIR__ . '/../../logs';
        @mkdir($this->logsDir, 0755, true);
        $file = $this->logsDir . '/data.log';
        if (file_exists($file)) {
            unlink($file);
        }
    }

    protected function tearDown(): void
    {
        $file = $this->logsDir . '/data.log';
        if (file_exists($file)) {
            unlink($file);
        }
    }

    public function testDateWriterCreatesFileWithDate(): void
    {
        $expectedDate = date('Y-m-d');
        $writer = new DateFileWriter();
        $result = $writer->write();

        $this->assertFileExists($this->logsDir . '/data.log');
        $content = trim(file_get_contents($this->logsDir . '/data.log'));
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', $content);
        $this->assertStringContainsString($expectedDate, $result);
    }

    public function testTimeWriterCreatesFileWithTime(): void
    {
        $writer = new TimeFileWriter();
        $result = $writer->write();

        $this->assertFileExists($this->logsDir . '/data.log');
        $content = trim(file_get_contents($this->logsDir . '/data.log'));
        $this->assertMatchesRegularExpression('/^\d{2}:\d{2}:\d{2}$/', $content);
        $this->assertStringContainsString('data.log', $result);
    }
}
