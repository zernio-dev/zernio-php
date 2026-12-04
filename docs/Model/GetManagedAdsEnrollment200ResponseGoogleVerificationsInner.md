# # GetManagedAdsEnrollment200ResponseGoogleVerificationsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**managed_ad_account_id** | **string** |  |
**name** | **string** |  |
**platform_ad_account_id** | **string** | The Google Ads customer id. |
**display** | **string** | &#x60;handled&#x60;: Zernio completes the verification, nothing for you to do. &#x60;documents_needed&#x60;: upload what &#x60;needs&#x60; lists. |
**verified** | **bool** | With &#x60;handled&#x60;: whether Google verified the advertiser. | [optional]
**needs** | **string[]** | With &#x60;documents_needed&#x60;: the documents still missing. | [optional]
**deadline** | **\DateTime** | With &#x60;documents_needed&#x60;: Google&#39;s deadline. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
