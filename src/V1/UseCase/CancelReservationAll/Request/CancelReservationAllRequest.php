<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\V1\UseCase\CancelReservationAll\Request;

use Kanagama\ZettaiReachSmsClient\Parameters\ClientId;
use Kanagama\ZettaiReachSmsClient\Parameters\EndDate;
use Kanagama\ZettaiReachSmsClient\Parameters\GroupTag;
use Kanagama\ZettaiReachSmsClient\Parameters\StartDate;
use Kanagama\ZettaiReachSmsClient\Parameters\Token;

/**
 * CommonMT 予約送信一括キャンセル
 *
 * startDate、endDate、groupTag をすべて指定しない場合はすべての予約がキャンセルされる
 */
final class CancelReservationAllRequest implements CancelReservationAllRequestInterface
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
     * @var StartDate|null
     */
    private readonly ?StartDate $startDate;

    /**
     * @var EndDate|null
     */
    private readonly ?EndDate $endDate;

    /**
     * @var GroupTag|null
     */
    private readonly ?GroupTag $groupTag;

    /**
     * @param string|null $startDate
     * @param string|null $endDate
     * @param string|null $groupTag
     */
    public function __construct(
        ?string $startDate = null,
        ?string $endDate = null,
        ?string $groupTag = null,
    ) {
        $this->token = Token::create();
        $this->clientId = ClientId::create();

        // 未指定扱いになるとキャンセル範囲が広がる（すべて未指定だと全予約がキャンセルされる）ため、
        // null 以外は空文字であってもバリデーションを行う
        $this->startDate = ($startDate !== null)
            ? StartDate::create($startDate)
            : null;

        $this->endDate = ($endDate !== null)
            ? EndDate::create($endDate)
            : null;

        $this->groupTag = ($groupTag !== null)
            ? GroupTag::create($groupTag)
            : null;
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
            'startDate' => $this->startDate?->value(),
            'endDate'   => $this->endDate?->value(),
            'groupTag'  => $this->groupTag?->value(),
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
