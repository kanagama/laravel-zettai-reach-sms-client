<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\V1\UseCase\CancelReservation\Request;

use Kanagama\ZettaiReachSmsClient\Parameters\ClientId;
use Kanagama\ZettaiReachSmsClient\Parameters\ClientTag;
use Kanagama\ZettaiReachSmsClient\Parameters\Token;

/**
 * CommonMT 予約送信キャンセル
 */
final class CancelReservationRequest implements CancelReservationRequestInterface
{
    /**
     * @var Token
     */
    private readonly Token $token;

    /**
     * @var ClientId
     */
    private readonly ClientId $clientId;

    /**
     * @var ClientTag
     */
    private readonly ClientTag $clientTag;

    /**
     * @param string $clientTag
     */
    public function __construct(
        string $clientTag,
    ) {
        $this->token = Token::create();
        $this->clientId = ClientId::create();

        $this->clientTag = ClientTag::create($clientTag);
    }

    /**
     * @test
     * @return array
     */
    public function toAll(): array
    {
        return [
            'token'     => $this->token->value(),
            'clientId'  => $this->clientId->value(),
            'clientTag' => $this->clientTag->value(),
        ];
    }

    /**
     * @test
     * @return array
     */
    public function toArray(): array
    {
        $result = $this->toAll();

        foreach ($result as $key => $value) {
            if ($value === null) {
                unset($result[$key]);
            }
        }

        return $result;
    }
}
