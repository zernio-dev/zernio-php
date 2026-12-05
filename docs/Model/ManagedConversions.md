# # ManagedConversions

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**state** | **string** |  |
**automatic** | **bool** | With &#x60;connected&#x60;: true only in the answer of the call that just connected it (when the account opened, or &#x60;POST .../conversions&#x60;). Later reads, &#x60;GET /v1/ads/budget&#x60; included, give false. | [optional]
**destinations** | [**\Zernio\Model\ManagedConversionsDestinationsInner[]**](ManagedConversionsDestinationsInner.md) | With &#x60;connected&#x60;: the conversion destinations sending to the account. | [optional]
**missed_events** | [**\Zernio\Model\ManagedConversionsMissedEventsInner[]**](ManagedConversionsMissedEventsInner.md) | With &#x60;connected&#x60;, only right after connecting: events the network refused while the others connected. Set them up from Conversions. | [optional]
**reason** | **string** | With &#x60;not_connected&#x60;: why. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
