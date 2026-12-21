# # OpenedManagedAdAccountAccount

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The ad account by Zernio&#39;s id (&#x60;managedAdAccountId&#x60;). |
**enrollment_id** | **string** | The business (application) the account was opened for. | [optional]
**account_id** | **string** | The ads account id to use with the other ads endpoints. Null until the account is open. |
**platform** | **string** |  |
**ad_account_id** | **string** | The ad account id on the network. Null until it is created. |
**name** | **string** |  |
**status** | [**\Zernio\Model\ManagedAdAccountStatus**](ManagedAdAccountStatus.md) |  |
**currency** | **string** |  |
**time_zone** | **string** |  |
**fee_bps** | **int** | The Zernio fee on media spend, in basis points. Current managed ad spend has no platform fee. |
**created_at** | **\DateTime** |  |
**page_connection** | [**\Zernio\Model\ManagedPageConnection**](ManagedPageConnection.md) |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
