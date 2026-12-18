<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\V1\UseCase\NumberCleaning\Domains;

use GuzzleHttp\Psr7\Response as PsrResponse;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachResponse;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachResponseInterface;
use Kanagama\ZettaiReachSmsClient\Parameters\PhoneNumber;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\NumberCleaning\Request\NumberCleaningRequest;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\NumberCleaning\Request\NumberCleaningRequestInterface;

final class FakeNumberCleaningDomain implements NumberCleaningDomainInterface, FakeNumberCleaningDomainInterface
{
    /**
     * @param  ZettaiReachResponse  $response
     */
    public function __construct(
        private readonly ZettaiReachResponseInterface $response,
    ) {
    }

    /**
     * API 仕様のレスポンス形式で、本人（名義変更なし）と判定された結果を返却する
     *
     * @param  NumberCleaningRequest  $request
     * @return array
     */
    public function execute(NumberCleaningRequestInterface $request): array
    {
        $params = $request->toArray();

        $response = new Response(
            new PsrResponse(
                200,
                [],
                json_encode([
                    'responseCode'    => 0,
                    'responseMessage' => 'Success.',
                    // 国際電話番号形式で返却される
                    'phoneNumber'     => PhoneNumber::create($params['phoneNumber'])->internationalValue(),
                    'referenceDate'   => $params['referenceDate'],
                    // T: 他人名義と判定された, N: 本人, ERROR: 判定 DB になく判定不可
                    'status'          => 'N',
                ]),
            ),
        );

        return $this->response->handle($response);
    }
}
