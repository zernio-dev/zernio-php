# # CreateMessagingAd201Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ad_type** | **string** |  |
**ad** | **object** | The persisted Ad document. |
**message** | **string** |  |
**recovered_writes** | [**\Zernio\Model\MetaRecoveredWritesInner[]**](MetaRecoveredWritesInner.md) | Meta only, present only when needed. Every object this request did not get confirmed by its first POST: found by name after Meta lost or failed its answer (&#x60;adopted&#x60;), or created by a second POST after a Meta 5xx (&#x60;repostedAfter&#x60;).  A re-POSTed object may have a twin from the first POST that Meta wrote late: check its parent for a duplicate name. Send &#x60;retryOnServerError: false&#x60; to never re-POST. | [optional]
**warnings** | **string[]** | Present when Meta created the ad set differently from the request:  - A multi-destination ad set (&#x60;destinations&#x60; including whatsapp) that Meta kept without the requested &#x60;whatsappPhoneNumber&#x60; in its promoted_object, which an existing ad set cannot change. A WhatsApp-only ad set returns no such warning, because every ad routes conversations by the number on its WhatsApp button. - The ad set joined a CBO campaign (&#x60;existingCampaignId&#x60;) whose own bid strategy applies, so a different &#x60;bidStrategy&#x60;, or a &#x60;roasAverageFloor&#x60; that strategy cannot take, was not applied. - An entry starting with &#x60;activation_failed:&#x60; when Meta refused the final switch to ACTIVE. Nothing was deleted; the entry names what was kept PAUSED and what was switched ACTIVE, and quotes Meta&#39;s error and the status calls that switch the PAUSED ones on later. - An entry starting with &#x60;Ignored fields&#x60; (POST /v1/ads/messaging): the request carried fields this endpoint does not accept, listed in &#x60;ignoredFields&#x60;. | [optional]
**ignored_fields** | **string[]** | POST /v1/ads/messaging only. Request fields this endpoint does not accept, so nothing was applied from them, top level or per creative (as &#x60;creatives[1].bodies&#x60;). A matching entry is added to &#x60;warnings&#x60;. The request still succeeds. | [optional]
**ads** | **object[]** | The persisted Ad documents (one per creative), all sharing the same &#x60;platformCampaignId&#x60; and &#x60;platformAdSetId&#x60;. |
**platform_campaign_id** | **string** |  |
**platform_ad_set_id** | **string** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
