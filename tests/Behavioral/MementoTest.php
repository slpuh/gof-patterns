<?php

namespace Tests\Behavioral;

use App\Patterns\Behavioral\Memento\DocumentEditor;
use App\Patterns\Behavioral\Memento\EditorHistory;
use PHPUnit\Framework\TestCase;

class MementoTest extends TestCase
{
    public function testSaveIncrementsVersionAndStoresContent(): void
    {
        $editor = new DocumentEditor();
        $editor->setContent('Text');

        $memento = $editor->save();

        $this->assertSame(1, $memento->getVersion());
        $this->assertSame('Text', $memento->getDocument());
        $this->assertSame(1, $editor->getVersion());
    }

    public function testMultipleSavesIncrementVersions(): void
    {
        $editor = new DocumentEditor();

        $editor->setContent('First');
        $memento1 = $editor->save();

        $editor->setContent('Second');
        $memento2 = $editor->save();

        $this->assertSame(1, $memento1->getVersion());
        $this->assertSame(2, $memento2->getVersion());
    }

    public function testRestoreRestoresDocumentAndVersion(): void
    {
        $editor = new DocumentEditor();
        $editor->setContent('First');
        $memento = $editor->save();

        $editor->setContent('Second');
        $editor->restore($memento);

        $this->assertSame('First', $editor->getContent());
        $this->assertSame(1, $editor->getVersion());
    }

    public function testHistoryReturnsCorrectVersion(): void
    {
        $editor = new DocumentEditor();
        $history = new EditorHistory();

        $editor->setContent('First');
        $history->push($editor->save());

        $editor->setContent('Second');
        $history->push($editor->save());

        $editor->restore($history->get(1));

        $this->assertSame('First', $editor->getContent());
        $this->assertSame(1, $editor->getVersion());
    }

    public function testHistoryReturnsNullForMissingVersion(): void
    {
        $history = new EditorHistory();

        $this->assertNull($history->get(99));
    }
}
