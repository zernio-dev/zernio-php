# # AuthProviderError

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**code** | **string** | The most specific code: the first AADSTS code for Microsoft (for example AADSTS53003, blocked by Conditional Access), otherwise the OAuth error. |
**error** | **string** | The OAuth error, such as invalid_grant or interaction_required. |
**message** | **string** | The provider&#39;s error description, whitespace collapsed and cut to 500 characters. Microsoft&#39;s includes its trace and correlation IDs. |
**error_codes** | **int[]** | Microsoft only: every AADSTS code in the answer, as numbers. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
