# # ErrorResponseDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**stage** | **string** | Meta ad create failures only. The step that failed:  - &#x60;media&#x60;: image/video download or upload. - &#x60;campaign&#x60; - &#x60;adset&#x60; - &#x60;creative&#x60; - &#x60;ad&#x60;: the ad POST itself, where Meta&#39;s code 31 / 3858385 hold and 100 / 1359188 payment rejections land. - &#x60;activation&#x60;: switching the created objects on. No longer returned: a refused switch to ACTIVE now answers 201 with an &#x60;activation_failed:&#x60; warning and the objects kept PAUSED. - &#x60;other&#x60;: a read or check before any write. | [optional]
**ad_account_id** | **string** | Meta ad create failures only. The ad account the request wrote to (&#x60;act_...&#x60;). | [optional]
**created_objects** | [**\Zernio\Model\ErrorResponseDetailsCreatedObjectsInner[]**](ErrorResponseDetailsCreatedObjectsInner.md) | Meta ad create failures only. Every object this request created before failing, in creation order. Objects you referenced (an existing campaign, ad set, creative or video) are never listed and never deleted. | [optional]
**unconfirmed_write** | [**\Zernio\Model\ErrorResponseDetailsUnconfirmedWrite**](ErrorResponseDetailsUnconfirmedWrite.md) |  | [optional]
**quota_exhausted** | **bool** | Google Ads, YouTube Data API and YouTube Analytics 429 only. True when the upstream Google quota is spent rather than a Zernio limit. | [optional]
**quota_scope** | **string** | Google Ads and YouTube Analytics 429 only, when the scope is known. DEVELOPER is the shared budget (the developer token for Google Ads, the Google Cloud project for YouTube Analytics); ACCOUNT is your ad account (Google Ads only). | [optional]
**budget_scope** | **string** | Zernio Google Ads burst-limit 429 only (never set alongside &#x60;quotaExhausted&#x60;). &#x60;account&#x60; is the limit of 15 requests per minute per connected Google Ads account; &#x60;user&#x60; is the ceiling of 120 requests per minute per Zernio user across all their Google Ads accounts. Both clear within a minute. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
