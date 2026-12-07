# # GetEventsOverviewDaily200ResponseBreakdownAssistantsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**assistant** | **string** | chatgpt, claude, perplexity, gemini, copilot, meta_ai, grok, deepseek, mistral, you, phind or poe; &#x60;unknown&#x60; for an assistant touch that named none. | [optional]
**conversions** | **int** | The conversions it touched. | [optional]
**credit** | [**array<string,\Zernio\Model\GetEventsOverviewDaily200ResponseBreakdownAssistantsInnerCreditValue>**](GetEventsOverviewDaily200ResponseBreakdownAssistantsInnerCreditValue.md) | Per credit model (first_touch, last_non_direct, linear, position_based, time_decay, w_shaped), its share of the conversions (summed, so fractional) and of their value in the currency of &#x60;totals&#x60;. A model where it got no share is absent. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
