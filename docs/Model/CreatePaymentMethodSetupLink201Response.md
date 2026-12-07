# # CreatePaymentMethodSetupLink201Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**url** | **string** | Stripe&#39;s page where the person saves the card. |
**session_id** | **string** | The Stripe Checkout Session (&#x60;cs_...&#x60;). Read where it stands with &#x60;GET /v1/billing/payment-methods/setup-link/{sessionId}&#x60;. |
**expires_at** | **\DateTime** | When the link stops working. |
**make_default** | **bool** | Whether the saved card will become the default card. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
