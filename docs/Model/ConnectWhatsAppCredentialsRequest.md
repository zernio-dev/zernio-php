# # ConnectWhatsAppCredentialsRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**profile_id** | **string** | Your Zernio profile ID |
**access_token** | **string** | Permanent System User access token from Meta Business Suite |
**waba_id** | **string** | WhatsApp Business Account ID from Meta |
**phone_number_id** | **string** | Phone Number ID from Meta WhatsApp Manager |
**pin** | **string** | The 6-digit two-step verification PIN set on the number. Required if you enabled two-step verification for it, otherwise Meta rejects the Cloud API registration with error 133005 and the number cannot send messages. | [optional]
**oauth_app_id** | **string** | The issuing WhatsApp app&#39;s Zernio ID (see /v1/connect/oauth-apps). Zernio verifies webhook signatures with that app&#39;s secret. Without oauthAppId, Zernio authenticates the callback with a signed WABA-specific URL and filters events by WABA ID without verifying the Meta app&#39;s body signature. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
