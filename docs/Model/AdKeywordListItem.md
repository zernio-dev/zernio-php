# # AdKeywordListItem

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Zernio keyword ID. Accepted as &#x60;keywordId&#x60; by PATCH/DELETE /v1/ads/keywords/{keywordId}. | [optional]
**platform_criterion_id** | **string** | Google ad_group_criterion.criterion_id. Unique only within its ad group (&#x60;adSetId&#x60;), not across the account. | [optional]
**resource_name** | **string** | Google resource name, customers/{adAccountId}/adGroupCriteria/{adSetId}~{platformCriterionId}. | [optional]
**account_id** | **string** | Account ID owning the sync | [optional]
**profile_id** | **string** | Profile the row belongs to: the profile of its owning connection (&#x60;accountId&#x60;); when that connection no longer exists, the requested profile (&#x60;profileId&#x60; filter) that reaches the row ad account, else the profile of the oldest connection of the row owner that reaches it. | [optional]
**platform** | **string** |  | [optional]
**ad_account_id** | **string** | Google customer ID | [optional]
**campaign_id** | **string** |  | [optional]
**campaign_name** | **string** |  | [optional]
**campaign_status** | **string** |  | [optional]
**ad_set_id** | **string** | Google ad group ID | [optional]
**ad_set_name** | **string** |  | [optional]
**ad_set_status** | **string** |  | [optional]
**keyword** | **string** |  | [optional]
**match_type** | **string** |  | [optional]
**status** | **string** |  | [optional]
**negative** | **bool** |  | [optional]
**cpc_bid** | **float** | Max CPC bid set on this keyword, in the ad account currency. Null when the keyword uses its ad group bid. Takes effect only under Manual CPC bidding. | [optional]
**quality_score** | **int** | Deprecated, use &#x60;quality.score&#x60;. Google Quality Score, 1-10. Null when unrated. | [optional]
**quality** | [**\Zernio\Model\AdKeywordQuality**](AdKeywordQuality.md) |  | [optional]
**synced_at** | **\DateTime** | When Zernio last read this keyword from Google: the last successful keyword sync of its ad account, or a later edit through Zernio. | [optional]
**metrics** | [**\Zernio\Model\AdKeywordListItemAllOfMetrics**](AdKeywordListItemAllOfMetrics.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
