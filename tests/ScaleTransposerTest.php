<?php

namespace Negla\ScaleTransposer\Tests;

use Negla\ScaleTransposer\Enums\InstrumentKey;
use Negla\ScaleTransposer\ScaleTransposer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Negla\ScaleTransposer\Enums\Notation;

class ScaleTransposerTest extends TestCase
{
    public static function instrumentProvider(): array
    {
        return [
            'C → C'   => [InstrumentKey::C, InstrumentKey::C, 'ド'],
            'C → B♭'  => [InstrumentKey::C, InstrumentKey::BFlat, 'レ'],
            'B♭ → C'  => [InstrumentKey::BFlat, InstrumentKey::C, 'し'],
            'C → E♭'  => [InstrumentKey::C, InstrumentKey::EFlat, 'ラ'],
            'E♭ → C'  => [InstrumentKey::EFlat, InstrumentKey::C, 'み'],
            'B♭ → E♭' => [InstrumentKey::BFlat, InstrumentKey::EFlat, 'ソ'],
            'E♭ → B♭' => [InstrumentKey::EFlat, InstrumentKey::BFlat, 'フ'],
            'B♭ → D♭' => [InstrumentKey::BFlat, InstrumentKey::DFlat, 'ラ'],
        ];
    }

    #[DataProvider('instrumentProvider')]
    public function testInstrumentConversion(
        InstrumentKey $fromInstrument,
        InstrumentKey $toInstrument,
        string $expected,
    ): void {
        $transposer = new ScaleTransposer();

        $result = $transposer->transpose(
            text: 'ド',
            fromInstrument: $fromInstrument,
            toInstrument: $toInstrument,
        );

        $this->assertSame($expected, $result);
    }

    public static function textProvider(): array
    {
        return [
            '複数音'         => ['ドレミ', 'レミそ'],
            '半角スペース'   => ['ド レ ミ', 'レ ミ そ'],
            '全角スペース'   => ['ド　レ　ミ', 'レ　ミ　そ'],
            '小節線'         => ['ドレ｜ミフ', 'レミ｜そソ'],
            '長音符'         => ['ドーレー', 'レーミー'],
            '改行'           => ["ドレ\nミフ", "レミ\nそソ"],
            '空文字'         => ['', ''],
            '音名以外の文字' => ['123ABC', '123ABC'],
        ];
    }

    #[DataProvider('textProvider')]
    public function testTextConversion(
        string $text,
        string $expected,
    ): void {
        $transposer = new ScaleTransposer();

        $result = $transposer->transpose(
            text: $text,
            fromInstrument: InstrumentKey::C,
            toInstrument: InstrumentKey::BFlat,
        );

        $this->assertSame($expected, $result);
    }

    public static function semitoneProvider(): array
    {
        return [
            '変化なし'             => ['ド', 0, 'ド'],
            '半音上げる'           => ['ド', 1, 'れ'],
            '半音下げる'           => ['ド', -1, 'シ'],
            '上方向の境界越え'     => ['シ', 1, 'ド'],
            '1オクターブ上'        => ['ド', 12, 'ド'],
            '1オクターブ下'        => ['ド', -12, 'ド'],
            '1オクターブ超の上昇'  => ['ド', 13, 'れ'],
            '1オクターブ超の下降'  => ['ド', -13, 'シ'],
            '2オクターブ超の下降'  => ['ド', -25, 'シ'],
            '複数音の移調'         => ['ドミソ', 3, 'みソし'],
        ];
    }

    #[DataProvider('semitoneProvider')]
    public function testSemitoneConversion(
        string $text,
        int $semitones,
        string $expected,
    ): void {
        $transposer = new ScaleTransposer();

        $result = $transposer->transpose(
            text: $text,
            semitones: $semitones,
        );

        $this->assertSame($expected, $result);
    }

    public static function notationProvider(): array
    {
        return [
            'Flat → Flat' => [
                Notation::Flat, Notation::Flat,
                'れみそらし', 'れみそらし',
            ],
            'Flat → Sharp' => [
                Notation::Flat, Notation::Sharp,
                'れみそらし', 'どれふそら',
            ],
            'Sharp → Flat' => [
                Notation::Sharp, Notation::Flat,
                'どれふそら', 'れみそらし',
            ],
            'Sharp → Sharp' => [
                Notation::Sharp, Notation::Sharp,
                'どれふそら', 'どれふそら',
            ],
            'Flatの異名同音' => [
                Notation::Flat, Notation::Sharp,
                'どふ', 'シミ',
            ],
            'Sharpの異名同音' => [
                Notation::Sharp, Notation::Flat,
                'みし', 'フド',
            ],
        ];
    }

    #[DataProvider('notationProvider')]
    public function testNotationConversion(
        Notation $inputNotation,
        Notation $outputNotation,
        string $text,
        string $expected,
    ): void {
        $transposer = new ScaleTransposer();

        $result = $transposer->transpose(
            text: $text,
            inputNotation: $inputNotation,
            outputNotation: $outputNotation,
        );

        $this->assertSame($expected, $result);
    }

    public function testCombinedConversion(): void
    {
        $transposer = new ScaleTransposer();

        $result = $transposer->transpose(
            text: 'ドれミ',
            fromInstrument: InstrumentKey::BFlat,
            toInstrument: InstrumentKey::EFlat,
            semitones: 1,
            inputNotation: Notation::Flat,
            outputNotation: Notation::Sharp,
        );

        $this->assertSame('そラド', $result);
    }

    public function testInstrumentRoundTrip(): void
    {
        $transposer = new ScaleTransposer();

        $original = "ドレミフ｜ソラシド\nれみそらし";

        $converted = $transposer->transpose(
            text: $original,
            fromInstrument: InstrumentKey::BFlat,
            toInstrument: InstrumentKey::EFlat,
            outputNotation: Notation::Sharp,
        );

        $restored = $transposer->transpose(
            text: $converted,
            fromInstrument: InstrumentKey::EFlat,
            toInstrument: InstrumentKey::BFlat,
            inputNotation: Notation::Sharp,
        );

        $this->assertSame($original, $restored);
    }

    public function testSemitonesCancelInstrumentShift(): void
    {
        $transposer = new ScaleTransposer();

        $result = $transposer->transpose(
            text: 'ドレミフソラシ',
            fromInstrument: InstrumentKey::C,
            toInstrument: InstrumentKey::BFlat,
            semitones: -2,
        );

        $this->assertSame('ドレミフソラシ', $result);
    }

}
