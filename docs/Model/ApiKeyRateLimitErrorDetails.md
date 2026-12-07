# # ApiKeyRateLimitErrorDetails

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**current_count** | **int** | Requests counted in the current window. |
**limit** | **int** | Requests allowed in the window. |
**retry_after_seconds** | **int** | The same value as &#x60;Retry-After&#x60;. |
**scope** | **string** | The route limit that was reached, when it is tighter than the key limit. | [optional]
**window** | **string** | That route limit&#39;s window, for example &#x60;1 m&#x60;. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
