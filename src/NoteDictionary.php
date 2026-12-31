<?php

namespace Negla\ScaleTransposer;

class NoteDictionary
{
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
        return self::NOTES[$note] ?? null;
    }
}
