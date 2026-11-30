# # GetAccountHealth200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**account_id** | **string** |  | [optional]
**platform** | **string** |  | [optional]
**integration_lane** | **string** | TikTok only. The TikTok integration the account is connected through: business (TikTok for Business, Accounts API) or developer (the original integration). Absent on other platforms. | [optional]
**send_cap** | [**\Zernio\Model\GetAccountHealth200ResponseSendCap**](GetAccountHealth200ResponseSendCap.md) |  | [optional]
**push** | **string** | Google and Microsoft only: state of the provider change-notification subscriptions behind &#x60;message.received&#x60; and &#x60;calendar.event.*&#x60;. &#x60;pending&#x60; means a granted area has no live subscription yet (retried every 6 hours), &#x60;failed&#x60; that renewals keep failing (reconnect the account). | [optional]
**mailbox** | [**\Zernio\Model\GetAccountHealth200ResponseMailbox**](GetAccountHealth200ResponseMailbox.md) |  | [optional]
**sent_items_sync** | **string** | Microsoft only: how mail sent from the user&#39;s own mail client reaches &#x60;message.sent&#x60;. &#x60;poll&#x60; while Microsoft will not give Zernio a working Sent Items subscription for this mailbox (read every 5 minutes), &#x60;push&#x60; otherwise. | [optional]
**username** | **string** |  | [optional]
**display_name** | **string** |  | [optional]
**status** | **string** | Overall health status | [optional]
**token_status** | [**\Zernio\Model\GetAccountHealth200ResponseTokenStatus**](GetAccountHealth200ResponseTokenStatus.md) |  | [optional]
**permissions** | [**\Zernio\Model\GetAccountHealth200ResponsePermissions**](GetAccountHealth200ResponsePermissions.md) |  | [optional]
**issues** | **string[]** | List of issues found | [optional]
**recommendations** | **string[]** | Actionable recommendations to fix issues | [optional]
**owner_user_id** | **string** | User id of the profile owner, not necessarily the team member who connected the account. | [optional]
**disconnect_reason** | **string** | Why the connection is broken or its token refresh is failing, from the most recent current cause. Null when the connection is healthy, including when the account is unhealthy for another reason (analytics, messaging restriction, missing analytics scopes, Meta phone status), or when no cause is stored. | [optional]
**disconnection_type** | **string** | intentional: deliberately disconnected by the user or by Zernio (for example a plan downgrade), not a token failure. unintentional: token expired or revoked, or an auth failure. Null when disconnectReason is null. | [optional]
**unhealthy_since** | **\DateTime** | When the earliest current stored cause was recorded (the start of the outage); for an intentional disconnect, when it was disconnected. Null when the connection is healthy, including when the account is unhealthy for another reason (analytics, messaging restriction, missing analytics scopes, Meta phone status), or when unknown. | [optional]
**provider_error** | [**\Zernio\Model\AuthProviderError**](AuthProviderError.md) |  | [optional]
**analytics_sync** | [**\Zernio\Model\GetAllAccountsHealth200ResponseAccountsInnerAnalyticsSync**](GetAllAccountsHealth200ResponseAccountsInnerAnalyticsSync.md) |  | [optional]
**analytics_off** | [**\Zernio\Model\AnalyticsOff**](AnalyticsOff.md) |  | [optional]
**inbound_activity** | [**\Zernio\Model\InboundActivity**](InboundActivity.md) |  | [optional]
**publishing_restriction** | [**\Zernio\Model\GetAllAccountsHealth200ResponseAccountsInnerPublishingRestriction**](GetAllAccountsHealth200ResponseAccountsInnerPublishingRestriction.md) |  | [optional]
**messaging_restriction** | [**\Zernio\Model\GetAccountHealth200ResponseMessagingRestriction**](GetAccountHealth200ResponseMessagingRestriction.md) |  | [optional]
**coexistence_history_sync** | [**\Zernio\Model\CoexistenceHistorySync**](CoexistenceHistorySync.md) |  | [optional]
**platform_connection** | [**\Zernio\Model\GetAccountHealth200ResponsePlatformConnection**](GetAccountHealth200ResponsePlatformConnection.md) |  | [optional]
**line_webhook** | [**\Zernio\Model\GetAccountHealth200ResponseLineWebhook**](GetAccountHealth200ResponseLineWebhook.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
