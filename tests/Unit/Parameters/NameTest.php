<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\Parameters;

use InvalidArgumentException;
use Kanagama\ZettaiReachSmsClient\Parameters\Name;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class NameTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('Name')]
    #[Group('value')]
    public function valueメソッドが正しく動作する(): void
    {
        $name = Name::create('キャンペーン用URL');

        $this->assertSame('キャンペーン用URL', $name->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('Name')]
    public function 文字数が256の場合はオブジェクト化出来る(): void
    {
        // 全角/半角問わず文字数でカウントする
        $value = str_repeat('あ', 256);
        $name = Name::create($value);

        $this->assertSame($value, $name->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('Name')]
    public function 文字数が256を超える場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Name::create(str_repeat('a', 257));
    }
}
