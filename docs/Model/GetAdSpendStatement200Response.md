# # GetAdSpendStatement200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**currency** | **string** |  |
**from** | **\DateTime** |  |
**to** | **\DateTime** |  |
**fee_bps** | **int** | The Zernio fee on media spend, in basis points. Current managed ad spend has no platform fee. |
**spend_cents** | **int** | Media spend charged in the period. |
**fee_cents** | **int** | Zernio fee charged in the period. |
**accounts** | [**\Zernio\Model\GetAdSpendStatement200ResponseAccountsInner[]**](GetAdSpendStatement200ResponseAccountsInner.md) |  |
**businesses** | [**\Zernio\Model\GetAdSpendStatement200ResponseBusinessesInner[]**](GetAdSpendStatement200ResponseBusinessesInner.md) | The same charges added up per business (application): one balance pays for every business of the workspace. |
**owed_currency** | **string** | Only with &#x60;currency: usd&#x60;. | [optional]
**owed_cents** | **int** | Only with &#x60;currency: usd&#x60;: what the balance is below zero now. | [optional]
**owed_explanation** | **string** | Only with &#x60;currency: usd&#x60;: the sentence to show while something is owed. | [optional]
**pagination** | [**\Zernio\Model\GetManagedAdsEnrollment200ResponsePagination**](GetManagedAdsEnrollment200ResponsePagination.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
