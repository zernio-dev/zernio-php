# # WebhookPayloadCallEndedCallBilling

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**meta_cost_usd** | **float** | Meta per-minute charge. Billed by Meta DIRECTLY to your WhatsApp Business Account payment method (your separate Meta invoice). Zernio does NOT charge this. Display only. | [optional]
**telnyx_cost_usd** | **float** | Component amount. Read billableCostUSD for the Zernio charge. | [optional]
**recording_cost_usd** | **float** | Component amount. Read billableCostUSD for the Zernio charge. | [optional]
**billable_cost_usd** | **float** | The amount Zernio charges you. Meta bills its fees separately. | [optional]
**total_cost_usd** | **float** | Combined total of the Zernio charge and any fees billed directly by Meta. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
