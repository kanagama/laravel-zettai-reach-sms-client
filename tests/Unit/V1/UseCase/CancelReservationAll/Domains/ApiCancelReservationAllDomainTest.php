<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\CancelReservationAll\Domains;

use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachHttpInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CancelReservationAll\Domains\ApiCancelReservationAllDomain;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CancelReservationAll\Domains\ApiCancelReservationAllDomainInterface;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CancelReservationAll\Request\CancelReservationAllRequestInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class ApiCancelReservationAllDomainTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('CancelReservationAllDomain')]
    #[Group('execute')]
    public function 処理を正しく実行できる(): void
    {
        $responseBody = [
            'responseCode'    => 0,
            'responseMessage' => 'Success.',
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
            'clientId'  => '98765',
            'startDate' => '20251201',
            'endDate'   => '20251231',
            'groupTag'  => 'group1',
        ];

        // 仕様どおり GET で送信される
        $zettaiReachHttpMock = $this->createMock(ZettaiReachHttpInterface::class);
        $zettaiReachHttpMock->expects($this->once())
            ->method('get')
            ->with('https://sms-api.aossms.com/p5/api/cancelreservationall.json', $params)
            ->willReturn($response);
        $zettaiReachHttpMock->expects($this->never())
            ->method('postForm');
        $this->instance(ZettaiReachHttpInterface::class, $zettaiReachHttpMock);

        $cancelReservationAllRequestMock = $this->createMock(CancelReservationAllRequestInterface::class);
        $cancelReservationAllRequestMock->expects($this->once())
            ->method('toArray')
            ->willReturn($params);

        /** @var ApiCancelReservationAllDomain */
        $apiCancelReservationAllDomain = app()->make(ApiCancelReservationAllDomainInterface::class);
        $result = $apiCancelReservationAllDomain->execute($cancelReservationAllRequestMock);

        $this->assertSame($responseBody, $result);
    }
}
