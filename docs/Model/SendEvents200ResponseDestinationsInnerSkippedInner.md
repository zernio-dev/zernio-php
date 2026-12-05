# # SendEvents200ResponseDestinationsInnerSkippedInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**event_index** | **int** | Position of the event in the request&#39;s &#x60;events&#x60; array, counted from 0. | [optional]
**event_id** | **string** |  | [optional]
**code** | **string** | Set when the skip has a reason of its own: &#x60;TEST_MODE_UNSUPPORTED&#x60; means the request carried &#x60;testCode&#x60; and the platform has no test mode, so Zernio sent nothing rather than record a real conversion. Absent for a repeat. | [optional]
**message** | **string** | The reason in words, set with &#x60;code&#x60;. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
