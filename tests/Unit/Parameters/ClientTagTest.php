<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\Parameters;

use InvalidArgumentException;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\Parameters\ClientTag;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class ClientTagTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    public function 空の場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ClientTag::create('');
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    public function 文字数が200を超える場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ClientTag::create(str_repeat('a', 201));
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    public function 文字数が1の場合はオブジェクト化出来る(): void
    {
        $clientTag = ClientTag::create('a');

        $this->assertSame('a', $clientTag->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    public function 文字数が200の場合はオブジェクト化出来る(): void
    {
        $value = str_repeat('a', 200);
        $clientTag = ClientTag::create($value);

        $this->assertSame($value, $clientTag->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    public function 全角文字を含む場合もオブジェクト化出来る(): void
    {
        $clientTag = ClientTag::create('キャンペーン_001');

        $this->assertSame('キャンペーン_001', $clientTag->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    public function 全角文字で200文字の場合はオブジェクト化出来る(): void
    {
        // 全角/半角問わず文字数でカウントする
        $value = str_repeat('あ', 200);
        $clientTag = ClientTag::create($value);

        $this->assertSame($value, $clientTag->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    public function 全角文字で200文字を超える場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ClientTag::create(str_repeat('あ', 201));
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    public function タブを含む場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ClientTag::create("abc\tdef");
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    public function 不正なUTF8の場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ClientTag::create("\xff\xfe");
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    public function 末尾に改行を含む場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ClientTag::create("abc\n");
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    #[Group('createForStatus')]
    public function ステータス取得用は文字数が203の場合はオブジェクト化出来る(): void
    {
        $value = str_repeat('a', 203);
        $clientTag = ClientTag::createForStatus($value);

        $this->assertSame($value, $clientTag->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    #[Group('createForStatus')]
    public function ステータス取得用は文字数が203を超える場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ClientTag::createForStatus(str_repeat('a', 204));
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientTag')]
    #[Group('createForStatus')]
    public function ステータス取得用も空の場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ClientTag::createForStatus('');
    }
}
