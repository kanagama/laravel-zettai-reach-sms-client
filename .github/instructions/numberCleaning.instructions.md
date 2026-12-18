---
applyTo: src/V1/UseCase/NumberCleaning/**/*.php
---

# 電話番号クリーニング

## API URL

[GET] https://sms-api.aossms.com/p5/api/numbercleaning.json

## QUERY PARAMETERS

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| token(required) | string(32) | アカウント登録時に発行されるアクセスキーを指定します。トークンの値につきましては、管理画面のアカウント情報をご確認ください。 |
| clientId(required) | string | 契約クライアント ID を指定します。割り当てられている契約クライアント ID につきましては、管理画面のクライアント情報をご確認ください。半角数字 |
| phoneNumber(required) | string `^(\+81\|0)(([26789]0[1-9][0-9]{7}$)\|(20[1-9][0-9]{10}$))` | 判定対象電話番号を指定します。日本国内形式(070xxxxxxxx/080xxxxxxxx/090xxxxxxxx)、国際電話番号形式のどちらも指定することが可能です。 |
| referenceDate(required) | string <yyyyMMdd> | 判定を行う基準となる日を指定します。2 年前～当日まで有効 |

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
| phoneNumber(required) | string `^\+81(([26789]0[0-9]{8}$)\|(20[0-9]{11}$))` | リクエスト時に指定した送信先電話番号です。国際電話番号形式で返却されます。※国際電話番号形式については『別記事項・国際電話番号形式について』をご参照ください。 |
| referenceDate(required) | string <yyyyMMdd> | リクエスト時に指定した判定を行う基準日です。 |
| status(required) | string(Enum: "T" "N" "ERROR") | 名義人変更判定結果の状態です。T: 他人名義と判定された, N: 本人, ERROR: 判定 DB になく判定不可 |
