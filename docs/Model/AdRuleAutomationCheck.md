# # AdRuleAutomationCheck

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**automation_id** | **string** |  |
**checked_at** | **\DateTime** |  |
**outcome** | **string** |  |
**evaluated** | **int** | Objects judged. |
**old_numbers_from** | **\DateTime** | When the numbers were last read from the ad network. Present only when that was over 24 hours before the check: such numbers count as unknown, except for a pause on spend, impressions or clicks already past their limit. | [optional]
**subjects** | [**\Zernio\Model\AdRuleAutomationCheckSubjectsInner[]**](AdRuleAutomationCheckSubjectsInner.md) |  |
**actions** | [**\Zernio\Model\AdRuleAutomationCheckActionsInner[]**](AdRuleAutomationCheckActionsInner.md) |  |
**notification** | [**\Zernio\Model\AdRuleAutomationCheckNotification**](AdRuleAutomationCheckNotification.md) |  |
**error** | **string** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
