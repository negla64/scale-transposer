<?php

namespace Negla\ScaleTransposer;
use Negla\ScaleTransposer\Enums\Notation;

class NoteDictionary
{

    private readonly Notation $notation;
    private readonly array $reverseNotes;
    public function __construct(Notation $notation = Notation::Flat)
    {
        $this->notation = $notation;
        $this->reverseNotes = array_flip(self::NOTES);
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

    public function toNote(int $number): string
    {
        if ($number < 0 || $number > 11) {
            throw new \InvalidArgumentException(
                'Note number must be between 0 and 11.'
            );
        }

        if (isset($this->reverseNotes[$number])) {
            return $this->reverseNotes[$number];
        }

        $baseNumber = $number - $this->notation->value;

        return mb_convert_kana(
            $this->reverseNotes[$baseNumber],
            'c',
            'UTF-8'
        );
    }
}
