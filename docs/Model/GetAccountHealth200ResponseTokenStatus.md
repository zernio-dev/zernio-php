# # GetAccountHealth200ResponseTokenStatus

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**valid** | **bool** | Whether the token is valid | [optional]
**expires_at** | **\DateTime** | When the stored access token expires. Zernio renews most tokens itself, so a near or past date alone does not mean the account must be reconnected: read &#x60;valid&#x60; and &#x60;issues&#x60;. | [optional]
**expires_in** | **string** | Human-readable time until expiry, such as &#x60;3 days&#x60;, or &#x60;Never expires&#x60;, &#x60;Auto-refreshes&#x60; (Zernio renews a short-lived token itself), &#x60;No expiry&#x60; or &#x60;Uses the parent account&#39;s token&#x60;. Absent when &#x60;valid&#x60; is false. | [optional]
**needs_refresh** | **bool** | Whether the token has expired or is close to it, within a margin that depends on the platform. It does not mean the account must be reconnected. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
