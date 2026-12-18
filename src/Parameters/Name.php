<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Parameters;

use InvalidArgumentException;

/**
 * 生成されるショート URL の識別名
 */
final class Name implements ValueObjectInterface
{
    /**
     * @param string $value
     */
    private function __construct(
        private readonly string $value,
    ) {
        // 256文字以下である
        if (mb_strlen($this->value, 'UTF-8') > 256) {
            throw new InvalidArgumentException('nameは256文字以下である必要があります。');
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
