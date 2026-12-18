<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Tests\Unit\UseCase\Send\Domains;

use Kanagama\ZettaiReachSmsClient\V1\UseCase\Send\Domains\FakeSendDomain;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Send\Domains\FakeSendDomainInterface;
use Kanagama\ZettaiReachSmsClient\Tests\TestCase;
use Kanagama\ZettaiReachSmsClient\V1\UseCase\Send\Request\SendRequestInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;

final class FakeSendDomainTest extends TestCase
{
    #[Test]
    #[Group('unit')]
    #[Group('SendDomain')]
    #[Group('execute')]
    #[DataProvider('phoneNumberProvider')]
    public function 処理を正しく実行できる(
        string $phoneNumber,
    ): void {
        $sendRequestMock = $this->createMock(SendRequestInterface::class);
        $sendRequestMock->method('toArray')
            ->willReturn([
                'token'       => 'abcdefghijklmnopqrstuvwxyz012345',
                'smsCode'     => '123456',
                'clientId'    => '98765',
                'message'     => 'テストメッセージ',
                'phoneNumber' => $phoneNumber,
            ]);

        /** @var FakeSendDomain */
        $fakeSendDomain = app()->make(FakeSendDomainInterface::class);
        $response = $fakeSendDomain->execute($sendRequestMock);

        // phoneNumber は国際電話番号形式で返却される
        $this->assertSame([
            'responseCode'    => 0,
            'responseMessage' => 'Success',
            'phoneNumber'     => '+819012345678',
            'smsMessage'      => 'テストメッセージ',
        ], $response);
    }

    /**
     * @return array
     */
    public static function phoneNumberProvider(): array
    {
        return [
            '日本国内形式' => [
                'phoneNumber' => '09012345678',
            ],
            '国際電話番号形式' => [
                'phoneNumber' => '+819012345678',
            ],
        ];
    }
}
