# # PostPlatformError

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**code** | **int** | Numeric platform error code, when the platform sent one (Meta error code or TikTok Business API code). | [optional]
**subcode** | **int** | Meta error_subcode, when Meta sent one. | [optional]
**reason** | **string** | Machine-readable failure reason returned by the platform (for example TikTok fail_reason such as spam_risk or file_format_check_failed). | [optional]
**publish_id** | **string** | Platform publish or upload id for the failed attempt (TikTok publish_id / share_id), when available. | [optional]
**request_id** | **string** | Platform request or log id (TikTok request_id / X-Tt-Logid) to quote in platform support tickets, when available. | [optional]
**message** | **string** | The platform&#39;s raw error message or media processing status text. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
