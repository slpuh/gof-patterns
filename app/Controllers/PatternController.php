<?php

namespace App\Controllers;

use App\Helpers\PatternHelper;
use App\Services\Logger;

class PatternController extends BaseController
{
    public function show(string $category, string $name): void
    {
        $patternInfo = PatternHelper::getPatternInfo($category, $name);

        if (!$patternInfo) {
            $this->notFound("Pattern \"" . ucfirst($category) . " / " . ucfirst($name) . "\" not found.");
            return;
        }

        $this->render('pattern-detail', compact('patternInfo'));
    }

    public function runDemo(string $category, string $name): void
    {
        header('Content-Type: application/json');

        try {
            $demoClass = "App\\Patterns\\{$category}\\{$name}\\Demo";

            if (!class_exists($demoClass)) {
                throw new \Exception("Demo class not found");
            }

            $output = $demoClass::run();

            echo json_encode([
                'success' => true,
                'output' => $output,
                'timestamp' => date('Y-m-d H:i:s')
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        } catch (\Exception $e) {
            Logger::getLogger()->error($e->getMessage(), ['trace' => $e->getTrace()]);
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}