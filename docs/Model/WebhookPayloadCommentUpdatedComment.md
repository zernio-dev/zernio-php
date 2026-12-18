# # WebhookPayloadCommentUpdatedComment

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Platform comment ID |
**post_id** | **string** | Internal post ID (null for posts not published through Zernio) |
**platform_post_id** | **string** | Platform&#39;s post ID |
**platform** | **string** | &#x60;facebook&#x60; or &#x60;tiktok&#x60;. |
**text** | **string** | Comment text. After an edit it is the new text. A hide or unhide event can carry no text, and then it is empty. |
**author** | [**\Zernio\Model\WebhookPayloadCommentUpdatedCommentAuthor**](WebhookPayloadCommentUpdatedCommentAuthor.md) |  |
**created_at** | **\DateTime** | Absent when the platform&#39;s event carries no creation time. | [optional]
**is_reply** | **bool** | Absent when the platform&#39;s event does not say. | [optional]
**parent_comment_id** | **string** |  |
**change** | **string** | &#x60;edited&#x60; on Facebook only: TikTok comments cannot be edited. |
**is_hidden** | **bool** | Whether the comment is hidden after this change. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
