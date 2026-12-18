---
applyTo: src/V1/UseCase/Template/**/*.php
---

# 登録済み定型文取得

## API URL

[GET] https://sms-api.aossms.com/p5/api/template.json

## QUERY PARAMETERS

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| token(required) | string(32) | アカウント登録時に発行されるアクセスキーを指定します。トークンの値につきましては、管理画面のアカウント情報をご確認ください。 |
| clientId(required) | string | 契約クライアント ID を指定します。割り当てられている契約クライアント ID につきましては、管理画面のクライアント情報をご確認ください。半角数字 |

※smsCode はパラメータに存在しません。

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
| count(required) | integer | 登録済の定型文の件数です。 |
| templates(required) | array | 登録済の定型文の配列です。各要素は以下の項目を持ちます。 |

### templates の各要素

| パラメータ名 | 型 | 説明 |
| ---- | ---- | ---- |
| title | string | 定型文のタイトルです。 |
| default_content | string | 全キャリア共通の定型文メッセージです。 |
| parameters | array | 定型文に埋め込まれているパラメータの配列です。各要素は parameter_name(string) を持ち、定型文に埋め込まれたパラメータの件数分だけ繰り返されます。 |
