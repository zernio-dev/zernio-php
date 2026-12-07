# # ListAdRuleTemplates200ResponseTemplatesInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**name** | **string** |  |
**description** | **string** |  |
**level** | [**\Zernio\Model\AdRuleLevel**](AdRuleLevel.md) |  |
**conditions** | [**\Zernio\Model\AdRuleConditions**](AdRuleConditions.md) |  |
**actions** | [**\Zernio\Model\AdRuleAction[]**](AdRuleAction.md) | Each type at most once, and at most one of &#x60;pause&#x60;, &#x60;activate&#x60;, &#x60;adjust_budget&#x60;, &#x60;adjust_bid&#x60;, &#x60;adjust_target&#x60;, &#x60;reallocate_budget&#x60;, &#x60;duplicate&#x60; and &#x60;edit_name&#x60;. |
**goal** | **string** | What the template is for: stop waste, grow what works, act at set times, or only tell you. |
**schedule** | [**\Zernio\Model\AdRuleSchedule**](AdRuleSchedule.md) |  |
**cooldown_minutes** | **int** |  |
**platforms** | **string[]** |  |
**filters** | [**\Zernio\Model\AdRuleFiltersInner[]**](AdRuleFiltersInner.md) | Narrows the objects the rule checks. Every filter must hold. A campaign rule reads &#x60;name&#x60;, &#x60;campaign_id&#x60;, &#x60;goal&#x60;, &#x60;days_live&#x60;, &#x60;days_since_change&#x60;, &#x60;budget_level&#x60; and &#x60;channel_type&#x60;; an ad set rule all but &#x60;days_since_change&#x60;, plus &#x60;campaign_name&#x60; and &#x60;adset_id&#x60;; an ad rule also &#x60;adset_name&#x60; and &#x60;ad_id&#x60;.  A keyword rule reads &#x60;name&#x60; (the keyword text), &#x60;campaign_name&#x60;, &#x60;adset_name&#x60;, &#x60;campaign_id&#x60;, &#x60;adset_id&#x60;, &#x60;match_type&#x60; and &#x60;blocked_by_negative&#x60;. A search term rule reads those (&#x60;name&#x60; is the term) plus &#x60;search_term_status&#x60;. | [optional]
**asks_for_campaigns** | **bool** | Always true when present. Present only on templates that act on every delivering campaign of the ad account: pick the campaigns (&#x60;campaignIds&#x60;) before saving the rule. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
