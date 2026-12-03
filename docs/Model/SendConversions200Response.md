# # SendConversions200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**platform** | **string** |  | [optional]
**events_received** | **int** | Events accepted by the platform. | [optional]
**events_failed** | **int** | Events rejected (see failures). Events the platform refused only for now are queued instead (see &#x60;queued&#x60;). | [optional]
**events_dropped** | **int** | Events not sent because the visitor did not consent (see &#x60;consent&#x60;). | [optional]
**warnings** | [**\Zernio\Model\SendConversions200ResponseWarningsInner[]**](SendConversions200ResponseWarningsInner.md) | Left out when there is nothing to warn about. &#x60;consent_missing&#x60;: events whose visitor is in the EEA, UK or Switzerland were not sent because the request carries no consent; send &#x60;consent.adUserData&#x60; \&quot;GRANTED\&quot; when the visitor agreed to ads (&#x60;consent.analyticsStorage&#x60; for Google Analytics). | [optional]
**events_queued** | **int** | Events the platform refused only for now (rate limit, quota, an outage), which Zernio queued and sends again on its own. Do not resend them: a resend is not sent twice. | [optional]
**queued** | [**\Zernio\Model\SendConversions200ResponseQueuedInner[]**](SendConversions200ResponseQueuedInner.md) | The queued events, with the reason the platform gave for now. Their final outcome shows on &#x60;GET /v1/events/{id}&#x60;. | [optional]
**drops** | [**\Zernio\Model\ConsentDrop[]**](ConsentDrop.md) |  | [optional]
**failures** | [**\Zernio\Model\SendConversions200ResponseFailuresInner[]**](SendConversions200ResponseFailuresInner.md) |  | [optional]
**trace_id** | **string** | Platform trace ID for debugging. fbtrace_id for Meta, requestId for Google, request_id for TikTok. Absent for LinkedIn (LinkedIn&#39;s conversionEvents endpoint does not surface a trace ID), OpenAI Ads and Reddit (no trace ID surfaced). | [optional]
**platform_messages** | **string[]** | Meta only. Meta&#39;s &#x60;messages&#x60; (warnings about the events it accepted), each distinct one once, at most 20. Absent when Meta sent none. | [optional]
**test_code** | **string** | The test code sent to the platform, as received (from &#x60;testCode&#x60; or &#x60;test_event_code&#x60;). &#x60;null&#x60; when the request carried none, so the events were sent as production events. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
