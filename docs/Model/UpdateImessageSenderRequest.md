# # UpdateImessageSenderRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**display_name** | **string** |  | [optional]
**contact** | [**\Zernio\Model\UpdateImessageSenderRequestContact**](UpdateImessageSenderRequestContact.md) |  | [optional]
**call_forwarding_number** | **string** | E.164 number (leading +) that calls to this sender ring through to, in the same country as the sender. null turns forwarding off. | [optional]
**auto_presence** | **string** | What a contact sees as soon as their message arrives: off (nothing), read, or typing, which also marks the conversation read. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
