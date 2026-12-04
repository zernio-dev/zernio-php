# # GetManagedAdsCapabilities200ResponseCapabilities

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**unavailable_special_ad_categories** | **string[]** | Meta special ad categories refused (400) on an ad account by Zernio. | [optional]
**unavailable_special_ad_categories_message** | **string** |  | [optional]
**unavailable_countries** | [**\Zernio\Model\GetManagedAdsCapabilities200ResponseCapabilitiesUnavailableCountriesInner[]**](GetManagedAdsCapabilities200ResponseCapabilitiesUnavailableCountriesInner.md) |  | [optional]
**unavailable_country_groups** | **string[]** | Meta country groups that take in an unavailable country. | [optional]
**unavailable_countries_message** | **string** |  | [optional]
**unavailable_campaign_types** | **string[]** |  | [optional]
**unavailable_campaign_types_message** | **string** |  | [optional]
**unavailable_merchant_center** | **bool** | True: use the Merchant Center Zernio sets up (&#x60;POST /v1/connect/googleads/zernio-managed/{managedAdAccountId}/merchant-center&#x60;), not your own. | [optional]
**reserved_buying** | [**\Zernio\Model\GetManagedAdsCapabilities200ResponseCapabilitiesReservedBuying**](GetManagedAdsCapabilities200ResponseCapabilitiesReservedBuying.md) |  | [optional]
**checked_changes** | **string[]** | The kinds of ad changes the Zernio check reviews before they go live. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
