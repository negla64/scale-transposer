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

    public function testNegativeNumberThrowsException(): void
    {
        $dictionary = new NoteDictionary();

        $this->expectException(\InvalidArgumentException::class);

        $dictionary->toNote(-1);
    }

    public function testNumberAboveElevenThrowsException(): void
    {
        $dictionary = new NoteDictionary();

        $this->expectException(\InvalidArgumentException::class);

        $dictionary->toNote(12);
    }

    public function testUnknownNoteReturnsNull(): void
    {
        $dictionary = new NoteDictionary();

        $result = $dictionary->toNumber('も');

        $this->assertNull($result);
    }

    public static function numberProvider(): array
    {
        return [
            'Flat: 0はド'  => [Notation::Flat, 0, 'ド'],
            'Flat: 1はれ'  => [Notation::Flat, 1, 'れ'],
            'Flat: 2はレ'  => [Notation::Flat, 2, 'レ'],
            'Flat: 3はみ'  => [Notation::Flat, 3, 'み'],
            'Flat: 4はミ'  => [Notation::Flat, 4, 'ミ'],
            'Flat: 5はフ'  => [Notation::Flat, 5, 'フ'],
            'Flat: 6はそ'  => [Notation::Flat, 6, 'そ'],
            'Flat: 7はソ'  => [Notation::Flat, 7, 'ソ'],
            'Flat: 8はら'  => [Notation::Flat, 8, 'ら'],
            'Flat: 9はラ'  => [Notation::Flat, 9, 'ラ'],
            'Flat: 10はし' => [Notation::Flat, 10, 'し'],
            'Flat: 11はシ' => [Notation::Flat, 11, 'シ'],

            'Sharp: 0はド'  => [Notation::Sharp, 0, 'ド'],
            'Sharp: 1はど'  => [Notation::Sharp, 1, 'ど'],
            'Sharp: 2はレ'  => [Notation::Sharp, 2, 'レ'],
            'Sharp: 3はれ'  => [Notation::Sharp, 3, 'れ'],
            'Sharp: 4はミ'  => [Notation::Sharp, 4, 'ミ'],
            'Sharp: 5はフ'  => [Notation::Sharp, 5, 'フ'],
            'Sharp: 6はふ'  => [Notation::Sharp, 6, 'ふ'],
            'Sharp: 7はソ'  => [Notation::Sharp, 7, 'ソ'],
            'Sharp: 8はそ'  => [Notation::Sharp, 8, 'そ'],
            'Sharp: 9はラ'  => [Notation::Sharp, 9, 'ラ'],
            'Sharp: 10はら' => [Notation::Sharp, 10, 'ら'],
            'Sharp: 11はシ' => [Notation::Sharp, 11, 'シ'],
        ];
    }

    #[DataProvider('numberProvider')]
    public function testToNote(
        Notation $notation,
        int $number,
        string $expected,
    ): void {
        $dictionary = new NoteDictionary($notation);

        $result = $dictionary->toNote($number);

        $this->assertSame($expected, $result);
    }
}
