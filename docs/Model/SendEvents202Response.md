# # SendEvents202Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**events_received** | **int** |  | [optional]
**stored** | **bool** |  | [optional]
**queued_destinations** | **int** | Destinations whose sends were queued. | [optional]
**destinations** | **object[]** |  | [optional]
**test_code** | **string** | Always &#x60;null&#x60;: requests with a test code send now and answer 200. | [optional]
**warnings** | [**\Zernio\Model\EventSendWarning[]**](EventSendWarning.md) | Left out when there is nothing to warn about; see the 200 answer. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
