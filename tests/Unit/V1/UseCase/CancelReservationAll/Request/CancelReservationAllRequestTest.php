<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\CancelReservationAll\Request;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Config;
use InvalidArgumentException;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CancelReservationAll\Request\CancelReservationAllRequest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class CancelReservationAllRequestTest extends TestCase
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
    #[Group('CancelReservationAllRequest')]
    #[Group('toAll')]
    public function toAllが正しく配列を返す(): void
    {
        $cancelReservationAllRequest = new CancelReservationAllRequest(
            startDate: '20251201',
            endDate: '20251231',
            groupTag: 'group1',
        );

        $this->assertSame([
            'token'     => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId'  => '98765',
            'startDate' => '20251201',
            'endDate'   => '20251231',
            'groupTag'  => 'group1',
        ], $cancelReservationAllRequest->toAll());
    }

    #[Test]
    #[Group('unit')]
    #[Group('CancelReservationAllRequest')]
    #[Group('toArray')]
    public function toArrayは指定した項目のみ返す(): void
    {
        $cancelReservationAllRequest = new CancelReservationAllRequest(
            groupTag: 'group1',
        );

        $this->assertSame([
            'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId' => '98765',
            'groupTag' => 'group1',
        ], $cancelReservationAllRequest->toArray());
    }

    #[Test]
    #[Group('unit')]
    #[Group('CancelReservationAllRequest')]
    #[Group('toArray')]
    public function すべて未指定の場合はtokenとclientIdのみ返す(): void
    {
        $cancelReservationAllRequest = new CancelReservationAllRequest();

        $this->assertSame([
            'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId' => '98765',
        ], $cancelReservationAllRequest->toArray());
    }

    #[Test]
    #[Group('unit')]
    #[Group('CancelReservationAllRequest')]
    #[DataProvider('emptyStringProvider')]
    public function 空文字を指定した場合は未指定扱いにせず例外を投げる(
        array $arguments,
    ): void {
        $this->expectException(InvalidArgumentException::class);

        new CancelReservationAllRequest(...$arguments);
    }

    /**
     * @return array
     */
    public static function emptyStringProvider(): array
    {
        return [
            'startDate' => [
                'arguments' => ['startDate' => ''],
            ],
            'endDate' => [
                'arguments' => ['endDate' => ''],
            ],
            'groupTag' => [
                'arguments' => ['groupTag' => ''],
            ],
        ];
    }
}
