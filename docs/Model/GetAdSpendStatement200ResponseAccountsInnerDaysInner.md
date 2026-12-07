# # GetAdSpendStatement200ResponseAccountsInnerDaysInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**day** | **\DateTime** | The account&#39;s local day the charge is for. |
**spend_cents** | **int** |  |
**fee_cents** | **int** |  |
**final** | **bool** | True once the charge will not move; false while a true-up may still adjust it. |
**held_spend_cents** | **int** | Google: cost Google served that day above what it bills (past twice the daily budget, or the month&#39;s limit). Google covers it, so it is never charged to your balance. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
