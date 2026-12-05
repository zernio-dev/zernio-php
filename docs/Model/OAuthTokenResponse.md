# # OAuthTokenResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**access_token** | **string** | Send as Authorization: Bearer. Starts with late_at_. |
**token_type** | **string** |  |
**expires_in** | **int** | Seconds until the access token expires (3600). |
**refresh_token** | **string** | Starts with late_rt_. Lasts 30 days and is replaced by a new one on every refresh. |
**scope** | **string** | Space-separated scopes the tokens carry. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
