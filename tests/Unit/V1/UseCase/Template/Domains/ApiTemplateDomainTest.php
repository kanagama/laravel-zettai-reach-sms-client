<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\Template\Domains;

use GuzzleHttp\Psr7\Response as Psr7Response;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachHttpInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Template\Domains\ApiTemplateDomain;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Template\Domains\ApiTemplateDomainInterface;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Template\Request\TemplateRequestInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class ApiTemplateDomainTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('TemplateDomain')]
    #[Group('execute')]
    public function 処理を正しく実行できる(): void
    {
        $responseBody = [
            'responseCode'    => 0,
            'responseMessage' => 'Success.',
            'count'           => 1,
            'templates'       => [
                [
                    'title'           => 'example template',
                    'default_content' => 'example message',
                    'parameters'      => [
                        ['parameter_name' => 'example parameter'],
                    ],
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
        ];

        $zettaiReachHttpMock = $this->createMock(ZettaiReachHttpInterface::class);
        $zettaiReachHttpMock->expects($this->once())
            ->method('get')
            ->with('https://sms-api.aossms.com/p5/api/template.json', $params)
            ->willReturn($response);
        $zettaiReachHttpMock->expects($this->never())
            ->method('postForm');
        $this->instance(ZettaiReachHttpInterface::class, $zettaiReachHttpMock);

        $templateRequestMock = $this->createMock(TemplateRequestInterface::class);
        $templateRequestMock->expects($this->once())
            ->method('toArray')
            ->willReturn($params);

        /** @var ApiTemplateDomain */
        $apiTemplateDomain = app()->make(ApiTemplateDomainInterface::class);
        $result = $apiTemplateDomain->execute($templateRequestMock);

        $this->assertSame($responseBody, $result);
    }
}
