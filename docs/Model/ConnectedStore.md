# # ConnectedStore

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**profile_id** | **string** |  |
**store_account_id** | **string** | A Shopify, WordPress, Wix, Webflow or Google Tag Manager account connected to the profile. |
**url** | **string** | The store&#39;s public address, when it differs from the one the store reports. Required with a Google Tag Manager connection. | [optional]
**tag_manager_container** | **string** | With a Google Tag Manager connection (required there, refused with any other store): the container the tag is published in, as &#x60;accounts/{accountId}/containers/{containerId}&#x60; (&#x60;path&#x60; from the containers list). | [optional]
**ad_accounts** | [**\Zernio\Model\TrackingSiteAdAccountsInner[]**](TrackingSiteAdAccountsInner.md) | The ad accounts the new site sends its conversions to, named as &#x60;POST /v1/tracking-sites/ad-accounts/link&#x60; names them (from the ad accounts list). Each one is linked to this site only; each ad account and destination may appear once. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
