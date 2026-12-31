<?php

namespace Negla\ScaleTransposer\Tests;

use Negla\ScaleTransposer\NoteDictionary;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NoteDictionaryTest extends TestCase
{
    public static function noteProvider(): array
    {
        return [
            'ドは0'  => ['ド', 0],
            'レは2'  => ['レ', 2],
            'ミは4'  => ['ミ', 4],
            'フは5'  => ['フ', 5],
            'ソは7'  => ['ソ', 7],
            'ラは9'  => ['ラ', 9],
            'シは11' => ['シ', 11],
        ];
    }

    #[DataProvider('noteProvider')]
    public function testToNumber(string $note, int $expected): void
    {
        $dictionary = new NoteDictionary();

        $result = $dictionary->toNumber($note);

        $this->assertSame($expected, $result);
    }

    public function testUnknownNoteReturnsNull(): void
    {
        $dictionary = new NoteDictionary();

        $result = $dictionary->toNumber('も');

        $this->assertNull($result);
    }
}