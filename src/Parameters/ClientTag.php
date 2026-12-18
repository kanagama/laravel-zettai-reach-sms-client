<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Parameters;

use InvalidArgumentException;

/**
 * 送信ステータス確認用の任意の識別文字列
 */
final class ClientTag implements ValueObjectInterface
{
    /**
     * 最大文字数
     *
     * @var int
     */
    private const MAX_LENGTH = 200;

    /**
     * ステータス取得時の最大文字数
     *
     * @var int
     */
    private const STATUS_MAX_LENGTH = 203;

    /**
     * @param string $value
     * @param int $maxLength
     */
    private function __construct(
        private readonly string $value,
        int $maxLength,
    ) {
        // 1文字から最大文字数まで（全角/半角問わず文字数でカウント）
        // 制御文字（改行・タブ等）と不正な UTF-8 は許可しない（D 修飾子で末尾の改行も許可しない）
        if (!preg_match('/^[^\p{Cc}]{1,' . $maxLength . '}$/uD', $this->value)) {
            throw new InvalidArgumentException("clientTagは制御文字を含まない1文字から{$maxLength}文字の文字列である必要があります。");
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
        return new self($value, self::MAX_LENGTH);
    }

    /**
     * ステータス取得用のオブジェクトを生成する
     * ステータス取得 API の clientTag は最大203文字まで指定できる
     *
     * @param  string  $value
     * @return self
     */
    public static function createForStatus(string $value): self
    {
        return new self($value, self::STATUS_MAX_LENGTH);
    }
}
