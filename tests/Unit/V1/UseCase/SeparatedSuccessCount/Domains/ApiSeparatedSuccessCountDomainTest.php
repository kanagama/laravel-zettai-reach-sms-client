<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\SeparatedSuccessCount\Domains;

use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachHttpInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\SeparatedSuccessCount\Domains\ApiSeparatedSuccessCountDomain;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\SeparatedSuccessCount\Domains\ApiSeparatedSuccessCountDomainInterface;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\SeparatedSuccessCount\Request\SeparatedSuccessCountRequestInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class ApiSeparatedSuccessCountDomainTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('SeparatedSuccessCountDomain')]
    #[Group('execute')]
    public function 処理を正しく実行できる(): void
    {
        // キャリア ID ごとの通数（0 通のキャリアは表示されない）
        $responseBody = [
            'responseCode'          => 0,
            'responseMessage'       => 'Success.',
            'separatedSuccessCount' => [
                [
                    '101'      => 30,
                    '103'      => 25,
                    '105'      => 25,
                    'clientId' => 98765,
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
            'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId' => '98765',
            'month'    => '202512',
        ];

        $zettaiReachHttpMock = $this->createMock(ZettaiReachHttpInterface::class);
        $zettaiReachHttpMock->expects($this->once())
            ->method('get')
            ->with('https://sms-api.aossms.com/p5/api/separatedsuccesscount.json', $params)
            ->willReturn($response);
        $zettaiReachHttpMock->expects($this->never())
            ->method('postForm');
        $this->instance(ZettaiReachHttpInterface::class, $zettaiReachHttpMock);

        $separatedSuccessCountRequestMock = $this->createMock(SeparatedSuccessCountRequestInterface::class);
        $separatedSuccessCountRequestMock->expects($this->once())
            ->method('toArray')
            ->willReturn($params);

        /** @var ApiSeparatedSuccessCountDomain */
        $apiSeparatedSuccessCountDomain = app()->make(ApiSeparatedSuccessCountDomainInterface::class);
        $result = $apiSeparatedSuccessCountDomain->execute($separatedSuccessCountRequestMock);

        $this->assertSame($responseBody, $result);
    }
}
