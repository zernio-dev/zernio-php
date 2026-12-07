# # WebhookPayloadManagedAds

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Stable webhook event ID: the dedupe key, also sent as the X-Zernio-Event-Id header. It follows the entity and the state the event reports, so the same state is never sent under two ids. |
**profiles** | [**\Zernio\Model\WebhookProfilesInner[]**](WebhookProfilesInner.md) | The profiles this event belongs to, each with the externalId you set on it (null when none is set). Use it to route the event to your tenant without storing Zernio profile ids.  Present on every event tied to a profile, absent on events that belong to none. Events spanning several profiles (a post published to accounts of different profiles) list each once. | [optional]
**test** | **bool** | Always true when present: only a sample sent by POST /v1/webhooks/test with an event carries it. Real deliveries never do. | [optional]
**event** | **string** |  |
**workspace_id** | **string** |  |
**enrollment_id** | **string** | The business&#39;s application (enrollment) for ad accounts by Zernio. A workspace can hold several businesses. |
**managed_ad_account_id** | **string** | The ad account by Zernio. Null for application and balance events. |
**platform** | **string** |  |
**platform_ad_account_id** | **string** | The ad account&#39;s id at Google (customer id) or Meta (&#x60;act_&#x60; id). |
**account_id** | **string** | The connected Zernio ads account, once the ad account is connected. |
**profile_id** | **string** |  |
**reason** | **string** | What happened and what to do, in a sentence for people. |
**application** | [**\Zernio\Model\WebhookPayloadManagedAdsApplication**](WebhookPayloadManagedAdsApplication.md) |  | [optional]
**account** | [**\Zernio\Model\WebhookPayloadManagedAdsAccount**](WebhookPayloadManagedAdsAccount.md) |  | [optional]
**pause_reason** | **string** | managed_ads.account.paused only. | [optional]
**pause_reasons** | **string[]** | managed_ads.account.paused only: every reason that applied. | [optional]
**resumed_from** | **string** | managed_ads.account.resumed only. | [optional]
**verification** | [**\Zernio\Model\WebhookPayloadManagedAdsVerification**](WebhookPayloadManagedAdsVerification.md) |  | [optional]
**balance** | [**\Zernio\Model\WebhookPayloadManagedAdsBalance**](WebhookPayloadManagedAdsBalance.md) |  | [optional]
**funding_url** | **string** | managed_ads.balance.low only: where to add funds. | [optional]
**ad** | [**\Zernio\Model\WebhookPayloadManagedAdsAd**](WebhookPayloadManagedAdsAd.md) |  | [optional]
**review** | [**\Zernio\Model\WebhookPayloadManagedAdsReview**](WebhookPayloadManagedAdsReview.md) |  | [optional]
**timestamp** | **\DateTime** | UTC time at which Zernio generated this event (set once when the event payload is built, before delivery is queued). Retries and redeliveries keep the original value, so it reflects the event, not the delivery attempt. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
