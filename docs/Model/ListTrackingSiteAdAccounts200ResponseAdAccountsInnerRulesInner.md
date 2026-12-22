# # ListTrackingSiteAdAccounts200ResponseAdAccountsInnerRulesInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The forwarding rule id. |
**destination_id** | **string** |  |
**event_names** | **string[]** | Null forwards every event. |
**sources** | **string[]** | Null forwards events from every source. |
**site_ids** | **string[]** | Null forwards events from every website of the profile. |
**event_values** | [**array<string,\Zernio\Model\ForwardingRuleEventValue>**](ForwardingRuleEventValue.md) | The value this destination gets for each event name, keyed by the name as received (before &#x60;eventNameMap&#x60; renames it), such as a &#x60;Lead&#x60; worth 20 EUR and a &#x60;QualifiedLead&#x60; worth 150 EUR. An event listed here ignores &#x60;valueOverride&#x60;; events not listed keep it.  The dashboard&#39;s Value sent section (Ads, Conversions, a destination) sets this map. |
**excluded_user_fields** | **string[]** | The event&#39;s &#x60;user&#x60; fields this destination never gets, such as &#x60;email&#x60;. The event is stored, and sent to other rules, with them.  Fewer fields mean fewer matches, and a platform refuses an event left with nothing it can match. Click ids, the page URL, and fields you put in &#x60;platformData&#x60; are sent as they are. | [optional]
**event_name_map** | **array<string,string>** | Renames: the event name as received, mapped to the name the destination gets. Null renames nothing. | [optional]
**value_condition** | [**\Zernio\Model\ForwardingRuleValueCondition**](ForwardingRuleValueCondition.md) |  | [optional]
**value_override** | [**\Zernio\Model\ForwardingRuleValueOverride**](ForwardingRuleValueOverride.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
