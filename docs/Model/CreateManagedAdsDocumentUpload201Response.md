# # CreateManagedAdsDocumentUpload201Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**upload_url** | **string** | PUT the file here with the &#x60;Content-Type&#x60; header set to &#x60;contentType&#x60;. |
**document_key** | **string** | Send this to &#x60;POST&#x60; or &#x60;PATCH /v1/ads/managed/enrollment&#x60; once uploaded. |
**content_type** | **string** |  |
**max_bytes** | **int** | The largest file accepted, in bytes (10 MB). |
**expires_in** | **int** | Seconds the link stays valid. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
