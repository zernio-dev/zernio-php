# # CreateAdCampaignRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**stage** | **bool** | Send true to stage this create instead of sending it. Nothing is created on the ad network; the response is &#x60;202&#x60; with the staged change. Create it with POST /v1/ads/changes/{changeId}/confirm. Meta and Google only; cannot be combined with &#x60;validateOnly&#x60;. | [optional]
**account_id** | **string** | Zernio SocialAccount id (posting or ads variant); its platform decides where the campaign is created. |
**ad_account_id** | **string** | Platform ad account id (Meta act_&lt;n&gt;, Google customer id, LinkedIn account id, ...). |
**name** | **string** |  |
**goal** | **string** | Mapped to the ODAX objective (same mapping as POST /v1/ads/create). |
**is_skadnetwork_attribution** | **bool** | Meta app promotion only. Immutable campaign flag. Set true for iOS 14+ SKAdNetwork campaigns and supply promotedObject.applicationId plus promotedObject.objectStoreUrl. The campaign receives promotedObject only when this flag is true. Cannot be changed on an existing campaign. | [optional]
**promoted_object** | [**\Zernio\Model\AdPromotedObject**](AdPromotedObject.md) |  | [optional]
**buying_type** | **string** | Every platform buys at auction by default, so this only needs sending on Meta, and only to choose RESERVED. &#x60;AUCTION&#x60; is accepted on every platform and changes nothing. &#x60;RESERVED&#x60; (Reach &amp; Frequency) is Meta-only and is rejected with a 400 elsewhere. SKAdNetwork app promotion requires AUCTION. | [optional]
**validate_only** | **bool** | Meta and ChatGPT (OpenAI). Runs campaign validation without creating or persisting a campaign; Idempotency-Key storage is bypassed. Returns HTTP 200 with validateOnly true and status VALIDATED.  OpenAI has no dry-run, so Zernio checks the budget, goal and conversion event itself. &#x60;true&#x60; on any other platform returns 501 &#x60;feature_not_available&#x60; (same as POST /v1/ads/create); &#x60;false&#x60; is ignored. | [optional]
**special_ad_categories** | **string[]** | Meta and Reddit only (400 elsewhere). Reddit takes HOUSING, EMPLOYMENT and CREDIT, sent as &#x60;special_ad_categories: [HOUSING_EMPLOYMENT_CREDIT]&#x60;; other values return 400. | [optional]
**budget_amount** | **float** | Campaign-level (CBO) budget in WHOLE currency units (USD: 50 &#x3D; $50.00), NOT cents. Meta&#39;s own Marketing API takes this same number in minor units, so it is an easy and expensive mix-up. Requires budgetType. | [optional]
**budget_type** | **string** |  | [optional]
**status** | **string** |  | [optional] [default to 'PAUSED']
**start_date** | **\DateTime** | Reddit, Amazon, AppLovin, Snapchat and Apple Ads only (400 elsewhere). Campaign start (ISO 8601); a value without an offset is read in the ad account time zone. Requires a campaign budget (&#x60;budgetAmount&#x60; + &#x60;budgetType&#x60;, 400 otherwise). AppLovin reads it in UTC and refuses a start before today. Defaults to now. | [optional]
**end_date** | **\DateTime** | Reddit, Amazon, AppLovin, Snapchat and Apple Ads only (400 elsewhere). Campaign end (ISO 8601); a value without an offset is read in the ad account time zone. Requires a campaign budget (400 otherwise), and is required for &#x60;budgetType: lifetime&#x60;. On AppLovin no endDate means continuous delivery. | [optional]
**countries** | **string[]** | AppLovin and Apple Ads only (400 elsewhere), where the campaign carries the targeting: the countries it serves, at least one. | [optional]
**regions** | [**\Zernio\Model\CreateAdCampaignRequestRegionsInner[]**](CreateAdCampaignRequestRegionsInner.md) | AppLovin only (400 elsewhere). US state codes (&#x60;CA&#x60; or &#x60;US-CA&#x60;), with &#x60;US&#x60; in countries. Never together with metros. | [optional]
**metros** | [**\Zernio\Model\CreateAdCampaignRequestMetrosInner[]**](CreateAdCampaignRequestMetrosInner.md) | AppLovin only (400 elsewhere). AppLovin metro names, with &#x60;US&#x60; in countries. Never together with regions. | [optional]
**platform_specific_data** | [**\Zernio\Model\CreateAdCampaignRequestPlatformSpecificData**](CreateAdCampaignRequestPlatformSpecificData.md) |  | [optional]
**location_targeting_type** | [**\Zernio\Model\GoogleLocationTargetingType**](GoogleLocationTargetingType.md) | Google only (400 elsewhere). Written on the new campaign. | [optional]
**bid_strategy** | **string** | Campaign bid strategy.  **Meta** stores &#x60;bid_strategy&#x60; alongside the budget, so this REQUIRES &#x60;budgetAmount&#x60; + &#x60;budgetType&#x60; on the same request (400 without a campaign budget).  A campaign carrying a strategy without its &#x60;bid_amount&#x60; makes every ad set under it fail (code 100, subcode 1815857), so that state is rejected up front. To bid at ad-set level, set the strategy there instead.  **Google:**  - LOWEST_COST_WITHOUT_CAP &#x3D; Maximize Conversions - COST_CAP + bidAmount &#x3D; Target CPA - LOWEST_COST_WITH_MIN_ROAS + roasAverageFloor &#x3D; Target ROAS - LOWEST_COST_WITH_BID_CAP + bidAmount &#x3D; Maximize Clicks with a CPC ceiling - LOWEST_COST_WITH_BID_CAP without bidAmount &#x3D; Maximize Clicks with no CPC ceiling - portfolioBidStrategyId attaches a portfolio strategy instead. | [optional]
**bid_amount** | **float** | Whole currency units (USD: 5 &#x3D; $5.00). Required for LOWEST_COST_WITH_BID_CAP and COST_CAP (on Google, optional for LOWEST_COST_WITH_BID_CAP); ignored otherwise.  - Meta: validated here but NOT stored, since the campaign object only has bid_strategy. The amount takes effect once an ad set joins this campaign (existingCampaignId on POST /v1/ads/create) and supplies its own bidAmount there. - Google: stored directly on the campaign&#39;s bidding strategy. | [optional]
**roas_average_floor** | **float** | Decimal ROAS multiplier (2.0 &#x3D; 2.0x). Required for LOWEST_COST_WITH_MIN_ROAS. | [optional]
**portfolio_bid_strategy_id** | **string** | Google only. Attach an existing portfolio bid strategy (numeric id from GET /v1/ads/bid-strategies) to the new campaign instead of a standard one. Exclusive with bidStrategy. | [optional]
**target_impression_share** | [**\Zernio\Model\GoogleTargetImpressionShare**](GoogleTargetImpressionShare.md) | Google Search only. Target impression share bidding. Exclusive with bidStrategy, portfolioBidStrategyId and manualCpc; bidAmount is refused alongside it (the ceiling is maxCpc). | [optional]
**manual_cpc** | [**\Zernio\Model\GoogleManualCpc**](GoogleManualCpc.md) |  | [optional]
**network_settings** | [**\Zernio\Model\GoogleNetworkSettings**](GoogleNetworkSettings.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
