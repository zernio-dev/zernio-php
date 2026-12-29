# # CreateStandaloneAd201ResponseOneOf

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**ad** | [**\Zernio\Model\SingleAdWithIssues**](SingleAdWithIssues.md) |  |
**applied_defaults** | [**\Zernio\Model\AdAppliedDefaults**](AdAppliedDefaults.md) |  | [optional]
**message** | **string** |  | [optional]
**recovered_writes** | [**\Zernio\Model\MetaRecoveredWritesInner[]**](MetaRecoveredWritesInner.md) | Meta only, present only when needed. Every object this request did not get confirmed by its first POST: found by name after Meta lost or failed its answer (&#x60;adopted&#x60;), or created by a second POST after a Meta 5xx (&#x60;repostedAfter&#x60;).  A re-POSTed object may have a twin from the first POST that Meta wrote late: check its parent for a duplicate name. Send &#x60;retryOnServerError: false&#x60; to never re-POST. | [optional]
**managed_review** | [**\Zernio\Model\ManagedAdReview**](ManagedAdReview.md) |  | [optional]
**warnings** | **string[]** | Meta, Google Search and TikTok, present only when needed. The create itself succeeded.  - Google Search: a &#x60;business_name_not_attached:&#x60;, &#x60;business_logo_not_attached:&#x60; or &#x60;business_identity_not_attached:&#x60; entry names the &#x60;businessName&#x60; or &#x60;images.logo&#x60; left off the new campaign and quotes the reason (Google&#39;s refusal, a logo that fails the checks, a name over 25 characters, or a create joining an existing campaign). - &#x60;tiktok_daily_budget_is_weekly_average:&#x60; (TikTok): Zernio created the request as Smart+, where TikTok can spend up to 125% of the daily budget on one day.  An &#x60;activation_failed:&#x60; entry means Meta refused the final switch to ACTIVE. The entry names what was kept PAUSED (the ad, plus its ad set or campaign when Meta refused those) and what was switched ACTIVE, and quotes Meta&#39;s error and the status calls that switch the PAUSED ones on later.  Meta ads with &#x60;translations&#x60; and &#x60;video.id&#x60;: &#x60;uploaded_video_refused:&#x60; means Meta refused the video, so it is an image ad with &#x60;video.thumbnailUrl&#x60;. &#x60;uploaded_video_unused:&#x60; names the media you also sent that took the video&#39;s place. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
