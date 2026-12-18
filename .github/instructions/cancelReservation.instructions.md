---
applyTo: src/V1/UseCase/CancelReservation/**/*.php
---

# CommonMT 予約送信キャンセル

## API URL

[GET] https://sms-api.aossms.com/p5/api/cancelreservation.json

## QUERY PARAMETERS

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| token(required) | string(32) | アカウント登録時に発行されるアクセスキーを指定します。トークンの値につきましては、管理画面のアカウント情報をご確認ください。 |
| clientId(required) | string `^[1-9][0-9]+` | 契約クライアント ID を指定します。割り当てられている契約クライアント ID につきましては、管理画面のクライアント情報をご確認ください。半角数字 |
| clientTag(required) | string(1 - 200) | 送信ステータス確認用の任意の識別文字列を指定します。 |

※smsCode, scheduleTime, scheduleDate, groupTag はパラメータに存在しません。日付や groupTag でまとめてキャンセルする場合は「予約送信一括キャンセル」を使用します。

## RESPONSE

200 ※responseCode:0 が返却されていない場合、リクエストの受付には失敗しています。

| responseCode | responseMessage | 説明 |
| ---- | ---- | ---- |
| 0 | Success. | リクエストが成功しました。 |
| 100 | Required {項目名}. | {項目名}の項目が不足しています。 |
| 110 | Invalid {項目名}. | {項目名}の項目が不正です。 |
| 120 | {項目名} too long. | {項目名}の長さが上限を超過しています。 |
| 130 | Already send. | キャンセル対象は既に送信されています。 |
| 500 | System error. | 上記で定義外のエラーが発生しました。 |

## Response Schema

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| responseCode(required) | integer [ 1 .. 3 ] | 応答コードです。正常時は 0 を返します。1 以上の場合はエラーになります。 |
| responseMessage(required) | string | 応答結果を示すメッセージです。 |
| clientTag(required) | string(1 - 203) | SMS 送信のリクエスト時にパラメータとして指定した clientTag です。 |
