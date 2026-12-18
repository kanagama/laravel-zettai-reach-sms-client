---
applyTo: src/V1/UseCase/Status/**/*.php
---

# CommonMT ステータス取得

## API URL

[GET] https://sms-api.aossms.com/p5/api/status.json

## QUERY PARAMETERS

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| token(required) | string(32) | アカウント登録時に発行されるアクセスキーを指定します。トークンの値につきましては、管理画面のアカウント情報をご確認ください。 |
| clientId(required) | string | 契約クライアント ID を指定します。割り当てられている契約クライアント ID につきましては、管理画面のクライアント情報をご確認ください。半角数字 |
| date | string <yyyyMMdd>(8) | SMS 送信日を指定します。半角数字。※本項目または clientTag のいずれかが必須。※優先度は clientTag > date になります。 |
| clientTag | string(1 - 203) | 送信ステータス確認用の任意の識別文字列を指定します。※本項目または date のいずれかが必須。※優先度は clientTag > date になります。※本項目を指定した場合、指定文字列を保持する SMS のステータスを返却します。本項目を指定しない場合、SMS 送信日のデータを検索して返却します。 |

※smsCode はパラメータに存在しません。

## RESPONSE

200 ※responseCode:0 が返却されていない場合、リクエストの受付には失敗しています。

| responseCode | responseMessage | 説明 |
| ---- | ---- | ---- |
| 0 | Success. | リクエストが成功しました。 |
| 100 | Required {項目名}. | {項目名}の項目が不足しています。 |
| 110 | Invalid {項目名}. | {項目名}の項目が不正です。 |
| 120 | {項目名} too long. | {項目名}の長さが上限を超過しています。 |
| 500 | System error. | 上記で定義外のエラーが発生しました。 |

## Response Schema

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| responseCode(required) | integer [ 1 .. 3 ] | 応答コードです。正常時は 0 を返します。1 以上の場合はエラーになります。 |
| responseMessage(required) | string | 応答結果を示すメッセージです。 |
| status(required) | array | SMS のステータスの配列です。各要素は以下の項目を持ちます。 |

### status の各要素

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| dateTime | string <yyyyMMdd HHmmSSsss> | 本サービスがキャリアよりステータスを取得した時間です。 |
| phoneNumber | string `^\+81(([26789]0[0-9]{8}$)\|(20[0-9]{11}$))` | 送信先の電話番号です。国際電話番号形式で返却されます。 |
| message | string(1 - 660) | 送信先に送信された SMS 本文です。 |
| smsCode | integer | 送信元 SMS コードです。 |
| carrierId | string or null (Enum: null "101" "103" "105" "106" "999") | キャリア ID です。※statusId が 0,1 の場合本項目の値は不定です。※該当キャリアが判別できない場合、null または 999 となります。 |
| carrierName | string | キャリア名です。上記のキャリア ID に応じたキャリア名が出力されます。※statusId が 0,1 の場合本項目の値は不定です。 |
| statusId | integer | ステータス ID です。（0: Unknown 状態不明, 1: Message is Sending 配信中, 2: Message delivered 送達, 3: Message delivery failed 配信失敗） |
| clientTag | string(1 - 203) | SMS 送信のリクエスト時にパラメータとして指定した clientTag です。SMS 送信のリクエスト時に指定しなかった場合は空となります。 |
| detailedStatusId | string | ステータスに関する詳細内部コードです。※statusId が 0,1 の場合本項目の値は不定です。 |
| separatedSuccessCount | integer | 課金通数です。※statusId が 2,3 の場合のみ有効値が出力されます。※statusId が 0,1 の場合本項目の値は不定です。 |
