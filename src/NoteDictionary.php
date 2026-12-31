<?php

namespace Negla\ScaleTransposer;
use Negla\ScaleTransposer\Enums\Notation;

class NoteDictionary
{
    public function __construct(
        private readonly Notation $notation = Notation::Flat,
    ) {

    }
    private const NOTES = [
        'ド' => 0,
        'レ' => 2,
        'ミ' => 4,
        'フ' => 5,
        'ソ' => 7,
        'ラ' => 9,
        'シ' => 11,
    ];



    public function toNumber(string $note): ?int
    {
        $katakana = mb_convert_kana($note, 'C', 'UTF-8');

        $number = self::NOTES[$katakana] ?? null;

        if ($number === null) {
            return null;
        }

        if ($note !== $katakana) {
            $number += $this->notation->value;
        }

        return ($number + 12) % 12;
    }
}
