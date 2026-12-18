<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\Parameters;

use InvalidArgumentException;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\Parameters\CarrierId;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use ReflectionClass;

final class CarrierIdTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[Group('value')]
    #[DataProvider('objectProvider')]
    public function オブジェクト化出来る(
        string $value,
    ): void {
        $objectCarrierId = CarrierId::create($value);

        $this->assertSame($value, $objectCarrierId->value());
    }

    /**
     * @return array
     */
    public static function objectProvider(): array
    {
        return [
            'au' => [
                'value' => CarrierId::getAu(),
            ],
            'ドコモ' => [
                'value' => CarrierId::getDocomo(),
            ],
            'ソフトバンク' => [
                'value' => CarrierId::getSoftbank(),
            ],
            '楽天' => [
                'value' => CarrierId::getRakuten(),
            ],
        ];
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[DataProvider('invalidProvider')]
    public function 仕様のキャリアID以外は例外を投げる(
        string $value,
    ): void {
        $this->expectException(InvalidArgumentException::class);

        CarrierId::create($value);
    }

    /**
     * @return array
     */
    public static function invalidProvider(): array
    {
        return [
            '存在しないキャリアID' => [
                'value' => '102',
            ],
            '判別不可（999）' => [
                'value' => '999',
            ],
            '数字の後ろに文字列' => [
                'value' => '101abc',
            ],
            '先頭ゼロ' => [
                'value' => '0101',
            ],
            '前後の空白' => [
                'value' => ' 101 ',
            ],
            '空文字' => [
                'value' => '',
            ],
        ];
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[Group('getAu')]
    public function auの値を取得できる(): void
    {
        $this->assertSame('101', CarrierId::getAu());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[Group('getDocomo')]
    public function docomoの値を取得できる(): void
    {
        $this->assertSame('103', CarrierId::getDocomo());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[Group('getSoftbank')]
    public function softbankの値を取得できる(): void
    {
        $this->assertSame('105', CarrierId::getSoftbank());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[Group('getRakuten')]
    public function 楽天の値を取得できる(): void
    {
        $this->assertSame('106', CarrierId::getRakuten());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[Group('toArray')]
    public function 配列の要素数と定数の数が一致する(): void
    {
        // 定数の数を取得する
        $reflection = new ReflectionClass(CarrierId::class);

        $this->assertSame(
            count($reflection->getConstants()),
            count(CarrierId::toArray()),
        );
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[Group('toArray')]
    public function toArrayの内容が正しい(): void
    {
        $this->assertSame([
            CarrierId::getAu()       => 'au',
            CarrierId::getDocomo()   => 'ドコモ',
            CarrierId::getSoftbank() => 'ソフトバンク',
            CarrierId::getRakuten()  => '楽天',
        ], CarrierId::toArray());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[Group('createAu')]
    public function auオブジェクトを生成できる(): void
    {
        $carrierId = CarrierId::createAu();

        $this->assertSame('101', $carrierId->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[Group('createDocomo')]
    public function docomoオブジェクトを生成できる(): void
    {
        $carrierId = CarrierId::createDocomo();

        $this->assertSame('103', $carrierId->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[Group('createSoftbank')]
    public function softbankオブジェクトを生成できる(): void
    {
        $carrierId = CarrierId::createSoftbank();

        $this->assertSame('105', $carrierId->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('CarrierId')]
    #[Group('createRakuten')]
    public function rakutenオブジェクトを生成できる(): void
    {
        $carrierId = CarrierId::createRakuten();

        $this->assertSame('106', $carrierId->value());
    }
}
