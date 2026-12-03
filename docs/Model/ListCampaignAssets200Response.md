# # ListCampaignAssets200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**campaign_id** | **string** |  | [optional]
**sitelinks** | [**\Zernio\Model\ListCampaignAssets200ResponseSitelinksInner[]**](ListCampaignAssets200ResponseSitelinksInner.md) |  | [optional]
**callouts** | [**\Zernio\Model\ListCampaignAssets200ResponseCalloutsInner[]**](ListCampaignAssets200ResponseCalloutsInner.md) |  | [optional]
**structured_snippets** | [**\Zernio\Model\ListCampaignAssets200ResponseStructuredSnippetsInner[]**](ListCampaignAssets200ResponseStructuredSnippetsInner.md) |  | [optional]
**call_assets** | [**\Zernio\Model\ListCampaignAssets200ResponseCallAssetsInner[]**](ListCampaignAssets200ResponseCallAssetsInner.md) |  | [optional]
**images** | [**\Zernio\Model\ListCampaignAssets200ResponseImagesInner[]**](ListCampaignAssets200ResponseImagesInner.md) |  | [optional]
**business_names** | [**\Zernio\Model\ListCampaignAssets200ResponseBusinessNamesInner[]**](ListCampaignAssets200ResponseBusinessNamesInner.md) | The campaign&#39;s business name (Search), with its approval. Usually one. | [optional]
**business_logos** | [**\Zernio\Model\ListCampaignAssets200ResponseBusinessLogosInner[]**](ListCampaignAssets200ResponseBusinessLogosInner.md) | The campaign&#39;s business logo (Search), with its approval. Usually one. | [optional]
**other_assets** | [**\Zernio\Model\ListCampaignAssets200ResponseOtherAssetsInner[]**](ListCampaignAssets200ResponseOtherAssetsInner.md) | Every other linked asset, such as logos or promotions Google added automatically. Detach one with DELETE using its campaignAssetResourceName. | [optional]
**cached_at** | **\DateTime** | Time of the cached Google read. Null when no cache was used. | [optional]
**stale** | **bool** | True when exhausted quota required returning the last successful read. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
