# # LinkTrackingSiteAdAccountRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**profile_id** | **string** |  |
**account_id** | **string** | The connected ad platform account (&#x60;accountId&#x60; from the ad accounts list). |
**ad_account_id** | **string** | &#x60;adAccountId&#x60; from the ad accounts list (null where it is null there). |
**destination_id** | **string** | One of the ad account&#39;s &#x60;destinations&#x60;. | [optional]
**new_destination** | **bool** | Create a new purchase destination on the ad account instead of using one. | [optional]
**replace_rule_id** | **string** | A rule of this account to replace once the new one is written. | [optional]
**event_names** | **string[]** | Event names to forward; null or left out forwards every event. | [optional]
**sources** | **string[]** | Event sources to forward; null or left out forwards every source. | [optional]
**site_ids** | **string[]** | Tracking sites of the profile whose events to forward; null or left out forwards every website. | [optional]
**web_event_names** | **string[]** | Page events from the website forwarded besides conversions, such as &#x60;PageView&#x60;. Left out keeps the rule&#39;s current ones (or the replaced rule&#39;s); null forwards none. | [optional]
**event_values** | [**array<string,\Zernio\Model\ForwardingRuleEventValue>**](ForwardingRuleEventValue.md) | The value this destination gets for each event name, keyed by the name as received (before &#x60;eventNameMap&#x60; renames it), such as a &#x60;Lead&#x60; worth 20 EUR and a &#x60;QualifiedLead&#x60; worth 150 EUR. An event listed here ignores &#x60;valueOverride&#x60;; events not listed keep it.  The dashboard&#39;s Value sent section (Ads, Conversions, a destination) sets this map. | [optional]
**excluded_user_fields** | **string[]** | The event&#39;s &#x60;user&#x60; fields this destination never gets, such as &#x60;email&#x60;. The event is stored, and sent to other rules, with them.  Fewer fields mean fewer matches, and a platform refuses an event left with nothing it can match. Click ids, the page URL, and fields you put in &#x60;platformData&#x60; are sent as they are. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
