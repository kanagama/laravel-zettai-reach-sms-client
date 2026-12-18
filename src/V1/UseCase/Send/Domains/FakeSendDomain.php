<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\V1\UseCase\Send\Domains;

use GuzzleHttp\Psr7\Response as PsrResponse;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachResponse;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachResponseInterface;
use Kanagama\ZettaiReachSmsClient\Parameters\PhoneNumber;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Send\Request\SendRequest;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Send\Request\SendRequestInterface;

final class FakeSendDomain implements SendDomainInterface, FakeSendDomainInterface
{
    /**
     * @param  ZettaiReachResponse  $response
     */
    public function __construct(
        private readonly ZettaiReachResponseInterface $response,
    ) {
    }

    /**
     * API 仕様のレスポンス形式で、リクエスト内容を返却する
     *
     * @param  SendRequest  $request
     * @return array
     */
    public function execute(SendRequestInterface $request): array
    {
        $params = $request->toArray();

        $response = new Response(
            new PsrResponse(
                200,
                [],
                json_encode([
                    'responseCode'    => 0,
                    'responseMessage' => 'Success',
                    // 国際電話番号形式で返却される
                    'phoneNumber'     => PhoneNumber::create($params['phoneNumber'])->internationalValue(),
                    'smsMessage'      => $params['message'],
                ]),
            ),
        );

        return $this->response->handle($response);
    }
}
