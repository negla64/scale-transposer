<?php

namespace Negla\ScaleTransposer;

use Negla\ScaleTransposer\Enums\InstrumentKey;
use Negla\ScaleTransposer\Enums\Notation;

class ScaleTransposer
{
    public function transpose(
        string $text,
        InstrumentKey $fromInstrument = InstrumentKey::C,
        InstrumentKey $toInstrument = InstrumentKey::C,
        int $semitones = 0,
        Notation $inputNotation = Notation::Flat,
        Notation $outputNotation = Notation::Flat,
    ): string {
        $inputDictionary = new NoteDictionary($inputNotation);
        $outputDictionary = new NoteDictionary($outputNotation);

        $shift = $fromInstrument->value
            - $toInstrument->value
            + ($semitones % 12);

        $shift = (($shift % 12) + 12) % 12;

        $result = '';

        foreach (mb_str_split($text, 1, 'UTF-8') as $char) {
            $number = $inputDictionary->toNumber($char);

            if ($number === null) {
                $result .= $char;
                continue;
            }

            $transposedNumber = ($number + $shift) % 12;

            $result .= $outputDictionary->toNote($transposedNumber);
        }

        return $result;
    }
}
