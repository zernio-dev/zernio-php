# # WebhookPayloadWhatsAppAccountHealthUpdatedHealth

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**source** | **string** | &#x60;status_check&#x60; is Zernio&#39;s periodic read of every number (each number about every 16 hours). &#x60;number_info&#x60; is a live read of the number&#39;s info through the API. |
**changed** | **string[]** | Which parts of the health changed in this event. |
**send_blocked** | **bool** | True when Meta blocks the number from starting new conversations (&#x60;health_status.can_send_message&#x60; is BLOCKED). A limited number is not blocked. |
**previous_send_blocked** | **bool** |  |
**send_block_reasons** | **string[]** | The reasons Meta gives for the block. Empty when the number is not blocked. |
**send_block_solution** | **string** | Meta&#39;s suggested fix for the block. Null when the number is not blocked or Meta gives none. |
**phone_status** | **string** | The number&#39;s status on Meta, for example CONNECTED, FLAGGED, RESTRICTED, BANNED, DISCONNECTED. |
**previous_phone_status** | **string** |  |
**inbound_reaches_zernio** | **bool** | False when Meta reports that incoming messages for this number no longer reach Zernio&#39;s app. |
**previous_inbound_reaches_zernio** | **bool** |  |
**display_phone_number** | **string** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
