<?php

namespace App\Patterns\Behavioral\Memento;

class Demo
{
    public static function run(): array
    {
        $output = [];

        $output[] = "=== Memento Pattern Demo ===\n";

        $editor = new DocumentEditor();
        $history = new EditorHistory();

        self::saveVersion($editor, $history, 'Перший варіант документа.', $output);
        self::saveVersion($editor, $history, 'Другий варіант документа.', $output);
        self::saveVersion($editor, $history, 'Третій варіант документа.', $output);

        $output[] = "\nПовертаємось до версії 1:";
        $editor->restore($history->get(1));
        $output[] = "Поточна v{$editor->getVersion()}: {$editor->getContent()}";

        $output[] = str_repeat('-', 40);

        return $output;
    }

    private static function saveVersion(DocumentEditor $editor, EditorHistory $history, string $content, array &$output): void
    {
        $editor->setContent($content);
        $history->push($editor->save());
        $output[] = "Збережено v{$editor->getVersion()}: {$editor->getContent()}";
    }
}
