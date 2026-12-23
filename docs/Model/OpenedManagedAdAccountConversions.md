# # OpenedManagedAdAccountConversions

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**state** | **string** |  | [optional]
**automatic** | **bool** |  | [optional]
**destinations** | [**\Zernio\Model\OpenedManagedAdAccountConversionsDestinationsInner[]**](OpenedManagedAdAccountConversionsDestinationsInner.md) |  | [optional]
**pixel_id** | **string** | Meta only: the Pixel created or reused for this account on open. Matches destinations[0].destinationId when connected; also returned with needs_tag while CAPI forwarding waits for an active, tag-confirmed site. | [optional]
**missed_events** | [**\Zernio\Model\OpenedManagedAdAccountConversionsMissedEventsInner[]**](OpenedManagedAdAccountConversionsMissedEventsInner.md) | With &#x60;connected&#x60;: events the network refused while the others connected. Set them up from Conversions. | [optional]
**reason** | **string** | With &#x60;not_connected&#x60;: why. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
