# # EnableVoiceOnNumber200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**enabled** | **bool** |  | [optional]
**phone_number** | **string** |  | [optional]
**pstn_forward_to** | **string** |  | [optional]
**sip_auth_username** | **string** | SIP digest auth username for a sip: forward destination, or null if not set. | [optional]
**sip_auth_password_configured** | **bool** | True when a SIP digest password is stored. The password itself is never returned. | [optional]
**ring_in_browser** | **bool** |  | [optional]
**recording_enabled** | **bool** |  | [optional]
**transcription_enabled** | **bool** |  | [optional]
**transcription_language** | **string** |  | [optional]
**voicemail_enabled** | **bool** |  | [optional]
**voicemail_greeting** | **string** |  | [optional]
**business_hours_enabled** | **bool** |  | [optional]
**business_hours_timezone** | **string** |  | [optional]
**business_hours** | [**\Zernio\Model\EnableVoiceOnNumber200ResponseBusinessHoursInner[]**](EnableVoiceOnNumber200ResponseBusinessHoursInner.md) |  | [optional]
**blocked_callers** | **string[]** |  | [optional]
**forward_caller_id** | **string** |  | [optional]
**ivr_enabled** | **bool** |  | [optional]
**ivr_prompt** | **string** |  | [optional]
**ivr_options** | [**\Zernio\Model\EnableVoiceOnNumber200ResponseIvrOptionsInner[]**](EnableVoiceOnNumber200ResponseIvrOptionsInner.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
