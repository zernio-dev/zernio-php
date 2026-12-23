# # GetAdSpendStatement200ResponseAccountsInnerDaysInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**day** | **\DateTime** | The account&#39;s local day the charge is for. |
**spend_cents** | **int** |  |
**fee_cents** | **int** |  |
**final** | **bool** | True once the charge will not move; false while a true-up may still adjust it. |
**held_spend_cents** | **int** | Google: spend Google served above what can be billed so far. Cost above 2x the daily budget is never charged; other excess may be charged later in the month. | [optional]
**account_currency** | **string** | Non-USD accounts only: ISO 4217 currency of the ad account (&#x60;EUR&#x60; or &#x60;GBP&#x60;). | [optional]
**native_spend_cents** | **int** | Non-USD accounts only: cumulative day spend in the account&#39;s native currency cents. | [optional]
**fx_rate** | **float** | Non-USD accounts only: locked daily ECB reference rate (USD per 1 unit of &#x60;accountCurrency&#x60;, 0% pass-through). | [optional]
**fx_rate_date** | **\DateTime** | Non-USD accounts only: ECB publication date in force on the day. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
