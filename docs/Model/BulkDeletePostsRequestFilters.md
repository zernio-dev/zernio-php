# # BulkDeletePostsRequestFilters

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**status** | **string** | A post status, such as &#x60;draft&#x60;, &#x60;scheduled&#x60; or &#x60;failed&#x60;, or a comma-separated list of them. | [optional]
**platform** | **string** |  | [optional]
**profile_id** | **string** | A profile id, or a comma-separated list of them. | [optional]
**created_by** | **string** | The user ID that created the posts. | [optional]
**date_from** | **string** | Scheduled on or after this date (&#x60;YYYY-MM-DD&#x60; or ISO 8601). | [optional]
**date_to** | **string** | Scheduled on or before this date (&#x60;YYYY-MM-DD&#x60; or ISO 8601). | [optional]
**timezone** | **string** | IANA timezone for &#x60;dateFrom&#x60; and &#x60;dateTo&#x60;. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
