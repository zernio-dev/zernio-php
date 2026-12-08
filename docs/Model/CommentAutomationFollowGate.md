# # CommentAutomationFollowGate

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**message** | **string** | Confirmation DM sent when whenUnknown&#x3D;verify or tapToUnlock&#x3D;true. The default copy asks for a follow under whenUnknown&#x3D;verify and only for the tap under tapToUnlock. | [optional]
**button_label** | **string** | Confirm button label. Defaults to \&quot;I&#39;m following\&quot; (whenUnknown&#x3D;verify) or \&quot;Unlock\&quot; (tapToUnlock). | [optional]
**profile_button_label** | **string** | Optional. When set, the follow gate DM and the not-following message with the confirm button also carry a URL button with this label that opens the connected Instagram account&#39;s profile. Omit for the confirm button only. Instagram only. | [optional]
**not_following_message** | **string** | Sent to a commenter we know does not follow (followerStatus&#x3D;follower), and after a confirm tap that does not unlock the DM.  - When following would unlock it, the message carries the confirm button so they can re-check once they follow. Above 640 characters it goes out as plain text without the button. - Omit to stay silent on a keyword comment. A confirm tap always gets an answer (a default message is used). | [optional]
**not_following_button_label** | **string** | Optional. Labels the confirm button on the not-following messages (the one sent to a known non-follower and every one after a tap that does not unlock the DM), so it can read differently from the first gate DM&#39;s &#x60;buttonLabel&#x60;, e.g. \&quot;I followed\&quot;. Omit to use &#x60;buttonLabel&#x60; on every message. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
