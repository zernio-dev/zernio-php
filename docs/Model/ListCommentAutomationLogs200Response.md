# # ListCommentAutomationLogs200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**success** | **bool** |  | [optional]
**logs** | [**\Zernio\Model\CommentAutomationLog[]**](CommentAutomationLog.md) |  | [optional]
**pagination** | [**\Zernio\Model\ListWorkspaces200ResponsePagination**](ListWorkspaces200ResponsePagination.md) |  | [optional]
**content_not_retained** | **bool** | Present, and true, when the owner keeps no comment content: the logs and miss samples carry no comment text. | [optional]
**misses** | [**\Zernio\Model\ListCommentAutomationLogs200ResponseMisses**](ListCommentAutomationLogs200ResponseMisses.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
