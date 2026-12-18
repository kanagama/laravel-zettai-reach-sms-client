# laravel-zettai-reach-sms-client

[絶対リーチSMS API](https://doc.aossms.com/zettai-reach/openapi.html) の Laravel クライアントライブラリです。

Laravel client library for Zettai Reach SMS API.

## 目次 / Table of Contents

- [インストール / Installation](#インストール--installation)
- [設定 / Configuration](#設定--configuration)
- [使用方法 / Usage](#使用方法--usage)
  - [CommonMT 送信 / Send SMS](#commonmt-送信--send-sms)
  - [CommonMT 予約送信確認 / Check Scheduled SMS](#commonmt-予約送信確認--check-scheduled-sms)
  - [CommonMT 予約送信キャンセル / Cancel Scheduled SMS](#commonmt-予約送信キャンセル--cancel-scheduled-sms)
  - [CommonMT 予約送信一括キャンセル / Cancel All Scheduled SMS](#commonmt-予約送信一括キャンセル--cancel-all-scheduled-sms)
  - [CommonMT ステータス取得 / Get Status](#commonmt-ステータス取得--get-status)
  - [ショート URL 登録 / Register Short URL](#ショート-url-登録--register-short-url)
  - [登録済み定型文取得 / Get Templates](#登録済み定型文取得--get-templates)
  - [電話番号クリーニング / Phone Number Cleaning](#電話番号クリーニング--phone-number-cleaning)
  - [通数集計 / Count Statistics](#通数集計--count-statistics)

## インストール / Installation

Composer を使用してインストールします。

Install using Composer.

```bash
composer require kanagama/laravel-zettai-reach-sms-client
```

## 設定 / Configuration

### config ファイルの公開 / Publish Configuration File

以下のコマンドで設定ファイルを公開します。

Publish the configuration file with the following command.

```bash
php artisan vendor:publish --tag=zettai-reach-sms-config
```

これにより、`config/zettai-reach-sms.php` ファイルが作成されます。

This will create the `config/zettai-reach-sms.php` file.

### 環境変数の設定 / Environment Variables Configuration

`.env` ファイルに以下の環境変数を追加してください。

Add the following environment variables to your `.env` file.

```env
ZETTAI_REACH_SMS_TOKEN=your-api-token-here
ZETTAI_REACH_SMS_CLIENT_ID=your-client-id-here
ZETTAI_REACH_SMS_TIMEOUT_SECONDS=10
ZETTAI_REACH_SMS_CODE=xxxxx
ZETTAI_REACH_SMS_DRIVER="fake"
```

- `ZETTAI_REACH_SMS_TOKEN`: アカウント登録時に発行されるアクセスキー（32文字の半角英数字）/ Access key issued during account registration (32 alphanumeric characters)
- `ZETTAI_REACH_SMS_CLIENT_ID`: 契約クライアントID（半角数字）/ Contract client ID (numeric)
- `ZETTAI_REACH_SMS_TIMEOUT_SECONDS`: タイムアウト時間（秒、デフォルト: 10）/ Timeout duration (seconds, default: 10)
- `ZETTAI_REACH_SMS_CODE`: 送信元 SMS コード（5桁または6桁）/ Sender SMS code (5 or 6 digits)
- `ZETTAI_REACH_SMS_DRIVER`: 送信ドライバの選択 ('api' or 'fake' or 'log') / Select Sending Driver ('api' or 'fake' or 'log')
    - fake: API送信を行わない / Do Not Send API Requests
    - log: API送信を行わない。ログを出力する / Do Not Send API Requests. Export Logs.
    - api: API送信を行う / Send API Requests

fake / log ドライバでは API を呼び出さず、API 仕様と同じ形式のダミーレスポンスを返します。

The fake / log drivers do not call the API and return a dummy response in the same format as the API specification.


### config ファイルの内容 / Configuration File Content

`config/zettai-reach-sms.php` の内容は以下の通りです。

The content of `config/zettai-reach-sms.php` is as follows.

```php
<?php
declare(strict_types=1);

return [
    'token'           => env('ZETTAI_REACH_SMS_TOKEN', ''),
    'client_id'       => env('ZETTAI_REACH_SMS_CLIENT_ID', ''),
    'timeout_seconds' => (int) env('ZETTAI_REACH_SMS_TIMEOUT_SECONDS', 10),
    'sms_code'        => env('ZETTAI_REACH_SMS_CODE', ''),
    'sms_driver'      => env('ZETTAI_REACH_SMS_DRIVER', 'fake'),
];
```

## 使用方法 / Usage

このライブラリは、静的呼び出しと動的呼び出しの両方をサポートしています。

This library supports both static and dynamic invocation.

API が `responseCode` 0 以外（エラー）を返した場合は `Kanagama\ZettaiReachSmsClient\Exceptions\ApiException` が、パラメータが API 仕様を満たさない場合は `InvalidArgumentException` が送出されます。

If the API returns a `responseCode` other than 0 (error), `Kanagama\ZettaiReachSmsClient\Exceptions\ApiException` is thrown. If a parameter does not satisfy the API specification, `InvalidArgumentException` is thrown.

### CommonMT 送信 / Send SMS

SMS を送信します。予約送信も可能です。

Send SMS messages. Scheduled sending is also supported.

#### 静的呼び出し / Static Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClient;

// 即時送信 / Immediate sending
$response = ZettaiReachSmsClient::send(
    phoneNumber: '09012345678',
    message: 'これはテストメッセージです。',
);

// オプションパラメータを指定した送信 / Send with optional parameters
$response = ZettaiReachSmsClient::send(
    phoneNumber: '09012345678',
    message: 'これはテストメッセージです。',
    carrierId: '101',           // キャリアID / Carrier ID (101: au, 103: docomo, 105: SoftBank, 106: 楽天モバイル / Rakuten Mobile)
    clientTag: 'unique-tag-001', // 送信ステータス確認用のユニークな識別文字列 / Unique identifier for checking send status
    scheduleTime: '2025-12-31 15:00', // 予約送信時間（yyyy-MM-dd HH:mm 形式）/ Scheduled send time (yyyy-MM-dd HH:mm format)
    groupTag: 'campaign-001',    // 予約確認・一括キャンセル用の識別文字列 / Identifier for checking/canceling scheduled messages
);
```

- `phoneNumber`: 日本国内形式（例: `09012345678`）または国際電話番号形式（例: `+819012345678`）/ Japanese domestic format (e.g. `09012345678`) or international format (e.g. `+819012345678`)
- `message`: 1〜660文字（全角/半角問わず文字数でカウント）/ 1 to 660 characters (counted by characters regardless of full-width or half-width)
- `clientTag`: DLR 通知を受信する場合に指定します。値の重複があるとエラーになります。/ Specify to receive DLR notifications. Duplicate values cause an error.
- `clientTag` / `groupTag`: 1〜200文字（全角/半角問わず文字数でカウント。改行・タブなどの制御文字は指定できません）/ 1 to 200 characters (counted by characters regardless of full-width or half-width; control characters such as line breaks and tabs are not allowed)

#### 動的呼び出し / Dynamic Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClientInterface;

public function __construct(
    private readonly ZettaiReachSmsClientInterface $smsClient,
) {
}

public function sendSms(): void
{
    // 即時送信 / Immediate sending
    $response = $this->smsClient->send(
        phoneNumber: '09012345678',
        message: 'これはテストメッセージです。',
    );

    // オプションパラメータを指定した送信 / Send with optional parameters
    $response = $this->smsClient->send(
        phoneNumber: '09012345678',
        message: 'これはテストメッセージです。',
        carrierId: '101',
        clientTag: 'unique-tag-001',
        scheduleTime: '2025-12-31 15:00',
        groupTag: 'campaign-001',
    );
}
```

#### レスポンス例 / Response Example

```php
[
    'responseCode' => 0,                    // 0: 成功 / 0: Success
    'responseMessage' => 'Success',         // 応答メッセージ / Response message
    'phoneNumber' => '+819012345678',       // 送信先電話番号（国際電話番号形式）/ Destination phone number (international format)
    'smsMessage' => 'これはテストメッセージです。', // 送信したメッセージ / Sent message
]
```

### CommonMT 予約送信確認 / Check Scheduled SMS

予約送信の状態を確認します。

Check the status of scheduled SMS.

`clientTag`、`scheduleTime`、`scheduleDate` のいずれかが必須です（優先度は clientTag > scheduleTime > scheduleDate）。`groupTag` を指定すると `scheduleTime` / `scheduleDate` との組み合わせ条件になります。

One of `clientTag`, `scheduleTime` or `scheduleDate` is required (priority: clientTag > scheduleTime > scheduleDate). If `groupTag` is specified, it is combined with `scheduleTime` / `scheduleDate`.

#### 静的呼び出し / Static Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClient;

// clientTag で確認 / Check by clientTag
$response = ZettaiReachSmsClient::checkReservation(
    clientTag: 'unique-tag-001',
);

// scheduleTime で確認 / Check by scheduleTime
$response = ZettaiReachSmsClient::checkReservation(
    scheduleTime: '2025-12-31 15:00',
);

// scheduleDate で確認 / Check by scheduleDate
$response = ZettaiReachSmsClient::checkReservation(
    scheduleDate: '20251231',
);

// scheduleTime と groupTag の組み合わせで確認 / Check by scheduleTime and groupTag combination
$response = ZettaiReachSmsClient::checkReservation(
    scheduleTime: '2025-12-31 15:00',
    groupTag: 'campaign-001',
);
```

#### 動的呼び出し / Dynamic Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClientInterface;

public function __construct(
    private readonly ZettaiReachSmsClientInterface $smsClient,
) {
}

public function checkReservation(): void
{
    // clientTag で確認 / Check by clientTag
    $response = $this->smsClient->checkReservation(
        clientTag: 'unique-tag-001',
    );

    // scheduleDate と groupTag の組み合わせで確認 / Check by scheduleDate and groupTag combination
    $response = $this->smsClient->checkReservation(
        scheduleDate: '20251231',
        groupTag: 'campaign-001',
    );
}
```

#### レスポンス例 / Response Example

```php
[
    'responseCode' => 0,        // 0: 成功 / 0: Success
    'responseMessage' => 'Success.',
    'count' => 1,               // 予約中のジョブの件数 / Number of reserved jobs
    'status' => [               // 予約送信の情報の配列 / Array of scheduled message information
        [
            'scheduleTime' => '2025-12-31 15:00',     // 予約送信時間 / Scheduled send time
            'phoneNumber' => '+819012345678',         // 送信先電話番号（国際電話番号形式）/ Destination phone number (international format)
            'message' => 'これはテストメッセージです。', // 送信時に指定したメッセージ / Message specified when sending
            'smsCode' => 12345,                       // 送信元 SMS コード / Sender SMS code
            'clientTag' => 'unique-tag-001',          // 送信時に指定した clientTag / clientTag specified when sending
        ],
    ],
]
```

### CommonMT 予約送信キャンセル / Cancel Scheduled SMS

`clientTag` を指定して予約送信をキャンセルします。日付や `groupTag` でまとめてキャンセルする場合は [予約送信一括キャンセル](#commonmt-予約送信一括キャンセル--cancel-all-scheduled-sms) を使用してください。

Cancel a scheduled SMS by `clientTag`. To cancel by date or `groupTag`, use [Cancel All Scheduled SMS](#commonmt-予約送信一括キャンセル--cancel-all-scheduled-sms).

#### 静的呼び出し / Static Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClient;

$response = ZettaiReachSmsClient::cancelReservation(
    clientTag: 'unique-tag-001',
);
```

#### 動的呼び出し / Dynamic Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClientInterface;

public function __construct(
    private readonly ZettaiReachSmsClientInterface $smsClient,
) {
}

public function cancelReservation(): void
{
    $response = $this->smsClient->cancelReservation(
        clientTag: 'unique-tag-001',
    );
}
```

#### レスポンス例 / Response Example

```php
[
    'responseCode' => 0,        // 0: 成功 / 0: Success
    'responseMessage' => 'Success.',
    'clientTag' => 'unique-tag-001', // キャンセルした予約の clientTag / clientTag of the cancelled reservation
]
```

### CommonMT 予約送信一括キャンセル / Cancel All Scheduled SMS

日付範囲・`groupTag` を指定して予約送信をまとめてキャンセルします。

Cancel scheduled SMS in bulk by date range and/or `groupTag`.

| 指定したパラメータ / Parameters | キャンセル対象 / Cancelled reservations |
| ---- | ---- |
| `startDate` のみ / only | `startDate` 以降の予約 / On or after `startDate` |
| `endDate` のみ / only | `endDate` 以前の予約 / On or before `endDate` |
| `groupTag` のみ / only | `groupTag` が一致する予約 / Matching `groupTag` |
| `groupTag` と `startDate` / `endDate` | `groupTag` と日付範囲が一致する予約 / Matching both `groupTag` and the date range |
| すべて未指定 / None | **すべての予約 / All reservations** |

> [!WARNING]
> `startDate`、`endDate`、`groupTag` をすべて省略すると、**すべての予約がキャンセルされます**。
>
> If `startDate`, `endDate` and `groupTag` are all omitted, **all reservations will be cancelled**.

#### 静的呼び出し / Static Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClient;

// 日付範囲でキャンセル / Cancel by date range
$response = ZettaiReachSmsClient::cancelReservationAll(
    startDate: '20251201', // yyyyMMdd 形式 / yyyyMMdd format
    endDate: '20251231',   // yyyyMMdd 形式 / yyyyMMdd format
);

// groupTag でキャンセル / Cancel by groupTag
$response = ZettaiReachSmsClient::cancelReservationAll(
    groupTag: 'campaign-001',
);
```

#### 動的呼び出し / Dynamic Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClientInterface;

public function __construct(
    private readonly ZettaiReachSmsClientInterface $smsClient,
) {
}

public function cancelAllReservations(): void
{
    // 指定日の groupTag が一致する予約をキャンセル / Cancel reservations on the specified date with matching groupTag
    $response = $this->smsClient->cancelReservationAll(
        startDate: '20251231',
        endDate: '20251231',
        groupTag: 'campaign-001',
    );
}
```

#### レスポンス例 / Response Example

```php
[
    'responseCode' => 0,        // 0: 成功 / 0: Success
    'responseMessage' => 'Success.',
]
```

### CommonMT ステータス取得 / Get Status

送信した SMS のステータスを取得します。

Get the status of sent SMS.

`clientTag`、`date` のいずれかが必須です（優先度は clientTag > date）。

One of `clientTag` or `date` is required (priority: clientTag > date).

#### 静的呼び出し / Static Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClient;

// clientTag で取得 / Get by clientTag
$response = ZettaiReachSmsClient::status(
    clientTag: 'unique-tag-001',
);

// SMS 送信日で取得 / Get by sending date
$response = ZettaiReachSmsClient::status(
    date: '20251225', // yyyyMMdd 形式 / yyyyMMdd format
);
```

#### 動的呼び出し / Dynamic Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClientInterface;

public function __construct(
    private readonly ZettaiReachSmsClientInterface $smsClient,
) {
}

public function getStatus(): void
{
    $response = $this->smsClient->status(
        clientTag: 'unique-tag-001',
    );
}
```

#### レスポンス例 / Response Example

```php
[
    'responseCode' => 0,        // 0: 成功 / 0: Success
    'responseMessage' => 'Success.',
    'status' => [
        [
            'dateTime' => '20251225 150005123',  // キャリアよりステータスを取得した時間（yyyyMMdd HHmmSSsss）/ Time the status was received from the carrier
            'phoneNumber' => '+819012345678',    // 送信先電話番号（国際電話番号形式）/ Destination phone number (international format)
            'message' => 'これはテストメッセージです。', // 送信された SMS 本文 / Sent message
            'smsCode' => 12345,                  // 送信元 SMS コード / Sender SMS code
            'carrierId' => '101',                // キャリア ID（判別できない場合は null または '999'）/ Carrier ID (null or '999' if unknown)
            'carrierName' => 'AU',               // キャリア名 / Carrier name
            'statusId' => 2,                     // 0: Unknown（状態不明）, 1: Message is Sending（配信中）, 2: Message delivered（送達）, 3: Message delivery failed（配信失敗）
            'clientTag' => 'unique-tag-001',     // 送信時に指定した clientTag（未指定の場合は空）/ clientTag specified when sending (empty if not specified)
            'detailedStatusId' => '2',           // 詳細内部コード / Detailed status code
            'separatedSuccessCount' => 1,        // 課金通数（statusId が 2, 3 の場合のみ有効）/ Billed count (valid only when statusId is 2 or 3)
        ],
    ],
]
```

※ `statusId` が 0, 1 の場合、`carrierId`・`carrierName`・`detailedStatusId`・`separatedSuccessCount` の値は不定です。

\* When `statusId` is 0 or 1, the values of `carrierId`, `carrierName`, `detailedStatusId` and `separatedSuccessCount` are undefined.

### ショート URL 登録 / Register Short URL

長い URL をショート URL に変換します。

Convert long URLs to short URLs.

#### 静的呼び出し / Static Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClient;

// デフォルトドメインで変換 / Convert with default domain
$response = ZettaiReachSmsClient::shortenUrl(
    longUrl: 'https://example.com/very/long/url/path/to/page',
);

// カスタムドメイン・識別名を指定して変換 / Convert with custom domain and name
$response = ZettaiReachSmsClient::shortenUrl(
    longUrl: 'https://example.com/very/long/url/path/to/page',
    domain: 'custom.example.com', // 独自ドメインオプションの契約者のみ指定可能 / Only for customers with the custom domain option
    name: 'campaign-2025',        // ショート URL の識別名（256文字以内）/ Name of the short URL (up to 256 characters)
);
```

- `longUrl`: 2048文字以内 / Up to 2048 characters
- `name`: 指定しない場合は `Shorturl-YYYYMMDDHHMMSSsss`（sss はミリ秒）が登録されます。/ If omitted, `Shorturl-YYYYMMDDHHMMSSsss` (sss is milliseconds) is registered.

#### 動的呼び出し / Dynamic Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClientInterface;

public function __construct(
    private readonly ZettaiReachSmsClientInterface $smsClient,
) {
}

public function createShortUrl(): void
{
    // デフォルトドメインで変換 / Convert with default domain
    $response = $this->smsClient->shortenUrl(
        longUrl: 'https://example.com/very/long/url/path/to/page',
    );

    // カスタムドメインで変換 / Convert with custom domain
    $response = $this->smsClient->shortenUrl(
        longUrl: 'https://example.com/very/long/url/path/to/page',
        domain: 'custom.example.com',
    );
}
```

#### レスポンス例 / Response Example

```php
[
    'responseCode' => 0,        // 0: 成功 / 0: Success
    'responseMessage' => 'Success',
    'shortUrl' => 'https://ai9.jp/xxxxxx', // 生成されたショート URL / Generated short URL
    'name' => 'campaign-2025',             // ショート URL の識別名 / Name of the short URL
]
```

### 登録済み定型文取得 / Get Templates

アカウントに登録されている定型文の一覧を取得します。

Get a list of templates registered to the account.

#### 静的呼び出し / Static Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClient;

$response = ZettaiReachSmsClient::template();
```

#### 動的呼び出し / Dynamic Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClientInterface;

public function __construct(
    private readonly ZettaiReachSmsClientInterface $smsClient,
) {
}

public function getTemplates(): void
{
    $response = $this->smsClient->template();
}
```

#### レスポンス例 / Response Example

```php
[
    'responseCode' => 0,        // 0: 成功 / 0: Success
    'responseMessage' => 'Success.',
    'count' => 1,               // 登録済みの定型文の件数 / Number of registered templates
    'templates' => [
        [
            'title' => 'example template',           // 定型文のタイトル / Template title
            'default_content' => 'example message',   // 全キャリア共通の定型文メッセージ / Template message common to all carriers
            'parameters' => [                         // 定型文に埋め込まれているパラメータ / Parameters embedded in the template
                ['parameter_name' => 'example parameter'],
            ],
        ],
    ],
]
```

### 電話番号クリーニング / Phone Number Cleaning

基準日以降に電話番号の名義人が変更されていないか（他人名義になっていないか）を判定します。

Check whether the owner of the phone number has changed since the reference date.

#### 静的呼び出し / Static Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClient;

// 日本国内形式で指定 / Specify in Japanese domestic format
$response = ZettaiReachSmsClient::numberCleaning(
    phoneNumber: '09012345678',
    referenceDate: '20250401', // 判定の基準日（yyyyMMdd 形式、2年前〜当日）/ Reference date (yyyyMMdd format, from 2 years ago to today)
);

// 国際電話番号形式で指定 / Specify in international format
$response = ZettaiReachSmsClient::numberCleaning(
    phoneNumber: '+819012345678',
    referenceDate: '20250401',
);
```

#### 動的呼び出し / Dynamic Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClientInterface;

public function __construct(
    private readonly ZettaiReachSmsClientInterface $smsClient,
) {
}

public function validatePhoneNumber(): void
{
    $response = $this->smsClient->numberCleaning(
        phoneNumber: '09012345678',
        referenceDate: '20250401',
    );
}
```

#### レスポンス例 / Response Example

```php
[
    'responseCode' => 0,        // 0: 成功 / 0: Success
    'responseMessage' => 'Success.',
    'phoneNumber' => '+819012345678', // リクエスト時に指定した電話番号（国際電話番号形式）/ Phone number specified in the request (international format)
    'referenceDate' => '20250401',    // リクエスト時に指定した基準日 / Reference date specified in the request
    'status' => 'N',                  // T: 他人名義と判定された, N: 本人, ERROR: 判定 DB になく判定不可 / T: Another owner, N: Same owner, ERROR: Cannot be determined
]
```

### 通数集計 / Count Statistics

指定した年月の通数（課金通数）をキャリア別に取得します。

Get the number of messages (billed count) per carrier for the specified month.

当月を指定した場合は前日までの通数となります。取得した日時によっては請求書と差異が発生する可能性があり、その場合は請求書が正となります。

If the current month is specified, the count is up to the previous day. The count may differ from the invoice depending on when it is retrieved; in that case, the invoice is correct.

#### 静的呼び出し / Static Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClient;

$response = ZettaiReachSmsClient::separatedSuccessCount(
    month: '202512', // yyyyMM 形式 / yyyyMM format
);

// 全クライアントの通数を取得（代理店参照者のみ）/ Get counts for all clients (agency viewers only)
$response = ZettaiReachSmsClient::separatedSuccessCount(
    month: '202512',
    clientId: 'all',
);
```

- `clientId`: 契約クライアント ID または `all`（代理店参照者のみ）を指定できます。省略した場合は設定ファイルの `client_id` を使用します。`all` を指定する場合は `client_id` の設定は不要です。/ A contract client ID or `all` (agency viewers only). If omitted, `client_id` in the configuration file is used. `client_id` does not need to be configured when `all` is specified.

#### 動的呼び出し / Dynamic Method

```php
use Kanagama\ZettaiReachSmsClient\V1\ZettaiReachSmsClientInterface;

public function __construct(
    private readonly ZettaiReachSmsClientInterface $smsClient,
) {
}

public function getSuccessCount(): void
{
    $response = $this->smsClient->separatedSuccessCount(
        month: '202512',
    );
}
```

#### レスポンス例 / Response Example

```php
[
    'responseCode' => 0,        // 0: 成功 / 0: Success
    'responseMessage' => 'Success.',
    'separatedSuccessCount' => [
        [
            '101' => 500,        // au の通数 / Count for au
            '103' => 450,        // ドコモの通数 / Count for docomo
            '105' => 450,        // ソフトバンクの通数 / Count for SoftBank
            '106' => 100,        // 楽天モバイルの通数 / Count for Rakuten Mobile
            'clientId' => 12345, // クライアント ID / Client ID
        ],
    ],
]
```

※ 0 通のキャリアは表示されません。

\* Carriers with a count of 0 are not included.

## ライセンス / License

このプロジェクトは MIT ライセンスの下で公開されています。詳細は [LICENSE](LICENSE) ファイルをご覧ください。

This project is published under the MIT License. See the [LICENSE](LICENSE) file for details.
