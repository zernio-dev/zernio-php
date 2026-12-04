# # ManagedMerchantCenter

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**merchant_id** | **string** |  |
**website_url** | **string** |  |
**status** | **string** | &#x60;verify_website&#x60; until the website carries the meta tag or the DNS record, &#x60;linking&#x60; while Zernio finishes the setup, &#x60;ready&#x60; once products can be advertised. |
**verification** | [**\Zernio\Model\ManagedMerchantCenterVerification**](ManagedMerchantCenterVerification.md) |  |
**feed_url** | **string** | Where Merchant Center reads the products. |
**last_error** | **string** |  |
**one_click** | [**\Zernio\Model\ManagedMerchantCenterOneClick**](ManagedMerchantCenterOneClick.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
