# # GetCampaignTargeting200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**devices** | [**\Zernio\Model\GetCampaignTargeting200ResponseDevicesInner[]**](GetCampaignTargeting200ResponseDevicesInner.md) |  | [optional]
**locations** | [**\Zernio\Model\GetCampaignTargeting200ResponseLocationsInner[]**](GetCampaignTargeting200ResponseLocationsInner.md) |  | [optional]
**excluded_locations** | [**\Zernio\Model\GetCampaignTargeting200ResponseExcludedLocationsInner[]**](GetCampaignTargeting200ResponseExcludedLocationsInner.md) | The negative (excluded) location criteria, same item shape as &#x60;locations&#x60; with &#x60;negative: true&#x60;. | [optional]
**excluded_locations_editable** | **bool** | Whether PUT accepts &#x60;excludedLocations&#x60; for this campaign. False on Demand Gen, which returns 400 for any exclusion. | [optional]
**languages** | [**\Zernio\Model\GetCampaignTargeting200ResponseLanguagesInner[]**](GetCampaignTargeting200ResponseLanguagesInner.md) |  | [optional]
**location_targeting_type** | **string** | Who the location targeting reaches, see GoogleLocationTargetingType. Null when Google reports a legacy value (SEARCH_INTEREST) this API does not set. | [optional]
**audience_include** | **string[]** | Google Ads user list ids the campaign includes (the value PUT &#x60;audienceInclude&#x60; replaces). | [optional]
**audience_exclude** | **string[]** | Google Ads user list ids the campaign excludes (the value PUT &#x60;audienceExclude&#x60; replaces). | [optional]
**audience_mode** | **string** | How the included user lists act: observation (bid only, the campaign keeps its reach) or targeting (the campaign shows only to people on them). Null when the campaign has no audience setting. | [optional]
**audience_mode_editable** | **bool** | Whether PUT accepts &#x60;audienceMode&#x60; for this campaign. False on Performance Max, Demand Gen, App, Smart, Local, Local Services, Hotel and Travel campaigns, which have no audience setting. | [optional]
**cached_at** | **\DateTime** | When this targeting was fetched from Google. Null when it was never served from cache. | [optional]
**stale** | **bool** | True when Google&#39;s daily API quota was exhausted and this is the last successful fetch, not a live read. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
