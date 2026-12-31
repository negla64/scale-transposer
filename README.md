# scale-transposer

[![Tests](https://github.com/negla64/scale-transposer/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/negla64/scale-transposer/actions/workflows/tests.yml)
![PHP](https://img.shields.io/badge/PHP-%5E8.2-777BB4?logo=php&logoColor=white)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A PHP library for musical transposition and note notation conversion.

管の異なる楽器間での音名変換および半音単位の移調を行うPHPライブラリです。

カタカナとひらがなを組み合わせた独自の音名表記を採用し、すべての音を1文字で表現します。
Word文書等でMSゴシックで歌詞と並べて書きやすいのです。

## Demo

[音階変換ツールを試す](https://cigneg.com/tool/transpose)

## Features

- 管の異なる楽器間での音名変換
- 半音単位での移調
- Flat（♭）・Sharp（♯）表記の相互変換
- 複数音の一括変換
- 空白・改行・小節線などの維持
- Laravelなどのフレームワークに依存しない実装

## Requirements

- PHP 8.2以上、9.0未満
- ext-mbstring
- Composer

## Notation

カタカナを自然音、ひらがなを半音変化させた音として扱います。

ファは1文字で表現するため「フ」と表記します。

| 音高クラス | 音名 | Flat | Sharp |
|---:|---|:---:|:---:|
| 0 | C | ド | ド |
| 1 | D♭ / C♯ | れ | ど |
| 2 | D | レ | レ |
| 3 | E♭ / D♯ | み | れ |
| 4 | E | ミ | ミ |
| 5 | F | フ | フ |
| 6 | G♭ / F♯ | そ | ふ |
| 7 | G | ソ | ソ |
| 8 | A♭ / G♯ | ら | そ |
| 9 | A | ラ | ラ |
| 10 | B♭ / A♯ | し | ら |
| 11 | B | シ | シ |

### 異名同音

入力時には以下の表記も受け付けます。

| 表記方法 | 入力 | 対応する音 |
|---|:---:|:---:|
| Flat | ど | シ |
| Flat | ふ | ミ |
| Sharp | み | フ |
| Sharp | し | ド |

出力時には、白鍵に相当する音はカタカナを優先します。

## Installation

リポジトリをcloneして、依存パッケージをインストールします。

```bash
git clone git@github.com:negla64/scale-transposer.git
cd scale-transposer
composer install
```

## Usage

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use Negla\ScaleTransposer\ScaleTransposer;
use Negla\ScaleTransposer\Enums\InstrumentKey;
use Negla\ScaleTransposer\Enums\Notation;

$transposer = new ScaleTransposer();
```

### 管の変換

テナーサックス（B♭管）からアルトサックス（E♭管）への変換例です。

```php
$result = $transposer->transpose(
    text: 'ドレミ',
    fromInstrument: InstrumentKey::BFlat,
    toInstrument: InstrumentKey::EFlat,
);

echo $result;
// ソラシ
```

### 半音単位の移調

```php
$result = $transposer->transpose(
    text: 'ドミソ',
    semitones: 3,
);

echo $result;
// みソし
```

負数を指定することで音を下げることもできます。

```php
$result = $transposer->transpose(
    text: 'ドレミ',
    semitones: -2,
);

echo $result;
// しドレ
```

### 表記方法の変換

```php
$result = $transposer->transpose(
    text: 'れみそらし',
    inputNotation: Notation::Flat,
    outputNotation: Notation::Sharp,
);

echo $result;
// どれふそら
```

### 複数条件を組み合わせた変換

```php
$result = $transposer->transpose(
    text: 'ドれミ',
    fromInstrument: InstrumentKey::BFlat,
    toInstrument: InstrumentKey::EFlat,
    semitones: 1,
    inputNotation: Notation::Flat,
    outputNotation: Notation::Sharp,
);

echo $result;
// そラド
```

## Parameters

| 引数 | 型 | デフォルト値 | 説明 |
|---|---|---|---|
| text | string | 必須 | 入力文字列 |
| fromInstrument | InstrumentKey | C | 入力側の管 |
| toInstrument | InstrumentKey | C | 出力側の管 |
| semitones | int | 0 | 追加の移調幅 |
| inputNotation | Notation | Flat | 入力側の表記方法 |
| outputNotation | Notation | Flat | 出力側の表記方法 |

## InstrumentKey

| Enum | 管 | 楽器の例 |
|---|---|---|
| C | C管 | ピアノ、フルート |
| DFlat | D♭管 | |
| D | D管 | |
| EFlat | E♭管 | アルトサックス |
| E | E管 | |
| F | F管 | ホルン |
| GFlat | G♭管 | |
| G | G管 | |
| AFlat | A♭管 | |
| A | A管 | |
| BFlat | B♭管 | テナーサックス、トランペット |
| B | B管 | |

## Limitations

- オクターブの違いは考慮しません。
- 楽器ごとの演奏可能音域は考慮しません。
- 楽曲の調や調号に基づく音名の自動判定は行いません。
- 入力文字列はUTF-8を前提とします。
- 音名に該当しない文字はそのまま維持します。
- 日本語の文章中に音名と一致する文字が含まれる場合も変換対象になります。
- 異名同音の正規化により、往復変換後の文字列が元の表記と異なる場合があります。

## Testing

PHPUnitを使用しています。

```bash
composer test
```

または、

```bash
vendor/bin/phpunit
```

## License

This project is licensed under the [MIT License](LICENSE).

Copyright (c) 2026 negla64

