# # CreateHostedTopupRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**funding_key** | **string** | One per payment attempt. Resend the same body with the same key to read where it stands. |
**amount_cents** | **int** | Amount to credit to your balance, in cents: $5 to $100,000. Tax is charged on top. |
**expected_total_cents** | **int** | The &#x60;totalCents&#x60; from &#x60;POST /v1/balance/top-ups/preview&#x60;. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
