# # RegisterOAuthClientRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**client_name** | **string** | Shown on the consent screen and in Connected apps. Cut to 200 characters. |
**redirect_uris** | **string[]** |  |
**token_endpoint_auth_method** | **string** |  | [optional] [default to 'none']
**grant_types** | **string[]** | Unknown values are ignored. Default [authorization_code]; refresh works either way. | [optional]
**response_types** | **string[]** |  | [optional]
**scope** | **string** | Space-separated scopes. Unknown scopes are refused. | [optional]
**logo_uri** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
