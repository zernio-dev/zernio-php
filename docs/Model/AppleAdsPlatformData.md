# # AppleAdsPlatformData

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**app_id** | **string** | The App Store id of the app: the digits after &#x60;id&#x60; in its App Store URL. Required for a new campaign. | [optional]
**default_bid** | **float** | The ad group&#39;s max cost per tap (CPT), in the ad account currency. |
**search_match** | **bool** | Lets Apple match the ad group to searches from the app&#39;s metadata. Off when omitted. | [optional]
**devices** | **string[]** | The devices the ad group shows on. | [optional]
**customer_type** | **string** | Who the new ad group reaches: &#x60;all&#x60; (the default), &#x60;new&#x60; (people who never downloaded the campaign&#39;s app) or &#x60;returning&#x60; (people who already did). | [optional]
**french_business** | **bool** | The new campaign&#39;s Sapin Law answer: &#x60;true&#x60; when the advertiser is a French business, &#x60;false&#x60; when not, unanswered when omitted. Apple may limit or pause delivery in France while it is unanswered, and takes it only at creation (change it later in Apple Ads). | [optional]
**invoice_detail** | [**\Zernio\Model\AppleAdsInvoiceDetail**](AppleAdsInvoiceDetail.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
