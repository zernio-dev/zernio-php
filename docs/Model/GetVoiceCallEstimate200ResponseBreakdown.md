# # GetVoiceCallEstimate200ResponseBreakdown

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**telnyx_cost_usd** | **float** | Connection subtotal for reference. Use billableCostUSD for the quoted charge. | [optional]
**carrier_cost_usd** | **float** | Routing component of the connection subtotal, excluding call control. | [optional]
**call_control_cost_usd** | **float** | Call control component of the connection subtotal. Zero on SIP trunks. | [optional]
**recording_cost_usd** | **float** | Component amount. Read billableCostUSD for the Zernio charge. | [optional]
**transcription_cost_usd** | **float** | Component amount. Read billableCostUSD for the Zernio charge. | [optional]
**branded_call_usd** | **float** | Branded Calling surcharge, 0 unless &#x60;from&#x60; is a verified branded number calling a US destination. | [optional]
**billable_cost_usd** | **float** | What Zernio bills for the call. | [optional]
**total_cost_usd** | **float** | Equals billableCostUSD (no separate Meta bill on PSTN); kept for shape parity with the WhatsApp estimate. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
