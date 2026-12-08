# # GetAdSpendStatement200ResponseAccountsInnerDaysInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**day** | **\DateTime** | The account&#39;s local day the charge is for. |
**spend_cents** | **int** |  |
**fee_cents** | **int** |  |
**final** | **bool** | True once the charge will not move; false while a true-up may still adjust it. |
**held_spend_cents** | **int** | Google: spend Google served above what can be billed so far. Cost above 2x the daily budget is never charged; other excess may be charged later in the month. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
