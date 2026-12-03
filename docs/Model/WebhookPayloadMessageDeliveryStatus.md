# # WebhookPayloadMessageDeliveryStatus

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**test** | **bool** | Always true when present: only a sample sent by POST /v1/webhooks/test with an event carries it. Real deliveries never do. | [optional]
**truncated** | **bool** | Always true when present: the payload was over the delivery size limit (about 125 KB), so its longest text fields, such as an email body, were cut to fit. Fetch the full resource by its id for the cut text. | [optional]
**id** | **string** | Stable webhook event ID: the dedupe key, also sent as the X-Zernio-Event-Id header and identical on every retry and redelivery. It identifies the event only, never an account or other resource. |
**profiles** | [**\Zernio\Model\WebhookProfilesInner[]**](WebhookProfilesInner.md) | The profiles this event belongs to, each with the externalId you set on it (null when none is set). Use it to route the event to your tenant without storing Zernio profile ids.  Present on every event tied to a profile, absent on events that belong to none. Events spanning several profiles (a post published to accounts of different profiles) list each once. | [optional]
**event** | **string** |  |
**message** | [**\Zernio\Model\InboxWebhookMessage**](InboxWebhookMessage.md) |  |
**status_at** | **\DateTime** | When the platform reported this status. |
**error** | [**\Zernio\Model\WebhookPayloadMessageDeliveryStatusError**](WebhookPayloadMessageDeliveryStatusError.md) |  | [optional]
**pricing** | [**\Zernio\Model\WhatsAppMessagePricing**](WhatsAppMessagePricing.md) |  | [optional]
**billing_conversation** | [**\Zernio\Model\WhatsAppBillingConversation**](WhatsAppBillingConversation.md) |  | [optional]
**conversation** | [**\Zernio\Model\InboxWebhookConversation**](InboxWebhookConversation.md) |  |
**account** | [**\Zernio\Model\InboxWebhookAccount**](InboxWebhookAccount.md) |  |
**timestamp** | **\DateTime** | UTC time at which Zernio generated this event (set once when the event payload is built, before delivery is queued). Retries and redeliveries keep the original value, so it reflects the event, not the delivery attempt. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
