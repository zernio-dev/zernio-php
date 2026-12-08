# # UpdateCampaignTargeting200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**campaign_id** | **string** |  | [optional]
**ad_group_id** | **string** | Demand Gen only: the ad group that received the locations and languages. | [optional]
**updated** | **string[]** | Which targeting fields were applied. | [optional]
**audience_include** | **string[]** | User list ids the campaign includes, read back from Google after the edit. | [optional]
**audience_exclude** | **string[]** | User list ids the campaign excludes, read back from Google after the edit. | [optional]
**audience_mode** | **string** | The audience mode read back from Google after the edit. | [optional]
**location_targeting_type** | **string** | The value read back from Google after the edit. | [optional]
**devices** | [**\Zernio\Model\UpdateCampaignTargeting200ResponseDevicesInner[]**](UpdateCampaignTargeting200ResponseDevicesInner.md) |  | [optional]
**locations** | [**\Zernio\Model\UpdateCampaignTargeting200ResponseLocationsInner[]**](UpdateCampaignTargeting200ResponseLocationsInner.md) |  | [optional]
**excluded_locations** | [**\Zernio\Model\UpdateCampaignTargeting200ResponseExcludedLocationsInner[]**](UpdateCampaignTargeting200ResponseExcludedLocationsInner.md) | The negative (excluded) location criteria read back after the edit, same item shape as &#x60;locations&#x60;. | [optional]
**languages** | [**\Zernio\Model\UpdateCampaignTargeting200ResponseLanguagesInner[]**](UpdateCampaignTargeting200ResponseLanguagesInner.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
