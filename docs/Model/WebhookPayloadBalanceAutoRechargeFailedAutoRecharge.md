# # WebhookPayloadBalanceAutoRechargeFailedAutoRecharge

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**attempt** | **int** | Zero-based attempt counter for this auto top-up charge. |
**failure_kind** | **string** | Category of card failure: declined, no_card, or card_verification. |
**decline_code** | **string** | Stripe decline code when available (null for missing card or fraud blocks). |
**reason** | **string** | Human-readable summary of why the charge failed. |
**retry_count** | **int** | Consecutive failed card attempts in this streak. |
**next_retry_at** | **\DateTime** | UTC time of the next scheduled backoff retry, or null when auto top-up was turned off. |
**disabled** | **bool** | True when this failure turned auto top-up off (&#x60;payment_failed&#x60;), false while backoff retries remain. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
