# # CommentAutomationActions

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**like_comment** | **bool** | Like the comment as the account. Facebook always; Instagram only for accounts connected through Facebook Login and allowlisted for likes while Meta reviews the permission. Otherwise the like is skipped and logged. | [optional]
**hide_comment** | **bool** | Hide the comment once the first DM has been attempted, so the private reply is never sent to an already hidden comment. | [optional]
**send_checkout** | [**\Zernio\Model\CommentAutomationSendCheckoutAction**](CommentAutomationSendCheckoutAction.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
