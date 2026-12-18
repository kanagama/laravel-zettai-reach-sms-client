<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Parameters;

use InvalidArgumentException;

/**
 * 予約確認・一括キャンセル用の任意識別文字列
 */
final class GroupTag implements ValueObjectInterface
{
    /**
     * @param string $value
     */
    private function __construct(
        private readonly string $value
    ) {
        // 1文字から200文字まで（全角/半角問わず文字数でカウント）
        // 制御文字（改行・タブ等）と不正な UTF-8 は許可しない（D 修飾子で末尾の改行も許可しない）
        if (!preg_match('/^[^\p{Cc}]{1,200}$/uD', $this->value)) {
            throw new InvalidArgumentException('groupTagは制御文字を含まない1文字から200文字の文字列である必要があります。');
        }
    }

    /**
     * @test
     * @return string
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * @param  string  $value
     * @return self
     */
    public static function create(string $value): self
    {
        return new self($value);
    }
}
