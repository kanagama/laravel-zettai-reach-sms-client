<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\V1\UseCase\Status\Request;

use InvalidArgumentException;
use Kanagama\ZettaiReachSmsClient\Parameters\ClientId;
use Kanagama\ZettaiReachSmsClient\Parameters\ClientTag;
use Kanagama\ZettaiReachSmsClient\Parameters\Date;
use Kanagama\ZettaiReachSmsClient\Parameters\Token;

/**
 * CommonMT ステータス取得
 */
final class StatusRequest implements StatusRequestInterface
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
     * @var Date|null
     */
    private readonly ?Date $date;

    /**
     * @var ClientTag|null
     */
    private readonly ?ClientTag $clientTag;

    /**
     * clientTag, date のいずれかが必須（優先度は clientTag > date）
     *
     * @param string|null $clientTag
     * @param string|null $date
     */
    public function __construct(
        ?string $clientTag = null,
        ?string $date = null,
    ) {
        $this->token = Token::create();
        $this->clientId = ClientId::create();

        $this->clientTag = ($clientTag)
            ? ClientTag::createForStatus($clientTag)
            : null;

        $this->date = ($date)
            ? Date::create($date)
            : null;

        if ($this->clientTag === null && $this->date === null) {
            throw new InvalidArgumentException('clientTag, date のいずれかを指定する必要があります。');
        }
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
            'date'      => $this->date?->value(),
            'clientTag' => $this->clientTag?->value(),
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
