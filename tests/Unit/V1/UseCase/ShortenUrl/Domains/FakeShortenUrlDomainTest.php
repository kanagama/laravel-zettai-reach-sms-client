<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\ShortenUrl\Domains;

use Carbon\CarbonImmutable;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\ShortenUrl\Domains\FakeShortenUrlDomain;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\ShortenUrl\Domains\FakeShortenUrlDomainInterface;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\ShortenUrl\Request\ShortenUrlRequestInterface;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class FakeShortenUrlDomainTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('ShortenUrlDomain')]
    #[Group('execute')]
    public function 処理を正しく実行できる(): void
    {
        $shortenUrlRequestMock = $this->createMock(ShortenUrlRequestInterface::class);
        $shortenUrlRequestMock->method('toArray')
            ->willReturn([
                'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
                'clientId' => '98765',
                'name'     => 'example',
                'longUrl'  => 'https://example.com/very/long/url/path',
            ]);

        /** @var FakeShortenUrlDomain */
        $fakeShortenUrlDomain = app()->make(FakeShortenUrlDomainInterface::class);
        $response = $fakeShortenUrlDomain->execute($shortenUrlRequestMock);

        $this->assertSame([
            'responseCode'    => 0,
            'responseMessage' => 'Success',
            'shortUrl'        => 'https://example.com/very/long/url/path',
            'name'            => 'example',
        ], $response);
    }

    #[Test]
    #[Group('unit')]
    #[Group('ShortenUrlDomain')]
    #[Group('execute')]
    public function nameを指定しない場合は仕様の形式で識別名を返す(): void
    {
        CarbonImmutable::setTestNow(
            CarbonImmutable::parse('2025-12-25 12:34:56.789')
        );

        $shortenUrlRequestMock = $this->createMock(ShortenUrlRequestInterface::class);
        $shortenUrlRequestMock->method('toArray')
            ->willReturn([
                'token'    => 'abcdefghijklmnopqrstuvwxyz012345',
                'clientId' => '98765',
                'longUrl'  => 'https://example.com/very/long/url/path',
            ]);

        /** @var FakeShortenUrlDomain */
        $fakeShortenUrlDomain = app()->make(FakeShortenUrlDomainInterface::class);
        $response = $fakeShortenUrlDomain->execute($shortenUrlRequestMock);

        // Shorturl-YYYYMMDDHHMMSSsss（sss はミリ秒）
        $this->assertSame([
            'responseCode'    => 0,
            'responseMessage' => 'Success',
            'shortUrl'        => 'https://example.com/very/long/url/path',
            'name'            => 'Shorturl-20251225123456789',
        ], $response);
    }
}
