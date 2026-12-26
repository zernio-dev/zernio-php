# # DeleteAccount200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**message** | **string** |  | [optional]
**purged** | **bool** | Present with purge&#x3D;true. True if this request deleted the connection. Retained records and files can remain. | [optional]
**grace_period_ends_at** | **\DateTime** | When the grace period ends. Cleanup can delete the connection after this time unless you reconnect. Absent with purge&#x3D;true. | [optional]
**warning** | [**\Zernio\Model\DeleteAccount200ResponseWarning**](DeleteAccount200ResponseWarning.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
