<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\Status\Domains;

use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachHttpInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Status\Domains\ApiStatusDomain;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Status\Domains\ApiStatusDomainInterface;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Status\Request\StatusRequestInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class ApiStatusDomainTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('StatusDomain')]
    #[Group('execute')]
    public function 処理を正しく実行できる(): void
    {
        $responseBody = [
            'responseCode'    => 0,
            'responseMessage' => 'Success.',
            'status'          => [
                [
                    'dateTime'              => '20251225 123030123',
                    'phoneNumber'           => '+819012345678',
                    'message'               => 'example message',
                    'smsCode'               => 123456,
                    'carrierId'             => '101',
                    'carrierName'           => 'AU',
                    'statusId'              => 2,
                    'clientTag'             => '12345678',
                    'detailedStatusId'      => '2',
                    'separatedSuccessCount' => 1,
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
            'clientId'  => '98765',
            'clientTag' => '12345678',
        ];

        $zettaiReachHttpMock = $this->createMock(ZettaiReachHttpInterface::class);
        $zettaiReachHttpMock->expects($this->once())
            ->method('get')
            ->with('https://sms-api.aossms.com/p5/api/status.json', $params)
            ->willReturn($response);
        $zettaiReachHttpMock->expects($this->never())
            ->method('postForm');
        $this->instance(ZettaiReachHttpInterface::class, $zettaiReachHttpMock);

        $statusRequestMock = $this->createMock(StatusRequestInterface::class);
        $statusRequestMock->expects($this->once())
            ->method('toArray')
            ->willReturn($params);

        /** @var ApiStatusDomain */
        $apiStatusDomain = app()->make(ApiStatusDomainInterface::class);
        $result = $apiStatusDomain->execute($statusRequestMock);

        $this->assertSame($responseBody, $result);
    }
}
