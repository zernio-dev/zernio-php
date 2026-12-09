# # TrackingSiteAdAccountsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**account_id** | **string** | The connected ad platform account (&#x60;accountId&#x60; from the ad accounts list). |
**ad_account_id** | **string** | &#x60;adAccountId&#x60; from the ad accounts list (null where it is null there). |
**destination_id** | **string** | One of the ad account&#39;s &#x60;destinations&#x60;. Left out: its purchase destination, else one Zernio creates. | [optional]
**event_names** | **string[]** | Event names to forward; null or left out forwards every event. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
