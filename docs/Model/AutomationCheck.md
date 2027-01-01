# # AutomationCheck

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**automation_id** | **string** |  |
**checked_at** | **\DateTime** |  |
**outcome** | **string** | &#x60;paused&#x60;: the team used its free automation runs with no payment method on file, so the check did not run. &#x60;error&#x60; says why. |
**evaluated** | **int** | Posts judged. |
**old_numbers_from** | **\DateTime** | When the numbers were last read from the ad network. Present only when that was over 24 hours before the check: such numbers count as unknown, except for a pause on spend, impressions or clicks already past their limit. | [optional]
**subjects** | [**\Zernio\Model\AdRuleAutomationCheckSubjectsInner[]**](AdRuleAutomationCheckSubjectsInner.md) |  |
**actions** | [**\Zernio\Model\ScheduledAutomationCheckActionsInner[]**](ScheduledAutomationCheckActionsInner.md) |  |
**notification** | [**\Zernio\Model\AdRuleAutomationCheckNotification**](AdRuleAutomationCheckNotification.md) |  |
**error** | **string** | DM error message when status is failed, or the reason when it is skipped. |
**event** | **string** |  |
**event_id** | **string** |  |
**subject** | [**\Zernio\Model\EventAutomationCheckSubject**](EventAutomationCheckSubject.md) |  |
**facts** | **array<string,mixed>** | The event&#39;s facts as the trigger read them, keyed by fact name. Recorded only for an automation with no steps (one that only records each event).  Null for an automation with steps, whose filter results show the facts it compared, and on checks recorded before facts were kept. Content facts are null for a team that keeps no content. |
**filter** | [**\Zernio\Model\AutomationFactResult[]**](AutomationFactResult.md) |  |
**analytics_synced_at** | **\DateTime** | The oldest analytics sync among the posts judged: their numbers are as of then. |
**matched** | [**\Zernio\Model\ScheduledAutomationCheckMatchedInner[]**](ScheduledAutomationCheckMatchedInner.md) | Up to 20 matching posts. |
**comment_id** | **string** |  |
**commenter_id** | **string** |  |
**commenter_name** | **string** |  | [optional]
**commenter_username** | **string** |  | [optional]
**comment_text** | **string** |  | [optional]
**source** | **string** | Which door triggered this send. Null on rows written before this field existed (all of those are comment-triggered). | [optional]
**status** | **string** | DM outcome:  - &#39;pending&#39;: the automation has a dmDelaySeconds and the response is queued but not sent yet. - &#39;gated&#39;: the follow-gate confirmation DM went out and we are waiting for the tap. It flips to &#39;sent&#39; or &#39;skipped&#39; when they tap. - &#39;skipped&#39;: also covers repeatPolicy, cooldown and dedupeSameTextHours suppressions, with the reason in error. |
**audience_outcome** | **string** | How the audience rule resolved. Null on automations without one. | [optional]
**gate_button_status** | **string** | Whether the follow-gate button reached the commenter: &#39;rejected&#39; &#x3D; Meta refused the gate DM, &#39;omitted&#39; &#x3D; the prompt went out as plain text because it was over 640 characters. Null when no gate DM was sent. | [optional]
**commenter_is_follower** | **bool** | Follow relationship at decision time. Null when Instagram would not tell us (the commenter never messaged the account). | [optional]
**commenter_follower_count** | **int** |  | [optional]
**gate_resolved_at** | **\DateTime** | When the follow-gate tap was claimed. | [optional]
**platform_error** | [**\Zernio\Model\CommentAutomationLogPlatformError**](CommentAutomationLogPlatformError.md) |  | [optional]
**private_reply_consumed** | **bool** | True when the failed send spent the comment&#39;s single private reply (Instagram subcode 1545133 or 2534023, or Meta code 10900 on Instagram and Facebook), the same rule as &#x60;details.privateReplyConsumed&#x60; on the private-reply endpoint. Null on direct DMs and on rows written before this field existed. | [optional]
**comment_reply_status** | **string** | Outcome of the optional public reply on the triggering comment. With publicReplyPolicy after_dm, &#39;skipped&#39; if no commentReply was configured or if the DM failed (the public reply is not attempted in that case). | [optional]
**comment_reply_error** | **string** | Public-reply error message if commentReplyStatus is failed | [optional]
**public_reply_posted_at** | **\DateTime** | When the public reply was posted. Null when it was not. | [optional]
**like_skipped** | **string** | Why actions.likeComment did not like the comment. Null when it did or was not configured. | [optional]
**hide_skipped** | **string** | Why actions.hideComment did not hide the comment. Null when it did or was not configured. | [optional]
**media_error** | **string** | Why the dmMedia follow-up was not delivered. The DM itself still counts as sent. | [optional]
**next_due_at** | **\DateTime** | When the next queued send fires. Present only while something is still pending. | [optional]
**clicked_at** | **\DateTime** | This recipient&#39;s first click on a tracked link (what uniqueClicks counts). | [optional]
**click_count** | **int** | This recipient&#39;s total clicks on tracked links. | [optional]
**created_at** | **\DateTime** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
