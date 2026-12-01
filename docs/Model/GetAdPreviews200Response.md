# # GetAdPreviews200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ad_id** | **string** |  | [optional]
**platform** | **string** | The ad&#39;s platform: facebook, instagram, linkedin, pinterest or twitter (X). | [optional]
**synced** | **bool** | False when the ad was read live from Meta because it is not in Zernio&#39;s store (request made with &#x60;accountId&#x60;). | [optional]
**previews** | [**\Zernio\Model\GetAdPreviews200ResponsePreviewsInner[]**](GetAdPreviews200ResponsePreviewsInner.md) | One entry per Meta format or LinkedIn placement, one entry on Pinterest and X. Empty when the ad has no Pin or post to preview. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
