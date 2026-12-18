<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\CheckReservation\Request;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Config;
use InvalidArgumentException;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CheckReservation\Request\CheckReservationRequest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class CheckReservationRequestTest extends TestCase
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
    #[Group('CheckReservationRequest')]
    #[Group('toAll')]
    public function toAllが正しく配列を返す(): void
    {
        $checkReservationRequest = new CheckReservationRequest(
            clientTag: '12345678',
            scheduleTime: '2025-12-31 15:30',
            scheduleDate: '20251231',
            groupTag: 'group1'
        );

        $this->assertSame([
            'token'        => 'abcdefghijklmnopqrstuvwxyz012345',
            'smsCode'      => '123456',
            'clientId'     => '98765',
            'clientTag'    => '12345678',
            'scheduleTime' => '2025-12-31 15:30',
            'scheduleDate' => '20251231',
            'groupTag'     => 'group1',
        ], $checkReservationRequest->toAll());
    }

    #[Test]
    #[Group('unit')]
    #[Group('CheckReservationRequest')]
    #[Group('toArray')]
    public function toArrayが正しく配列を返す(): void
    {
        $checkReservationRequest = new CheckReservationRequest(
            clientTag: '12345678',
        );

        $this->assertSame([
            'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
            'smsCode'  => '123456',
            'clientId' => '98765',
            'clientTag' => '12345678',
        ], $checkReservationRequest->toArray());
    }

    #[Test]
    #[Group('unit')]
    #[Group('CheckReservationRequest')]
    #[Group('toArray')]
    public function scheduleDateとgroupTagの組み合わせで配列を返す(): void
    {
        $checkReservationRequest = new CheckReservationRequest(
            scheduleDate: '20251231',
            groupTag: 'group1',
        );

        $this->assertSame([
            'token'        => 'abcdefghijklmnopqrstuvwxyz012345',
            'smsCode'      => '123456',
            'clientId'     => '98765',
            'scheduleDate' => '20251231',
            'groupTag'     => 'group1',
        ], $checkReservationRequest->toArray());
    }

    #[Test]
    #[Group('unit')]
    #[Group('CheckReservationRequest')]
    #[DataProvider('missingRequiredProvider')]
    public function clientTag_scheduleTime_scheduleDateのいずれも指定しない場合は例外を投げる(
        array $arguments,
    ): void {
        $this->expectException(InvalidArgumentException::class);

        new CheckReservationRequest(...$arguments);
    }

    /**
     * @return array
     */
    public static function missingRequiredProvider(): array
    {
        return [
            '未指定' => [
                'arguments' => [],
            ],
            'groupTagのみ' => [
                'arguments' => ['groupTag' => 'group1'],
            ],
        ];
    }
}
