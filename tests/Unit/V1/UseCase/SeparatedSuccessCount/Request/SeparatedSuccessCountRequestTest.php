<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\SeparatedSuccessCount\Request;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Config;
use InvalidArgumentException;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\SeparatedSuccessCount\Request\SeparatedSuccessCountRequest;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class SeparatedSuccessCountRequestTest extends TestCase
{
    /**
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();

        CarbonImmutable::setTestNow(
            CarbonImmutable::create(2025, 12, 25, 12, 0, 0)
        );

        Config::set('zettai-reach-sms.token', 'abcdefghijklmnopqrstuvwxyz012345');
        Config::set('zettai-reach-sms.client_id', '98765');
        Config::set('zettai-reach-sms.sms_code', '123456');
    }

    #[Test]
    #[Group('unit')]
    #[Group('SeparatedSuccessCountRequest')]
    #[Group('toAll')]
    public function toAllが正しく配列を返す(): void
    {
        $separatedSuccessCountRequest = new SeparatedSuccessCountRequest(
            month: '202512',
        );

        $this->assertSame([
            'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId' => '98765',
            'month'    => '202512',
        ], $separatedSuccessCountRequest->toAll());
    }

    #[Test]
    #[Group('unit')]
    #[Group('SeparatedSuccessCountRequest')]
    #[Group('toArray')]
    public function toArrayが正しく配列を返す(): void
    {
        $separatedSuccessCountRequest = new SeparatedSuccessCountRequest(
            month: '202512',
        );

        $this->assertSame([
            'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId' => '98765',
            'month'    => '202512',
        ], $separatedSuccessCountRequest->toArray());
    }

    #[Test]
    #[Group('unit')]
    #[Group('SeparatedSuccessCountRequest')]
    public function monthがyyyyMM形式でない場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new SeparatedSuccessCountRequest(
            month: '20251201',
        );
    }

    #[Test]
    #[Group('unit')]
    #[Group('SeparatedSuccessCountRequest')]
    #[Group('toArray')]
    public function clientIdにallを指定できる(): void
    {
        $separatedSuccessCountRequest = new SeparatedSuccessCountRequest(
            month: '202512',
            clientId: 'all',
        );

        $this->assertSame([
            'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId' => 'all',
            'month'    => '202512',
        ], $separatedSuccessCountRequest->toArray());
    }

    #[Test]
    #[Group('unit')]
    #[Group('SeparatedSuccessCountRequest')]
    #[Group('toArray')]
    public function clientIdを指定した場合は設定ファイルの値より優先される(): void
    {
        $separatedSuccessCountRequest = new SeparatedSuccessCountRequest(
            month: '202512',
            clientId: '12345',
        );

        $this->assertSame([
            'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId' => '12345',
            'month'    => '202512',
        ], $separatedSuccessCountRequest->toArray());
    }

    #[Test]
    #[Group('unit')]
    #[Group('SeparatedSuccessCountRequest')]
    public function 設定ファイルにclientIdがなくてもclientIdを指定すれば生成できる(): void
    {
        // 代理店参照者は契約クライアント ID を設定せずに all で取得できる
        Config::set('zettai-reach-sms.client_id', null);

        $separatedSuccessCountRequest = new SeparatedSuccessCountRequest(
            month: '202512',
            clientId: 'all',
        );

        $this->assertSame('all', $separatedSuccessCountRequest->toArray()['clientId']);
    }

    #[Test]
    #[Group('unit')]
    #[Group('SeparatedSuccessCountRequest')]
    public function clientIdが半角数字とall以外の場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new SeparatedSuccessCountRequest(
            month: '202512',
            clientId: 'ALL',
        );
    }
}
