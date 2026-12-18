<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\Send\Domains;

use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachHttpInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Send\Domains\ApiSendDomain;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Send\Domains\ApiSendDomainInterface;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Send\Request\SendRequestInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class ApiSendDomainTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('SendDomain')]
    #[Group('execute')]
    public function 処理を正しく実行できる(): void
    {
        $responseBody = [
            'responseCode'    => 0,
            'responseMessage' => 'Success',
            'phoneNumber'     => '+819012345678',
            'smsMessage'      => 'test',
        ];
        $response = new Response(
            new Psr7Response(
                200,
                ['Content-Type' => 'application/json'],
                json_encode($responseBody),
            ),
        );

        $params = [
            'token'       => 'abcdefghijklmnopqrstuvwxyz012345',
            'smsCode'     => '123456',
            'clientId'    => '98765',
            'message'     => 'test',
            'phoneNumber' => '09012345678',
        ];

        // 仕様どおり POST（application/x-www-form-urlencoded）で送信される
        $zettaiReachHttpMock = $this->createMock(ZettaiReachHttpInterface::class);
        $zettaiReachHttpMock->expects($this->once())
            ->method('postForm')
            ->with('https://sms-api.aossms.com/p5/api/mt.json', $params)
            ->willReturn($response);
        $zettaiReachHttpMock->expects($this->never())
            ->method('get');
        $this->instance(ZettaiReachHttpInterface::class, $zettaiReachHttpMock);

        $sendRequestMock = $this->createMock(SendRequestInterface::class);
        $sendRequestMock->expects($this->once())
            ->method('toArray')
            ->willReturn($params);

        /** @var ApiSendDomain */
        $apiSendDomain = app()->make(ApiSendDomainInterface::class);
        $result = $apiSendDomain->execute($sendRequestMock);

        $this->assertSame($responseBody, $result);
    }
}
