<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\V1\UseCase\SeparatedSuccessCount\Request;

use Kanagama\ZettaiReachSmsClient\Parameters\ClientId;
use Kanagama\ZettaiReachSmsClient\Parameters\Month;
use Kanagama\ZettaiReachSmsClient\Parameters\Token;

/**
 * 通数集計
 */
final class SeparatedSuccessCountRequest implements SeparatedSuccessCountRequestInterface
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
     * @var Month
     */
    private readonly Month $month;

    /**
     * @param string $month
     * @param string|null $clientId 契約クライアント ID または all（代理店参照者のみ）。未指定の場合は設定ファイルの契約クライアント ID
     */
    public function __construct(
        string $month,
        ?string $clientId = null,
    ) {
        $this->token = Token::create();

        $this->clientId = ($clientId !== null)
            ? ClientId::createForSeparatedSuccessCount($clientId)
            : ClientId::create();

        $this->month = Month::create($month);
    }

    /**
     * @test
     * @return array
     */
    public function toAll(): array
    {
        return [
            'token'    => $this->token->value(),
            'clientId' => $this->clientId->value(),
            'month'    => $this->month->value(),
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
