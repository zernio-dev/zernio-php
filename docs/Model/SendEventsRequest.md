# # SendEventsRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**profile_id** | **string** | Profile the events belong to. Its saved destinations receive the events. |
**events** | [**\Zernio\Model\ConversionEvent[]**](ConversionEvent.md) |  |
**destinations** | [**\Zernio\Model\SendEventsRequestDestinationsInner[]**](SendEventsRequestDestinationsInner.md) | Send to these destinations instead of the saved ones (every event goes to each).  A Google Analytics stream is sent to with the Measurement Protocol API secret saved on a forwarding rule for the same account and stream: the rule of this &#x60;profileId&#x60;, else the most recently changed one in your other profiles. With none saved, the destination&#39;s &#x60;error&#x60; says how to save one. | [optional]
**consent** | [**\Zernio\Model\EventConsent**](EventConsent.md) | Every event&#39;s consent, unless the event sets its own (see Consent above). | [optional]
**test_code** | **string** | Forwarded as each platform test code (see POST /v1/ads/conversions). A root-level &#x60;test_event_code&#x60; is accepted as an alias. Test events are not stored. A destination whose platform has no test mode is sent nothing: its events are in &#x60;skipped&#x60; with code &#x60;TEST_MODE_UNSUPPORTED&#x60;, not in &#x60;failures&#x60;. | [optional]
**mode** | **string** | &#x60;sync&#x60; sends to every destination before answering (200, per-destination results). &#x60;async&#x60; stores and queues the sends, then answers 202 at once; each send is retried while the platform fails for now, and its outcome shows on GET /v1/events/{eventId}. Requests with &#x60;testCode&#x60; always send now. | [optional] [default to 'sync']
**source** | **string** | The integration sending the request, when it is one Zernio counts: &#x60;sgtm&#x60; for the Zernio Conversions tag in a server-side Google Tag Manager container. The events are stored with source &#x60;api&#x60; as any other request. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
