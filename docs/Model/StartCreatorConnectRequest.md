# # StartCreatorConnectRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**platform** | **string** | One of the campaign&#39;s platforms, for example tiktok. |
**window_url** | **string** | The Zernio connect window the participant page opened (&#x60;/connect/complete&#x60; with its &#x60;window&#x60; id). Any other URL answers 400 &#x60;invalid_field_value&#x60;. | [optional]
**return_url** | **string** | Where to send the creator when the connect is done: a URL on one of the campaign&#39;s &#x60;creatorReturnOrigins&#x60;. Any other URL, or both &#x60;returnUrl&#x60; and &#x60;windowUrl&#x60;, answers 400 &#x60;invalid_field_value&#x60; (&#x60;param: returnUrl&#x60;). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
