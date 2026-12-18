<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\NumberCleaning\Domains;

use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachHttpInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\NumberCleaning\Domains\ApiNumberCleaningDomain;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\NumberCleaning\Domains\ApiNumberCleaningDomainInterface;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\NumberCleaning\Request\NumberCleaningRequestInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class ApiNumberCleaningDomainTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('NumberCleaningDomain')]
    #[Group('execute')]
    public function 処理を正しく実行できる(): void
    {
        $responseBody = [
            'responseCode'    => 0,
            'responseMessage' => 'Success.',
            'phoneNumber'     => '+819012345678',
            'referenceDate'   => '20251201',
            'status'          => 'N',
        ];
        $response = new Response(
            new Psr7Response(
                200,
                ['Content-Type' => 'application/json'],
                json_encode($responseBody),
            ),
        );

        $params = [
            'token'         => 'abcdefghijklmnopqrstuvwxyz012345',
            'clientId'      => '98765',
            'phoneNumber'   => '09012345678',
            'referenceDate' => '20251201',
        ];

        // 仕様どおり GET で送信される
        $zettaiReachHttpMock = $this->createMock(ZettaiReachHttpInterface::class);
        $zettaiReachHttpMock->expects($this->once())
            ->method('get')
            ->with('https://sms-api.aossms.com/p5/api/numbercleaning.json', $params)
            ->willReturn($response);
        $zettaiReachHttpMock->expects($this->never())
            ->method('postForm');
        $this->instance(ZettaiReachHttpInterface::class, $zettaiReachHttpMock);

        $numberCleaningRequestMock = $this->createMock(NumberCleaningRequestInterface::class);
        $numberCleaningRequestMock->expects($this->once())
            ->method('toArray')
            ->willReturn($params);

        /** @var ApiNumberCleaningDomain */
        $apiNumberCleaningDomain = app()->make(ApiNumberCleaningDomainInterface::class);
        $result = $apiNumberCleaningDomain->execute($numberCleaningRequestMock);

        $this->assertSame($responseBody, $result);
    }
}
