# # GetAdSpendStatement200ResponseAccountsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**managed_ad_account_id** | **string** |  |
**enrollment_id** | **string** | The business the account was opened for. |
**spend_cents** | **int** |  |
**fee_cents** | **int** |  |
**account_currency** | **string** | Non-USD accounts only: ISO 4217 currency of the ad account (&#x60;EUR&#x60; or &#x60;GBP&#x60;). | [optional]
**native_spend_cents** | **int** | Non-USD accounts only: total media spend in the period in the account&#39;s native currency cents. | [optional]
**days** | [**\Zernio\Model\GetAdSpendStatement200ResponseAccountsInnerDaysInner[]**](GetAdSpendStatement200ResponseAccountsInnerDaysInner.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
