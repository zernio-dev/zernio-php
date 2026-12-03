# # WebhookPayloadEmailThreadReplied

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**profiles** | [**\Zernio\Model\WebhookProfilesInner[]**](WebhookProfilesInner.md) | The profiles this event belongs to, each with the externalId you set on it (null when none is set). Use it to route the event to your tenant without storing Zernio profile ids.  Present on every event tied to a profile, absent on events that belong to none. Events spanning several profiles (a post published to accounts of different profiles) list each once. | [optional]
**test** | **bool** | Always true when present: only a sample sent by POST /v1/webhooks/test with an event carries it. Real deliveries never do. | [optional]
**truncated** | **bool** | Always true when present: the payload was over the delivery size limit (about 125 KB), so its longest text fields, such as an email body, were cut to fit. Fetch the full resource by its id for the cut text. | [optional]
**event** | **string** |  |
**account** | [**\Zernio\Model\WebhookPayloadCalendarEventAccount**](WebhookPayloadCalendarEventAccount.md) |  |
**email** | [**\Zernio\Model\WebhookEmailTrackedMessage**](WebhookEmailTrackedMessage.md) |  |
**reply** | [**\Zernio\Model\WebhookPayloadEmailThreadRepliedReply**](WebhookPayloadEmailThreadRepliedReply.md) |  |
**timestamp** | **\DateTime** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
