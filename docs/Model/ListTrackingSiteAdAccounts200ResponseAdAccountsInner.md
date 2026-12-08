# # ListTrackingSiteAdAccounts200ResponseAdAccountsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**account_id** | **string** | The connected account (connection) id. |
**platform** | **string** | Such as &#x60;metaads&#x60;, &#x60;googleads&#x60; or &#x60;tiktokads&#x60;. |
**ad_account_id** | **string** | The ad account on the platform. Null for a connection with no ad account level. |
**name** | **string** |  |
**destinations** | [**\Zernio\Model\ListTrackingSiteAdAccounts200ResponseAdAccountsInnerDestinationsInner[]**](ListTrackingSiteAdAccounts200ResponseAdAccountsInnerDestinationsInner.md) |  |
**can_create** | **bool** | Whether Zernio can create a purchase destination on this account (&#x60;newDestination&#x60; on link). |
**picked** | **bool** | The ad account chosen for its connection, or the connection&#39;s only one. |
**error** | **string** | Why its destinations could not be read. Reconnect the account, then retry. | [optional]
**delivery_problem** | **string** | Why the profile&#39;s own events (website, stores, CRM) cannot reach this connection: it was connected by someone outside the profile&#39;s team. Its rules that take those events fail, and new ones are refused, until it is reconnected from an account in the team. | [optional]
**rules** | [**\Zernio\Model\ListTrackingSiteAdAccounts200ResponseAdAccountsInnerRulesInner[]**](ListTrackingSiteAdAccounts200ResponseAdAccountsInnerRulesInner.md) | The forwarding rules sending this account conversions, one per destination linked. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
