# # GetInboxAddonAccess200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**has_access** | **bool** |  |
**required** | **bool** | The opposite of &#x60;hasAccess&#x60;: the add-on is needed. |
**reason** | **string** | Why there is no access. Absent when &#x60;hasAccess&#x60; is true. | [optional]
**can_add_to_subscription** | **bool** | The caller has a paid subscription the add-on can be added to. |
**is_app_sumo_user** | **bool** |  |
**app_sumo_tier** | [**\Zernio\Model\GetAnalyticsAddonAccess200ResponseAppSumoTier**](GetAnalyticsAddonAccess200ResponseAppSumoTier.md) |  |
**trial_available** | **bool** | A free trial of the add-on can still be started. |
**subscription** | [**\Zernio\Model\GetInboxAddonAccess200ResponseSubscription**](GetInboxAddonAccess200ResponseSubscription.md) |  | [optional]
**plan** | [**\Zernio\Model\GetAnalyticsAddonAccess200ResponsePlan**](GetAnalyticsAddonAccess200ResponsePlan.md) |  |
**inbox** | [**\Zernio\Model\GetAnalyticsAddonAccess200ResponseAnalytics**](GetAnalyticsAddonAccess200ResponseAnalytics.md) |  |
**inherited_from_root_user** | **bool** | Access comes from the team or workspace owner. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
