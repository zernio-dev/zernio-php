# # OAuthClientRegistration

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**client_id** | **string** | Starts with late_cid_. |
**client_name** | **string** |  |
**client_secret** | **string** | Shown once. Enforced at the token and revocation endpoints when token_endpoint_auth_method is client_secret_post or client_secret_basic. For a public client (none) it is returned for compatibility and never checked: do not rely on it. |
**client_id_issued_at** | **int** | Unix seconds. |
**client_secret_expires_at** | **int** | 0 (never expires). |
**redirect_uris** | **string[]** |  |
**grant_types** | **string[]** |  |
**response_types** | **string[]** |  |
**token_endpoint_auth_method** | **string** |  |
**scope** | **string** | Space-separated scopes the client may request. |
**logo_uri** | **string** | Present when the logo was kept (see the request field). | [optional]
**registration_access_token** | **string** | Shown once. Authenticates DELETE on registration_client_uri (RFC 7592). Absent on a shared client. | [optional]
**registration_client_uri** | **string** | https://zernio.com/api/oauth/register/{client_id}. Absent on a shared client. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
