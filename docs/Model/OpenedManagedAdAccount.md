# # OpenedManagedAdAccount

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**state** | **string** |  |
**account** | [**\Zernio\Model\OpenedManagedAdAccountAccount**](OpenedManagedAdAccountAccount.md) |  |
**managed_by_zernio** | **bool** | Always true. |
**conversions** | [**\Zernio\Model\OpenedManagedAdAccountConversions**](OpenedManagedAdAccountConversions.md) |  | [optional]
**waiting_for** | **string** | &#x60;enrollment&#x60;: the workspace&#39;s application is not approved yet. &#x60;funding&#x60;: the request is saved. Add the amount in &#x60;message&#x60; to open the account automatically. &#x60;capacity&#x60;: queued, nothing needed now. &#x60;provisioning&#x60;: being created, usually minutes.  Without enough balance, &#x60;capacity&#x60; can change to &#x60;funding&#x60; when its turn comes. | [optional]
**taking_longer** | **bool** | True when opening takes longer than usual; &#x60;message&#x60; says so. | [optional]
**message** | **string** | The sentence to show. | [optional]
**enrollment** | [**\Zernio\Model\OpenedManagedAdAccountEnrollment**](OpenedManagedAdAccountEnrollment.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
