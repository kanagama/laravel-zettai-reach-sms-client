<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\V1\UseCase\CancelReservation\Domains;

use GuzzleHttp\Psr7\Response as PsrResponse;
use Illuminate\Http\Client\Response;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachResponse;
use Kanagama\ZettaiReachSmsClient\Http\ZettaiReachResponseInterface;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CancelReservation\Request\CancelReservationRequest;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\CancelReservation\Request\CancelReservationRequestInterface;

final class FakeCancelReservationDomain implements CancelReservationDomainInterface, FakeCancelReservationDomainInterface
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
     * @param  CancelReservationRequest  $request
     * @return array
     */
    public function execute(CancelReservationRequestInterface $request): array
    {
        $params = $request->toArray();

        $response = new Response(
            new PsrResponse(
                200,
                [],
                json_encode([
                    'responseCode'    => 0,
                    'responseMessage' => 'Success.',
                    'clientTag'       => $params['clientTag'],
                ]),
            ),
        );

        return $this->response->handle($response);
    }
}
