# # UpdateCampaignTargetingRequestTargeting

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**devices** | [**\Zernio\Model\UpdateCampaignTargetingRequestTargetingDevicesInner[]**](UpdateCampaignTargetingRequestTargetingDevicesInner.md) | Devices to include. Devices not listed become excluded (negative) criteria, same contract as the existing devices-only edit. | [optional]
**locations** | [**\Zernio\Model\UpdateCampaignTargetingRequestTargetingLocations**](UpdateCampaignTargetingRequestTargetingLocations.md) |  | [optional]
**languages** | **string[]** | Google&#39;s language codes (ISO 639-1, plus variants such as &#x60;zh_CN&#x60;), e.g. [\&quot;en\&quot;, \&quot;de\&quot;]. | [optional]
**excluded_locations** | [**\Zernio\Model\UpdateCampaignTargetingRequestTargetingExcludedLocations**](UpdateCampaignTargetingRequestTargetingExcludedLocations.md) |  | [optional]
**location_targeting_type** | [**\Zernio\Model\GoogleLocationTargetingType**](GoogleLocationTargetingType.md) |  | [optional]
**audience_include** | **string[]** | Google Ads user list ids the campaign includes. Replaces the included set; [] or null clears it. | [optional]
**audience_exclude** | **string[]** | Google Ads user list ids the campaign excludes. Replaces the excluded set; [] or null clears it. | [optional]
**audience_mode** | **string** | How every included list on the campaign acts: observation (bid only) or targeting (restricts the campaign to its lists). Left out with included lists: the campaign keeps its mode, or gets observation when it has none. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
