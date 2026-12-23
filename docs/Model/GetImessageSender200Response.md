# # GetImessageSender200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**success** | **bool** |  | [optional]
**sender** | [**\Zernio\Model\ImessageSenderLifecycle**](ImessageSenderLifecycle.md) |  | [optional]
**health** | [**\Zernio\Model\GetImessageSender200ResponseHealth**](GetImessageSender200ResponseHealth.md) |  | [optional]
**imessage_link** | **string** | Provider-hosted opt-in page for this sender (opens Messages on any Apple device); null until the sender is active or when the provider cannot report it. | [optional]
**auto_presence** | **string** | What a contact sees as soon as their message arrives: off (nothing), read, or typing, which also marks the conversation read. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
