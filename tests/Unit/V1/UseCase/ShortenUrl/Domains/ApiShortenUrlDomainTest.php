<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\ShortenUrl\Domains;

use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachHttpInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\ShortenUrl\Domains\ApiShortenUrlDomain;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\ShortenUrl\Domains\ApiShortenUrlDomainInterface;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\ShortenUrl\Request\ShortenUrlRequestInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class ApiShortenUrlDomainTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('ShortenUrlDomain')]
    #[Group('execute')]
    public function 処理を正しく実行できる(): void
    {
        $responseBody = [
            'responseCode'    => 0,
            'responseMessage' => 'Success',
            'shortUrl'        => 'https://ai9.jp/xxxxxx',
            'name'            => 'example',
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
            'name'     => 'example',
            'longUrl'  => 'https://example.com/very/long/url/path',
        ];

        // 仕様どおり POST（application/x-www-form-urlencoded）で送信される
        $zettaiReachHttpMock = $this->createMock(ZettaiReachHttpInterface::class);
        $zettaiReachHttpMock->expects($this->once())
            ->method('postForm')
            ->with('https://sms-api.aossms.com/p1/api/shortenurl.json', $params)
            ->willReturn($response);
        $zettaiReachHttpMock->expects($this->never())
            ->method('get');
        $this->instance(ZettaiReachHttpInterface::class, $zettaiReachHttpMock);

        $shortenUrlRequestMock = $this->createMock(ShortenUrlRequestInterface::class);
        $shortenUrlRequestMock->expects($this->once())
            ->method('toArray')
            ->willReturn($params);

        /** @var ApiShortenUrlDomain */
        $apiShortenUrlDomain = app()->make(ApiShortenUrlDomainInterface::class);
        $result = $apiShortenUrlDomain->execute($shortenUrlRequestMock);

        $this->assertSame($responseBody, $result);
    }
}
