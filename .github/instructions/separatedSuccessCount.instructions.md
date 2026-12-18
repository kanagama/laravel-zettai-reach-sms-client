---
applyTo: src/V1/UseCase/SeparatedSuccessCount/**/*.php
---

# 通数集計

## API URL

[GET] https://sms-api.aossms.com/p5/api/separatedsuccesscount.json

## QUERY PARAMETERS

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| token(required) | string(32) | アカウント登録時に発行されるアクセスキーを指定します。トークンの値につきましては、管理画面のアカウント情報をご確認ください。 |
| clientId(required) | string | 契約クライアント ID または all を指定します。※all は代理店参照者のみ使用可能です。割り当てられている契約クライアント ID につきましては、管理画面のクライアント情報をご確認ください。半角数字、all（代理店参照者のみ） |
| month(required) | string <yyyyMM> | 取得する年月を指定します。取得できる期間はデータ保持期間の間のみです。半角数字、YYYYMM 形式。※当月を指定する場合、取得できる件数は前日までのものとなります。 |

※smsCode, startDate, endDate はパラメータに存在しません。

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
| separatedSuccessCount(required) | array | 通数の配列です。各要素は以下の項目を持ちます。※取得した日時によっては請求書と差異が発生する可能性があります。差異が発生した場合は請求書を正とさせて頂きます。 |

### separatedSuccessCount の各要素

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| 101 | integer | 指定年月の au 通数です。※0 通の場合は表示されません。 |
| 103 | integer | 指定年月のドコモ通数です。※0 通の場合は表示されません。 |
| 105 | integer | 指定年月のソフトバンク通数です。※0 通の場合は表示されません。 |
| 106 | integer | 指定年月の楽天モバイル通数です。※0 通の場合は表示されません。 |
| clientId | integer | お客様毎に割り当てられた本サービスのクライアント ID です。※0 通の場合は表示されません。 |
