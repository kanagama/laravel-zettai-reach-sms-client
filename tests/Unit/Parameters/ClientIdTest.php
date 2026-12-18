<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\Parameters;

use Illuminate\Support\Facades\Config;
use InvalidArgumentException;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\Parameters\ClientId;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class ClientIdTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientId')]
    public function クライアントIDを取得出来ない(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Config::set('zettai-reach-sms.client_id', null);

        ClientId::create();
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientId')]
    public function クライアントIDが半角数字でない場合例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Config::set('zettai-reach-sms.client_id', 'abc123');

        ClientId::create();
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientId')]
    #[Group('value')]
    public function クライアントIDを取得出来る(): void
    {
        Config::set('zettai-reach-sms.client_id', '123456');

        $clientId = ClientId::create();

        $this->assertSame('123456', $clientId->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientId')]
    public function 設定値が数値型でもクライアントIDを取得出来る(): void
    {
        Config::set('zettai-reach-sms.client_id', 123456);

        $clientId = ClientId::create();

        $this->assertSame('123456', $clientId->value());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientId')]
    public function 設定値にallは指定できない(): void
    {
        // all は通数集計でのみ指定できる
        $this->expectException(InvalidArgumentException::class);

        Config::set('zettai-reach-sms.client_id', 'all');

        ClientId::create();
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientId')]
    #[Group('getAll')]
    public function allの値を取得できる(): void
    {
        $this->assertSame('all', ClientId::getAll());
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientId')]
    #[Group('createForSeparatedSuccessCount')]
    #[DataProvider('separatedSuccessCountProvider')]
    public function 通数集計用はクライアントIDまたはallを指定できる(
        string $value,
    ): void {
        $clientId = ClientId::createForSeparatedSuccessCount($value);

        $this->assertSame($value, $clientId->value());
    }

    /**
     * @return array
     */
    public static function separatedSuccessCountProvider(): array
    {
        return [
            'クライアントID' => [
                'value' => '12345',
            ],
            'all' => [
                'value' => 'all',
            ],
        ];
    }

    #[Test]
    #[Group('unit')]
    #[Group('parameters')]
    #[Group('ClientId')]
    #[Group('createForSeparatedSuccessCount')]
    #[DataProvider('invalidSeparatedSuccessCountProvider')]
    public function 通数集計用でもクライアントIDとall以外は例外を投げる(
        string $value,
    ): void {
        $this->expectException(InvalidArgumentException::class);

        ClientId::createForSeparatedSuccessCount($value);
    }

    /**
     * @return array
     */
    public static function invalidSeparatedSuccessCountProvider(): array
    {
        return [
            '大文字のALL' => [
                'value' => 'ALL',
            ],
            '英数字混在' => [
                'value' => '123ab',
            ],
            '空文字' => [
                'value' => '',
            ],
            '末尾に改行' => [
                'value' => "12345\n",
            ],
        ];
    }
}
