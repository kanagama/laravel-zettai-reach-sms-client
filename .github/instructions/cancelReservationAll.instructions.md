---
applyTo: src/V1/UseCase/CancelReservationAll/**/*.php
---

# CommonMT 予約送信一括キャンセル

## API URL

[GET] https://sms-api.aossms.com/p5/api/cancelreservationall.json

## QUERY PARAMETERS

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| token(required) | string(32) | アカウント登録時に発行されるアクセスキーを指定します。トークンの値につきましては、管理画面のアカウント情報をご確認ください。 |
| clientId(required) | string | 契約クライアント ID を指定します。割り当てられている契約クライアント ID につきましては、管理画面のクライアント情報をご確認ください。半角数字 |
| startDate | string <yyyyMMdd>(8) | キャンセルする日付範囲の開始日付を指定します。（※1） |
| endDate | string <yyyyMMdd>(8) | キャンセルする日付範囲の終了日付を指定します。（※1） |
| groupTag | string(1 - 200) | キャンセルするグループタグを指定します。（※1） |

（※1）
- startDate を指定し endDate を指定しない場合、startDate 以降の予約がキャンセルされます。
- endDate を指定し startDate を指定しない場合、endDate 以前の予約がキャンセルされます。
- groupTag を指定し、startDate、endDate を指定しない場合、groupTag が一致する予約がキャンセルされます。
- groupTag を指定し、かつ startDate、endDate のいずれかまたは両方が指定されている場合、groupTag と日付範囲が一致する予約がキャンセルされます。
- **startDate、endDate、groupTag をすべて指定しない場合はすべての予約がキャンセルされます。**

※smsCode, scheduleDate はパラメータに存在しません。

## RESPONSE

200 ※responseCode:0 が返却されていない場合、リクエストの受付には失敗しています。

| responseCode | responseMessage | 説明 |
| ---- | ---- | ---- |
| 0 | Success. | リクエストが成功しました。 |
| 100 | Required {項目名}. | {項目名}の項目が不足しています。 |
| 110 | Invalid {項目名}. | {項目名}の項目が不正です。 |
| 500 | System error. | 上記で定義外のエラーが発生しました。 |

## Response Schema

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| responseCode(required) | integer [ 1 .. 3 ] | 応答コードです。正常時は 0 を返します。1 以上の場合はエラーになります。 |
| responseMessage(required) | string | 応答結果を示すメッセージです。 |
