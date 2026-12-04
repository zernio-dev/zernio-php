# # ManagedPageConnection

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**status** | **string** | &#x60;approved&#x60; once ads can run as the Page; &#x60;pending&#x60; with the step left in &#x60;nextAction&#x60;. |
**page_id** | **string** |  |
**instagram_account_id** | **string** | The Instagram account linked to the Page, when there is one. |
**waiting_for** | **string** | What a &#x60;pending&#x60; share waits for. Null otherwise. |
**next_action** | [**\Zernio\Model\ManagedPageConnectionNextAction**](ManagedPageConnectionNextAction.md) |  |
**failure_reason** | **string** |  |
**approved_at** | **\DateTime** |  |
**checked_at** | **\DateTime** |  |
**picked_automatically** | **bool** | Zernio chose the Page (the only one connected, or the one the account posts as most) rather than you naming it. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
