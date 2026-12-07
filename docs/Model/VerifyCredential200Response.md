# # VerifyCredential200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**valid** | **bool** |  | [optional]
**user_id** | **string** |  | [optional]
**name** | **string** | Display name of the credential&#39;s owner. | [optional]
**email** | **string** | Email of the credential&#39;s owner. Null for an OAuth token whose grant lacks the email scope, unless the user approved it before 16 December 2026. Use GET /api/oauth/userinfo with the email scope to read it. | [optional]
**auth_type** | **string** |  | [optional]
**scope** | **string** | Granted OAuth scopes, space-separated. Null for API keys. | [optional]
**audience** | **string** | Resource the OAuth token was issued for (RFC 8707), for example https://mcp.zernio.com/mcp. Null for API keys and for tokens issued without one. | [optional]
**client_id** | **string** | OAuth client the token was issued to (its client_id). Null for API keys. | [optional]
**workspace_id** | **string** | The workspace the credential acts in: for an OAuth token, the one the user picked on the consent screen. Key your stored connection on userId and workspaceId. Null for a credential of an account with no workspace yet. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
