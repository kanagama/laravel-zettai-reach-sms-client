<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\CheckReservation\Domains;

use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachHttpInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CheckReservation\Domains\ApiCheckReservationDomain;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CheckReservation\Domains\ApiCheckReservationDomainInterface;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CheckReservation\Request\CheckReservationRequestInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class ApiCheckReservationDomainTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('CheckReservationDomain')]
    #[Group('execute')]
    public function 処理を正しく実行できる(): void
    {
        $responseBody = [
            'responseCode'    => 0,
            'responseMessage' => 'Success.',
            'count'           => 1,
            'status'          => [
                [
                    'scheduleTime' => '2025-12-31 15:30',
                    'phoneNumber'  => '+819012345678',
                    'message'      => 'example message',
                    'smsCode'      => 123456,
                    'clientTag'    => '12345678',
                ],
            ],
        ];
        $response = new Response(
            new Psr7Response(
                200,
                ['Content-Type' => 'application/json'],
                json_encode($responseBody),
            ),
        );

        $params = [
            'token'     => 'abcdefghijklmnopqrstuvwxyz012345',
            'smsCode'   => '123456',
            'clientId'  => '98765',
            'clientTag' => '12345678',
        ];

        $zettaiReachHttpMock = $this->createMock(ZettaiReachHttpInterface::class);
        $zettaiReachHttpMock->expects($this->once())
            ->method('get')
            ->with('https://sms-api.aossms.com/p5/api/checkreservation.json', $params)
            ->willReturn($response);
        $zettaiReachHttpMock->expects($this->never())
            ->method('postForm');
        $this->instance(ZettaiReachHttpInterface::class, $zettaiReachHttpMock);

        $checkReservationRequestMock = $this->createMock(CheckReservationRequestInterface::class);
        $checkReservationRequestMock->expects($this->once())
            ->method('toArray')
            ->willReturn($params);

        /** @var ApiCheckReservationDomain */
        $apiCheckReservationDomain = app()->make(ApiCheckReservationDomainInterface::class);
        $result = $apiCheckReservationDomain->execute($checkReservationRequestMock);

        $this->assertSame($responseBody, $result);
    }
}
