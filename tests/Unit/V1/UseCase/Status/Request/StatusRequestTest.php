<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\Status\Request;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Config;
use InvalidArgumentException;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Status\Request\StatusRequest;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class StatusRequestTest extends TestCase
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
    #[Group('StatusRequest')]
    #[Group('toAll')]
    public function toAllが正しく配列を返す(): void
    {
        $statusRequest = new StatusRequest(
            clientTag: '12345678',
            date: '20251225',
        );

        $this->assertSame([
            'token'     => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId'  => '98765',
            'date'      => '20251225',
            'clientTag' => '12345678',
        ], $statusRequest->toAll());
    }

    #[Test]
    #[Group('unit')]
    #[Group('StatusRequest')]
    #[Group('toArray')]
    public function clientTagのみ指定した場合のtoArrayが正しく配列を返す(): void
    {
        $statusRequest = new StatusRequest(
            clientTag: '12345678',
        );

        $this->assertSame([
            'token'     => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId'  => '98765',
            'clientTag' => '12345678',
        ], $statusRequest->toArray());
    }

    #[Test]
    #[Group('unit')]
    #[Group('StatusRequest')]
    #[Group('toArray')]
    public function dateのみ指定した場合のtoArrayが正しく配列を返す(): void
    {
        $statusRequest = new StatusRequest(
            date: '20251225',
        );

        $this->assertSame([
            'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId' => '98765',
            'date'     => '20251225',
        ], $statusRequest->toArray());
    }

    #[Test]
    #[Group('unit')]
    #[Group('StatusRequest')]
    public function clientTagとdateのどちらも指定しない場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new StatusRequest();
    }

    #[Test]
    #[Group('unit')]
    #[Group('StatusRequest')]
    public function clientTagは203文字まで指定できる(): void
    {
        $clientTag = str_repeat('a', 203);

        $statusRequest = new StatusRequest(
            clientTag: $clientTag,
        );

        $this->assertSame($clientTag, $statusRequest->toArray()['clientTag']);
    }

    #[Test]
    #[Group('unit')]
    #[Group('StatusRequest')]
    public function clientTagが203文字を超える場合は例外を投げる(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new StatusRequest(
            clientTag: str_repeat('a', 204),
        );
    }
}
