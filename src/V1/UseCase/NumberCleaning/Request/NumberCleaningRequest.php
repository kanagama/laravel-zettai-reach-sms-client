<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\V1\UseCase\NumberCleaning\Request;

use Kanagama\ZettaiReachSmsClient\Parameters\ClientId;
use Kanagama\ZettaiReachSmsClient\Parameters\PhoneNumber;
use Kanagama\ZettaiReachSmsClient\Parameters\ReferenceDate;
use Kanagama\ZettaiReachSmsClient\Parameters\Token;

/**
 * 電話番号クリーニング
 */
final class NumberCleaningRequest implements NumberCleaningRequestInterface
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
     * @var PhoneNumber
     */
    private readonly PhoneNumber $phoneNumber;

    /**
     * @var ReferenceDate
     */
    private readonly ReferenceDate $referenceDate;

    /**
     * @param string $phoneNumber
     * @param string $referenceDate
     */
    public function __construct(
        string $phoneNumber,
        string $referenceDate,
    ) {
        $this->token = Token::create();
        $this->clientId = ClientId::create();

        $this->phoneNumber = PhoneNumber::create($phoneNumber);
        $this->referenceDate = ReferenceDate::create($referenceDate);
    }

    /**
     * @test
     * @return array
     */
    public function toAll(): array
    {
        return [
            'token'         => $this->token->value(),
            'clientId'      => $this->clientId->value(),
            'phoneNumber'   => $this->phoneNumber->value(),
            'referenceDate' => $this->referenceDate->value(),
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
