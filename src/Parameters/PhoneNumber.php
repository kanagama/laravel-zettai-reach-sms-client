<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Parameters;

use InvalidArgumentException;

/**
 * 送信先電話番号
 */
final class PhoneNumber implements ValueObjectInterface
{
    /**
     * @param string $value
     */
    private function __construct(
        private readonly string $value,
    ) {
        // 日本国内形式、国際電話番号形式のどちらかであることを確認（API 仕様のパターンに準拠。D 修飾子で末尾の改行も許可しない）
        if (!preg_match('/^(\+81|0)(([26789]0[1-9][0-9]{7}$)|(20[1-9][0-9]{10}$))/D', $this->value)) {
            throw new InvalidArgumentException('phoneNumberは日本国内形式(070xxxxxxxx/080xxxxxxxx/090xxxxxxxx)、国際電話番号形式のどちらかを指定する必要があります。');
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
     * 国際電話番号形式（+81 から始まる形式）の値を取得
     *
     * @test
     * @return string
     */
    public function internationalValue(): string
    {
        if (str_starts_with($this->value, '0')) {
            return '+81' . substr($this->value, 1);
        }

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
