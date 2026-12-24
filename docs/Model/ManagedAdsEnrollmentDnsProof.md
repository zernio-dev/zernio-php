# # ManagedAdsEnrollmentDnsProof

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**domain** | **string** | The business domain to add the TXT record to. |
**token** | **string** | The exact DNS TXT record value to add. |
**expires_at** | **\DateTime** | When the 72-hour verification window ends. |
**verified_at** | **\DateTime** | When the TXT record was verified, or null while waiting. |
**checked_at** | **\DateTime** | When Zernio last checked DNS for this record, or null before the first check. |
**lookup_failed** | **bool** | True when the last DNS lookup hit a temporary resolver error instead of a missing record. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
