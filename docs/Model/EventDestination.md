# # EventDestination

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Rule ID, used to delete it. | [optional]
**profile_id** | **string** |  | [optional]
**account_id** | **string** |  | [optional]
**destination_id** | **string** | Platform destination (pixel, conversion action, rule, ...). | [optional]
**event_names** | **string[]** | Event names forwarded to this destination; null forwards every event. | [optional]
**sources** | **string[]** | Event sources forwarded to this destination; null forwards events from every source. | [optional]
**api_secret_verified** | **bool** | Only when an &#x60;apiSecret&#x60; was saved by this request. Google Analytics never confirms a Measurement Protocol API secret, so it is &#x60;false&#x60; there: the first events in GA4 Realtime prove the secret is right. | [optional]
**tracking_tag_problem** | **string** | Only when the destination needs a tracking tag Zernio could not set up for it (OpenAI Ads sends with the Conversions API key of the account tag, which this request mints for the rule pixel when missing). The rule is saved, but its events fail until the tag exists. | [optional]
**event_name_map** | **array<string,string>** | Renames events for this destination, such as &#x60;{ \&quot;Lead\&quot;: \&quot;Purchase\&quot; }&#x60;; null sends every event under its own name. | [optional]
**value_override** | [**\Zernio\Model\ForwardingRuleValueOverride**](ForwardingRuleValueOverride.md) |  | [optional]
**value_condition** | [**\Zernio\Model\ForwardingRuleValueCondition**](ForwardingRuleValueCondition.md) |  | [optional]
**event_values** | [**array<string,\Zernio\Model\ForwardingRuleEventValue>**](ForwardingRuleEventValue.md) | The value this destination gets for each event name, keyed by the name as received (before &#x60;eventNameMap&#x60; renames it), such as a &#x60;Lead&#x60; worth 20 EUR and a &#x60;QualifiedLead&#x60; worth 150 EUR. An event listed here ignores &#x60;valueOverride&#x60;; events not listed keep it.  The dashboard&#39;s Value sent section (Ads, Conversions, a destination) sets this map. | [optional]
**agent_policy** | [**\Zernio\Model\ForwardingRuleAgentPolicy**](ForwardingRuleAgentPolicy.md) |  | [optional]
**agent_event_name** | **string** | The name a &#x60;rename&#x60; policy sends agent conversions under, &#x60;{event}&#x60; standing for the event name; null means &#x60;{event}_agent&#x60;. | [optional]
**created_at** | **\DateTime** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
