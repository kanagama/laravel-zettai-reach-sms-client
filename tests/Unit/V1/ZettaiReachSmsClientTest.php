<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\V1;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Config;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CancelReservation\Domains\CancelReservationDomainInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CancelReservationAll\Domains\CancelReservationAllDomainInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CheckReservation\Domains\CheckReservationDomainInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\NumberCleaning\Domains\NumberCleaningDomainInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Send\Domains\SendDomainInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\SeparatedSuccessCount\Domains\SeparatedSuccessCountDomainInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\ShortenUrl\Domains\ShortenUrlDomainInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Status\Domains\StatusDomainInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Template\Domains\TemplateDomainInterface;
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClient;
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClientInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class ZettaiReachSmsClientTest extends TestCase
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
    #[Group('ZettaiReachSmsClient')]
    #[DataProvider('methodProvider')]
    public function 各APIに仕様どおりのパラメータが渡される(
        string $method,
        array $arguments,
        string $domainInterface,
        array $expectedParams,
    ): void {
        $expectedResponse = [
            'responseCode'    => 0,
            'responseMessage' => 'Success.',
        ];

        $domainMock = $this->createMock($domainInterface);
        $domainMock->expects($this->once())
            ->method('execute')
            ->with($this->callback(function (object $request) use ($expectedParams): bool {
                $this->assertSame($expectedParams, $request->toArray());

                return true;
            }))
            ->willReturn($expectedResponse);
        $this->instance($domainInterface, $domainMock);

        /** @var ZettaiReachSmsClient */
        $client = app()->make(ZettaiReachSmsClientInterface::class);

        $response = $client->{$method}(...$arguments);

        $this->assertSame($expectedResponse, $response);
    }

    /**
     * @return array
     */
    public static function methodProvider(): array
    {
        return [
            'CommonMT 送信' => [
                'method'          => 'send',
                'arguments'       => [
                    'phoneNumber'  => '09012345678',
                    'message'      => 'test',
                    'carrierId'    => '101',
                    'clientTag'    => 'tag1',
                    'scheduleTime' => '2025-12-31 15:30',
                    'groupTag'     => 'group1',
                ],
                'domainInterface' => SendDomainInterface::class,
                'expectedParams'  => [
                    'token'        => 'abcdefghijklmnopqrstuvwxyz012345',
                    'smsCode'      => '123456',
                    'clientId'     => '98765',
                    'message'      => 'test',
                    'phoneNumber'  => '09012345678',
                    'clientTag'    => 'tag1',
                    'carrierId'    => '101',
                    'scheduleTime' => '2025-12-31 15:30',
                    'groupTag'     => 'group1',
                ],
            ],
            'CommonMT 予約送信確認' => [
                'method'          => 'checkReservation',
                'arguments'       => [
                    'scheduleDate' => '20251231',
                    'groupTag'     => 'group1',
                ],
                'domainInterface' => CheckReservationDomainInterface::class,
                'expectedParams'  => [
                    'token'        => 'abcdefghijklmnopqrstuvwxyz012345',
                    'smsCode'      => '123456',
                    'clientId'     => '98765',
                    'scheduleDate' => '20251231',
                    'groupTag'     => 'group1',
                ],
            ],
            'CommonMT 予約送信キャンセル' => [
                'method'          => 'cancelReservation',
                'arguments'       => [
                    'clientTag' => 'tag1',
                ],
                'domainInterface' => CancelReservationDomainInterface::class,
                'expectedParams'  => [
                    'token'     => 'abcdefghijklmnopqrstuvwxyz012345',
                    'clientId'  => '98765',
                    'clientTag' => 'tag1',
                ],
            ],
            'CommonMT 予約送信一括キャンセル' => [
                'method'          => 'cancelReservationAll',
                'arguments'       => [
                    'startDate' => '20251201',
                    'endDate'   => '20251231',
                    'groupTag'  => 'group1',
                ],
                'domainInterface' => CancelReservationAllDomainInterface::class,
                'expectedParams'  => [
                    'token'     => 'abcdefghijklmnopqrstuvwxyz012345',
                    'clientId'  => '98765',
                    'startDate' => '20251201',
                    'endDate'   => '20251231',
                    'groupTag'  => 'group1',
                ],
            ],
            'CommonMT 予約送信一括キャンセル（全件）' => [
                'method'          => 'cancelReservationAll',
                'arguments'       => [],
                'domainInterface' => CancelReservationAllDomainInterface::class,
                'expectedParams'  => [
                    'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
                    'clientId' => '98765',
                ],
            ],
            'CommonMT ステータス取得（clientTag）' => [
                'method'          => 'status',
                'arguments'       => [
                    'clientTag' => 'tag1',
                ],
                'domainInterface' => StatusDomainInterface::class,
                'expectedParams'  => [
                    'token'     => 'abcdefghijklmnopqrstuvwxyz012345',
                    'clientId'  => '98765',
                    'clientTag' => 'tag1',
                ],
            ],
            'CommonMT ステータス取得（date）' => [
                'method'          => 'status',
                'arguments'       => [
                    'date' => '20251225',
                ],
                'domainInterface' => StatusDomainInterface::class,
                'expectedParams'  => [
                    'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
                    'clientId' => '98765',
                    'date'     => '20251225',
                ],
            ],
            'ショート URL 登録' => [
                'method'          => 'shortenUrl',
                'arguments'       => [
                    'longUrl' => 'https://example.com/very/long/url/path',
                    'domain'  => 'short.example.com',
                    'name'    => 'example',
                ],
                'domainInterface' => ShortenUrlDomainInterface::class,
                'expectedParams'  => [
                    'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
                    'clientId' => '98765',
                    'name'     => 'example',
                    'longUrl'  => 'https://example.com/very/long/url/path',
                    'domain'   => 'short.example.com',
                ],
            ],
            '登録済み定型文取得' => [
                'method'          => 'template',
                'arguments'       => [],
                'domainInterface' => TemplateDomainInterface::class,
                'expectedParams'  => [
                    'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
                    'clientId' => '98765',
                ],
            ],
            '電話番号クリーニング' => [
                'method'          => 'numberCleaning',
                'arguments'       => [
                    'phoneNumber'   => '09012345678',
                    'referenceDate' => '20251201',
                ],
                'domainInterface' => NumberCleaningDomainInterface::class,
                'expectedParams'  => [
                    'token'         => 'abcdefghijklmnopqrstuvwxyz012345',
                    'clientId'      => '98765',
                    'phoneNumber'   => '09012345678',
                    'referenceDate' => '20251201',
                ],
            ],
            '通数集計' => [
                'method'          => 'separatedSuccessCount',
                'arguments'       => [
                    'month' => '202512',
                ],
                'domainInterface' => SeparatedSuccessCountDomainInterface::class,
                'expectedParams'  => [
                    'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
                    'clientId' => '98765',
                    'month'    => '202512',
                ],
            ],
            '通数集計（全クライアント）' => [
                'method'          => 'separatedSuccessCount',
                'arguments'       => [
                    'month'    => '202512',
                    'clientId' => 'all',
                ],
                'domainInterface' => SeparatedSuccessCountDomainInterface::class,
                'expectedParams'  => [
                    'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
                    'clientId' => 'all',
                    'month'    => '202512',
                ],
            ],
        ];
    }

    #[Test]
    #[Group('unit')]
    #[Group('ZettaiReachSmsClient')]
    #[Group('send')]
    public function SMS送信処理が正常終了する(): void
    {
        $sendDomainMock = $this->createMock(SendDomainInterface::class);
        $sendDomainMock->expects($this->once())
            ->method('execute')
            ->willReturn([
                'responseCode'    => 0,
                'responseMessage' => 'Success.',
                'phoneNumber'     => '09012345678',
                'smsMessage'      => 'example message'
            ]);
        $this->instance(SendDomainInterface::class, $sendDomainMock);

        /** @var ZettaiReachSmsClient */
        $http = app()->make(ZettaiReachSmsClientInterface::class);

        $response = $http->send(
            phoneNumber: '09012345678',
            message: 'ユニットテストメッセージ',
        );

        $this->assertSame([
            'responseCode'    => 0,
            'responseMessage' => 'Success.',
            'phoneNumber'     => '09012345678',
            'smsMessage'      => 'example message'
        ], $response);
    }

    #[Test]
    #[Group('unit')]
    #[Group('ZettaiReachSmsClient')]
    #[Group('send')]
    public function 静的呼び出しでもSMS送信処理が正常終了する(): void
    {
        $sendDomainMock = $this->createMock(SendDomainInterface::class);
        $sendDomainMock->expects($this->once())
            ->method('execute')
            ->willReturn([
                'responseCode'    => 0,
                'responseMessage' => 'Success.',
                'phoneNumber'     => '09012345678',
                'smsMessage'      => 'example message'
            ]);
        $this->instance(SendDomainInterface::class, $sendDomainMock);

        $response = ZettaiReachSmsClient::send(
            phoneNumber: '09012345678',
            message: 'ユニットテストメッセージ',
        );

        $this->assertSame([
            'responseCode'    => 0,
            'responseMessage' => 'Success.',
            'phoneNumber'     => '09012345678',
            'smsMessage'      => 'example message'
        ], $response);
    }
}
