<?php

namespace Negla\ScaleTransposer\Tests;

use Negla\ScaleTransposer\NoteDictionary;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Negla\ScaleTransposer\Enums\Notation;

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

    public static function accidentalProvider(): array
    {
        return [
            'Flat: どは11'  => [Notation::Flat, 'ど', 11],
            'Flat: れは1'   => [Notation::Flat, 'れ', 1],
            'Flat: みは3'   => [Notation::Flat, 'み', 3],
            'Flat: ふは4'   => [Notation::Flat, 'ふ', 4],
            'Flat: そは6'   => [Notation::Flat, 'そ', 6],
            'Flat: らは8'   => [Notation::Flat, 'ら', 8],
            'Flat: しは10'  => [Notation::Flat, 'し', 10],

            'Sharp: どは1'  => [Notation::Sharp, 'ど', 1],
            'Sharp: れは3'  => [Notation::Sharp, 'れ', 3],
            'Sharp: みは5'  => [Notation::Sharp, 'み', 5],
            'Sharp: ふは6'  => [Notation::Sharp, 'ふ', 6],
            'Sharp: そは8'  => [Notation::Sharp, 'そ', 8],
            'Sharp: らは10' => [Notation::Sharp, 'ら', 10],
            'Sharp: しは0'  => [Notation::Sharp, 'し', 0],
        ];
    }

    #[DataProvider('noteProvider')]
    public function testToNumber(string $note, int $expected): void
    {
        $dictionary = new NoteDictionary();

        $result = $dictionary->toNumber($note);

        $this->assertSame($expected, $result);
    }

    #[DataProvider('accidentalProvider')]
    public function testAccidentalToNumber(
        Notation $notation,
        string $note,
        int $expected,
    ): void {
        $dictionary = new NoteDictionary($notation);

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
