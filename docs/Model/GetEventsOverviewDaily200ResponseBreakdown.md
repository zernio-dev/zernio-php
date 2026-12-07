# # GetEventsOverviewDaily200ResponseBreakdown

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**events** | [**\Zernio\Model\GetEventsOverviewDaily200ResponseBreakdownEventsInner[]**](GetEventsOverviewDaily200ResponseBreakdownEventsInner.md) | Conversions per event name, most first. | [optional]
**sources** | [**\Zernio\Model\GetEventsOverviewDaily200ResponseBreakdownSourcesInner[]**](GetEventsOverviewDaily200ResponseBreakdownSourcesInner.md) | Conversions per source (&#x60;web&#x60;, &#x60;api&#x60;, &#x60;stripe&#x60;...), most first. | [optional]
**campaigns** | [**\Zernio\Model\GetEventsOverviewDaily200ResponseBreakdownCampaignsInner[]**](GetEventsOverviewDaily200ResponseBreakdownCampaignsInner.md) | The counted conversions (the events that count as campaign results) per matched campaign, most first. Those not tied to one are rows with a &#x60;reason&#x60;: &#x60;not_from_an_ad&#x60;, or &#x60;campaign_not_found&#x60; for an ad Zernio could not match. | [optional]
**assistants** | [**\Zernio\Model\GetEventsOverviewDaily200ResponseBreakdownAssistantsInner[]**](GetEventsOverviewDaily200ResponseBreakdownAssistantsInner.md) | The conversions an AI assistant sent people to (a visit tagged &#x60;utm_source&#x3D;chatgpt.com&#x60; or coming from perplexity.ai, claude.ai...), per assistant, most first, with the credit it gets under each credit model. A conversion with an assistant touch counts here even when the assistant was its only touch. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
