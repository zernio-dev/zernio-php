# # ListInboxConversations200ResponseDataInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Opaque conversation identifier. Pass it back verbatim to any /v1/inbox/conversations/{conversationId} route; do not assume a fixed format. | [optional]
**platform** | **string** |  | [optional]
**account_id** | **string** |  | [optional]
**account_username** | **string** |  | [optional]
**page_id** | **string** | The bare Facebook Page id behind the account, for Facebook and Instagram connected through Facebook Login. Null when the account has no Facebook Page. | [optional]
**participant_id** | **string** |  | [optional]
**participant_name** | **string** |  | [optional]
**content_not_retained** | **bool** | True when this team does not retain content, so the content fields of this row are null. Identifiers and metadata stay. | [optional]
**participant_picture** | **string** | Avatar URL, or null when none is known. Instagram serves a signed CDN link that expires after a few days. An expired or missing Instagram picture is re-fetched when the conversation is listed (at most every 6 hours per participant), so a refreshed link may appear on the next read. | [optional]
**participant_verified_type** | **string** | X verified badge type. Only present for X conversations. | [optional]
**business_scoped_user_id** | **string** | WhatsApp only. Meta business-scoped user ID (BSUID), the stable identity anchor; present when Meta has sent it for this participant. | [optional]
**whatsapp_username** | **string** | WhatsApp only. The participant&#39;s WhatsApp username (e.g. &#x60;jane.shop&#x60;, no leading @). Not a stable identifier, because users can change it: useful for display, not recommended as an identity anchor. Captured from inbound messages, so older threads fill in on their next inbound. | [optional]
**last_message** | **string** |  | [optional]
**updated_time** | **\DateTime** |  | [optional]
**updated_at** | **\DateTime** | When Zernio last wrote this conversation (a new message, a status change, participant details). The key &#x60;updatedSince&#x60; filters and orders on. Absent on a conversation read live from the platform. | [optional]
**status** | **string** |  | [optional]
**unread_count** | **int** | Number of unread incoming messages, capped at 1000. Read from a replica, so it can trail a conversation you just marked read by a few seconds. | [optional]
**thread_control** | **string** | Present once a handover has touched the thread (WhatsApp, Facebook, Instagram). ai_agent: Meta Business Agent answers (WhatsApp) and new inbound arrive flagged metadata.standby; app: you hold control; other: another app does (a WhatsApp partner, or a Messenger / Instagram receiver such as Page Inbox). Change it with POST /v1/inbox/conversations/{conversationId}/thread-control. | [optional]
**folder** | **string** | Present only on items listed with folder&#x3D;requests: a Message Request the account has not accepted yet. | [optional]
**is_group** | **bool** | iMessage only, true for a group thread. Manage it through the /v1/imessage/groups/{conversationId} endpoints. | [optional]
**url** | **string** | Direct link to open the conversation on the platform (if available) | [optional]
**instagram_profile** | [**\Zernio\Model\ListInboxConversations200ResponseDataInnerInstagramProfile**](ListInboxConversations200ResponseDataInnerInstagramProfile.md) |  | [optional]
**metadata** | [**\Zernio\Model\InboxConversationAdMetadata**](InboxConversationAdMetadata.md) |  | [optional]
**ad_attribution** | [**\Zernio\Model\ConversationAdAttribution**](ConversationAdAttribution.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
