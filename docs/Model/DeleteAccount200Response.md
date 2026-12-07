# # DeleteAccount200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**message** | **string** |  | [optional]
**purged** | **bool** | Present with purge&#x3D;true: whether the account and its data were deleted. False only when the account was reconnected before the delete. | [optional]
**grace_period_ends_at** | **\DateTime** | When the account is deleted for good unless reconnected. Absent with purge&#x3D;true. | [optional]
**warning** | [**\Zernio\Model\DeleteAccount200ResponseWarning**](DeleteAccount200ResponseWarning.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
