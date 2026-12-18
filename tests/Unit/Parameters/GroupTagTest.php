<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\Parameters;

use Kanagama\ZettaiReachSmsClient\Parameters\GroupTag;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use InvalidArgumentException;

final class GroupTagTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('GroupTag')]
    public function 正しい形式の場合、例外が発生しない(): void
    {
        $this->expectNotToPerformAssertions();

        GroupTag::create('ValidTag123!@#');
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('GroupTag')]
    #[Group('error')]
    public function 不正な形式の場合、例外が発生する(): void
    {
        $this->expectException(InvalidArgumentException::class);

        GroupTag::create("InvalidTag\n");
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('GroupTag')]
    #[Group('value')]
    public function valueメソッドが正しく動作する(): void
    {
        $groupTag = GroupTag::create('TestTag');

        $this->assertSame('TestTag', $groupTag->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('GroupTag')]
    public function 文字数が200を超える場合、例外が発生する(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $longTag = str_repeat('a', 201);
        GroupTag::create($longTag);
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('GroupTag')]
    public function 空文字の場合、例外が発生する(): void
    {
        $this->expectException(InvalidArgumentException::class);

        GroupTag::create('');
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('GroupTag')]
    public function 全角文字を含む場合もオブジェクト化出来る(): void
    {
        $groupTag = GroupTag::create('キャンペーン2025');

        $this->assertSame('キャンペーン2025', $groupTag->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('GroupTag')]
    public function 全角文字で200文字の場合、例外が発生しない(): void
    {
        // 全角/半角問わず文字数でカウントする
        $value = str_repeat('あ', 200);
        $groupTag = GroupTag::create($value);

        $this->assertSame($value, $groupTag->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('GroupTag')]
    public function 全角文字で200文字を超える場合、例外が発生する(): void
    {
        $this->expectException(InvalidArgumentException::class);

        GroupTag::create(str_repeat('あ', 201));
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('GroupTag')]
    public function タブを含む場合、例外が発生する(): void
    {
        $this->expectException(InvalidArgumentException::class);

        GroupTag::create("Invalid\tTag");
    }
}
