# # SendEvents200ResponseDestinationsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**account_id** | **string** |  | [optional]
**destination_id** | **string** |  | [optional]
**platform** | **string** |  | [optional]
**events_sent** | **int** | Events the platform accepted. | [optional]
**events_failed** | **int** |  | [optional]
**events_dropped** | **int** | Events this destination did not get because the visitor did not consent (see Consent above). | [optional]
**drops** | [**\Zernio\Model\ConsentDrop[]**](ConsentDrop.md) |  | [optional]
**events_skipped** | **int** | Events not sent to this destination: already accepted (same eventId and eventName within 48 hours), being sent by another request, or repeated earlier in this request. With &#x60;testCode&#x60;, also those of a platform without a test mode (&#x60;TEST_MODE_UNSUPPORTED&#x60;). | [optional]
**skipped** | [**\Zernio\Model\SendEvents200ResponseDestinationsInnerSkippedInner[]**](SendEvents200ResponseDestinationsInnerSkippedInner.md) |  | [optional]
**failures** | [**\Zernio\Model\SendEvents200ResponseDestinationsInnerFailuresInner[]**](SendEvents200ResponseDestinationsInnerFailuresInner.md) |  | [optional]
**retrying_event_ids** | **string[]** | Events refused only for now that were queued again on their own; their outcome shows on GET /v1/events/{eventId}. | [optional]
**processing_requests** | [**\Zernio\Model\SendEvents200ResponseDestinationsInnerProcessingRequestsInner[]**](SendEvents200ResponseDestinationsInnerProcessingRequestsInner.md) | Google Ads only: requests Google accepted to process later, with the events of each. Their final outcome shows on GET /v1/events/{eventId}. | [optional]
**error** | **string** | Set when the destination could not be reached at all (account disconnected, unsupported platform, platform error). | [optional]
**retrying** | **bool** | The destination failed for now (platform error, timeout, rate limit) and the send is queued for retries; its outcome shows on GET /v1/events/{eventId}. | [optional]
**trace_id** | **string** | The platform trace ID of the send (Meta &#x60;fbtrace_id&#x60;, Google &#x60;requestId&#x60;, TikTok &#x60;request_id&#x60;), to quote to the platform support. Absent when the platform returns none. | [optional]
**platform_messages** | **string[]** | Meta&#39;s &#x60;messages&#x60; (warnings about the events it accepted), each distinct one once, at most 20. Absent when the platform sent none. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
