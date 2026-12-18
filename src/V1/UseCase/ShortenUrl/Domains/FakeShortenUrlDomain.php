<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\V1\UseCase\ShortenUrl\Domains;

use Carbon\CarbonImmutable;
use GuzzleHttp\Psr7\Response as PsrResponse;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachResponse;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachResponseInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\ShortenUrl\Request\ShortenUrlRequest;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\ShortenUrl\Request\ShortenUrlRequestInterface;

final class FakeShortenUrlDomain implements ShortenUrlDomainInterface, FakeShortenUrlDomainInterface
{
    /**
     * @param  ZettaiReachResponse  $response
     */
    public function __construct(
        private readonly ZettaiReachResponseInterface $response,
    ) {
    }

    /**
     * API 仕様のレスポンス形式で結果を返却する
     * 実際には登録しないため、shortUrl にはオリジナル URL をそのまま返却する
     *
     * @param  ShortenUrlRequest  $request
     * @return array
     */
    public function execute(ShortenUrlRequestInterface $request): array
    {
        $params = $request->toArray();

        $response = new Response(
            new PsrResponse(
                200,
                [],
                json_encode([
                    'responseCode'    => 0,
                    'responseMessage' => 'Success',
                    'shortUrl'        => $params['longUrl'],
                    // name を指定しない場合は Shorturl-YYYYMMDDHHMMSSsss（sss はミリ秒）が登録される
                    'name'            => $params['name'] ?? 'Shorturl-' . CarbonImmutable::now()->format('YmdHisv'),
                ]),
            ),
        );

        return $this->response->handle($response);
    }
}
