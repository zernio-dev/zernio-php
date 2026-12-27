# # GetWhatsAppCallEstimate200ResponseBreakdown

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**meta_minutes** | **int** |  | [optional]
**meta_cost_usd** | **float** | Estimated Meta per-minute charge, billed by Meta directly to your WABA. Display only; not billed by Zernio. | [optional]
**telnyx_cost_usd** | **float** | Component amount. Read billableCostUSD for the Zernio charge. | [optional]
**recording_cost_usd** | **float** | Component amount. Read billableCostUSD for the Zernio charge. | [optional]
**billable_cost_usd** | **float** | Estimated Zernio charge for the requested minutes. Meta bills its fees separately. | [optional]
**total_cost_usd** | **float** | Estimated full cost incl. the Meta portion you pay directly. Display only. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
