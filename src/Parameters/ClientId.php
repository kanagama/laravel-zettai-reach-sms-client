<?php
declare(strict_types=1);

namespace Kanagama\ZettaiReachSmsClient\Parameters;

use InvalidArgumentException;

/**
 * 契約クライアントID
 */
final class ClientId implements ValueObjectInterface
{
    /**
     * すべてのクライアント（通数集計で代理店参照者のみ使用可能）
     *
     * @var string
     */
    private const ALL = 'all';

    /**
     * @param string $value
     * @param bool $allowAll
     */
    private function __construct(
        private readonly string $value,
        bool $allowAll,
    ) {
        // 半角数字である（all を許可する場合は all も可。D 修飾子で末尾の改行も許可しない）
        $isValid = preg_match('/^[0-9]+$/D', $this->value) === 1
            || ($allowAll && $this->value === self::ALL);

        if (!$isValid) {
            throw new InvalidArgumentException(
                $allowAll
                    ? 'clientIdは半角数字または all である必要があります。'
                    : 'clientIdは半角数字である必要があります。'
            );
        }
    }

    /**
     * @test
     * @return string
     */
    public function value(): string
    {
        return $this->value;
    }

    /**
     * all（すべてのクライアント）の値を取得
     *
     * @test
     * @return string
     */
    public static function getAll(): string
    {
        return self::ALL;
    }

    /**
     * 設定ファイルの契約クライアント ID からオブジェクトを生成する
     *
     * @return self
     */
    public static function create(): self
    {
        $value = config('zettai-reach-sms.client_id');
        if (empty($value)) {
            throw new InvalidArgumentException('clientIdの設定が見つかりません。');
        }

        return new self((string) $value, false);
    }

    /**
     * 通数集計用のオブジェクトを生成する
     * 通数集計では契約クライアント ID または all（代理店参照者のみ）を指定できる
     *
     * @param  string  $value
     * @return self
     */
    public static function createForSeparatedSuccessCount(string $value): self
    {
        return new self($value, true);
    }
}
