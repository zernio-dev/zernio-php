# # GetTikTokCreatorInfo200ResponseCreator

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**nickname** | **string** | Creator display name | [optional]
**avatar_url** | **string** | Creator avatar URL | [optional]
**is_verified** | **bool** | Whether the creator is verified | [optional]
**can_post_more** | **bool** | False while a recorded restriction blocks publishing now: the last 3 publishes failed with the same account-level error (such as a ban) and the latest was under 24 hours ago. When TikTok itself says the creator cannot post more, the request fails with rate_limited instead. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
