# # ConnectWhopAdsCredentials200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**account_id** | **string** | The Zernio account id (platform &#x60;whopads&#x60;) to use as &#x60;{accountId}&#x60; on the tracking-tags routes. | [optional]
**whop_account_id** | **string** | The Whop account id (&#x60;biz_...&#x60;), which is also the tracking tag id. | [optional]
**account_name** | **string** |  | [optional]
**sales_webhook_registered** | **bool** | Whether Zernio registered its sales webhook on the account. False when the key lacks the developer:manage_webhook permission: the pixel works and sales are not counted. | [optional]
**redirect_url** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
