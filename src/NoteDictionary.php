<?php

namespace Negla\ScaleTransposer;

use Negla\ScaleTransposer\Enums\Notation;

/**
 * 独自の音名表記と0～11の音高クラスを相互変換する。
 */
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

    private readonly Notation $notation;

    /** @var array<int, string> */
    private readonly array $reverseNotes;

    public function __construct(Notation $notation = Notation::Flat)
    {
        $this->notation = $notation;
        $this->reverseNotes = array_flip(self::NOTES);
    }

    /**
     * 音名1文字を数値に変換する。
     *
     * ひらがなは指定された表記方法に従って半音変化させる。
     * 音名として解釈できない場合はnullを返す。
     *
     * @return int<0, 11>|null
     */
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

    /**
     * 数値を音名1文字に変換する。
     *
     * 白鍵に相当する音はカタカナを優先し、
     * 黒鍵に相当する音は指定された表記方法で出力する。
     *
     * @throws \InvalidArgumentException 数値が0～11の範囲外の場合
     */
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
