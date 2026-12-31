<?php

namespace Negla\ScaleTransposer;

use Negla\ScaleTransposer\Enums\InstrumentKey;
use Negla\ScaleTransposer\Enums\Notation;

/**
 * 管の違いによる音名変換および半音単位の移調を行う。
 */
class ScaleTransposer
{
    /**
     * 音名を含む文字列を移調する。
     *
     * 管の変換では実音の音高クラスを維持する。
     * オクターブの違いは考慮しない。
     * 音名として解釈できない文字はそのまま維持する。
     *
     * @param string $text 入力文字列
     * @param InstrumentKey $fromInstrument 入力側の管
     * @param InstrumentKey $toInstrument 出力側の管
     * @param int $semitones 追加の移調幅（半音単位）
     * @param Notation $inputNotation 入力側の半音表記
     * @param Notation $outputNotation 出力側の半音表記
     */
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

        // 管の差と追加の移調幅を合算する
        $shift = $fromInstrument->value
            - $toInstrument->value
            + ($semitones % 12);

        // 負の移調幅を含めて0～11に正規化する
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
