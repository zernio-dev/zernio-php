# # AttachCampaignAssetsRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**stage** | **bool** | Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. Cannot be combined with &#x60;validateOnly&#x60;. | [optional]
**account_id** | **string** | Zernio Google Ads connection id. |
**ad_account_id** | **string** | Platform ad account ID (Google customer ID, digits only). Required when the connection has multiple customers. | [optional]
**customer_id** | **string** | Alias of adAccountId, kept for existing callers | [optional]
**sitelinks** | [**\Zernio\Model\GoogleSitelink[]**](GoogleSitelink.md) |  | [optional]
**callouts** | **string[]** |  | [optional]
**structured_snippets** | [**\Zernio\Model\GoogleStructuredSnippet[]**](GoogleStructuredSnippet.md) |  | [optional]
**call_assets** | [**\Zernio\Model\GoogleCallAsset[]**](GoogleCallAsset.md) |  | [optional]
**images** | **string[]** | Public image URLs, uploaded to Google as image assets. Landscape 1.91:1 (min 600x314) or square 1:1 (min 300x300), up to 5 MB each. | [optional]
**business_name** | **string** | Search campaigns: the business name Google shows next to the ads (&#x60;BUSINESS_NAME&#x60; campaign asset). | [optional]
**business_logo** | **string** | Search campaigns: public URL of the business logo (&#x60;BUSINESS_LOGO&#x60; campaign asset). PNG or JPG, square, at least 128x128 (1200x1200 recommended), up to 5120 KB. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
