# # ListPaymentMethods200ResponsePaymentMethodsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The payment method (&#x60;pm_...&#x60;). Pass it as &#x60;paymentMethodId&#x60; to &#x60;POST /v1/balance/top-ups&#x60;. |
**brand** | **string** | Card brand, for example &#x60;visa&#x60;. &#x60;link&#x60; for a Stripe Link wallet. |
**last4** | **string** |  |
**exp_month** | **int** |  |
**exp_year** | **int** |  |
**link_email** | **string** | The email of a Stripe Link wallet. Absent or null for a card. | [optional]
**is_default** | **bool** | The card charged when no &#x60;paymentMethodId&#x60; is given. |
**payer_wallet** | **bool** | True for the card on the payer&#39;s own wallet that pays a workspace paid from it. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
