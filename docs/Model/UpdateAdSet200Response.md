# # UpdateAdSet200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**validate_only** | **bool** | Present and true when the request was sent with validateOnly: nothing was changed. The other fields of a real update are then absent. | [optional]
**results** | [**\Zernio\Model\AdWriteValidationResult[]**](AdWriteValidationResult.md) | validateOnly only: one entry, the object Meta validated. | [optional]
**message** | **string** | validateOnly only: what was validated. | [optional]
**budget** | [**\Zernio\Model\AdBudget**](AdBudget.md) |  | [optional]
**budget_level** | **string** |  | [optional]
**status** | **string** | As in PUT /v1/ads/ad-sets/{adSetId}/status: delivery derived from the switches read back. | [optional]
**platform_ad_set_status** | **string** | The ad set&#39;s status read back from the platform, as in PUT /v1/ads/ad-sets/{adSetId}/status (Meta returns the ad set&#39;s effective_status, Reddit the ad group&#39;s configured_status); null when it could not be read. | [optional]
**platform_campaign_status** | **string** |  | [optional]
**status_read_at** | **\DateTime** |  | [optional]
**status_updated** | **int** | 1 when the ad set&#39;s switch was written. | [optional]
**status_skipped** | **int** | 1 when a live read showed it already in the requested state. | [optional]
**status_skipped_reasons** | **string[]** |  | [optional]
**bid_strategy** | [**\Zernio\Model\BidStrategy**](BidStrategy.md) |  | [optional]
**bid_amount** | **float** |  | [optional]
**roas_average_floor** | **float** |  | [optional]
**platform_specific_data** | **object** |  | [optional]
**targeting** | **object** | Present when &#x60;placements&#x60; or &#x60;targeting&#x60; was sent. The ad set&#39;s full targeting as written, in the platform&#39;s own vocabulary (Meta or Reddit snake_case). Stored as the ad set&#39;s &#x60;targeting&#x60;.  - Meta stores the same object on its ads. - Reddit stores it on its ads in the create vocabulary (&#x60;countries&#x60;, &#x60;communities&#x60;, ...), as GET /v1/ads/ad-sets/{adSetId}/targeting returns it. | [optional]
**start_date** | **string** | Reddit: the start_time written, a UTC instant. Present when &#x60;startDate&#x60; was sent. | [optional]
**end_date** | **string** | Reddit: the end_time written, a UTC instant, or null when the end date was removed. Present when &#x60;endDate&#x60; was sent. | [optional]
**name** | **string** | The new ad set name. Present when &#x60;name&#x60; was sent. | [optional]
**value_rule_set_id** | **string** | Meta only. The value rule set attached. Present when &#x60;valueRuleSetId&#x60; was sent. | [optional]
**value_rules_applied** | **bool** | Meta only. Whether value rules apply to the ad set. Present when &#x60;valueRulesApplied&#x60; was sent. | [optional]
**smart_targeting** | **array<string,mixed>** | TikTok only. The smart targeting switches written. Present when &#x60;smartTargeting&#x60; was sent. | [optional]
**placements** | **mixed** |  | [optional]
**dsa_beneficiary** | **string** | Meta only. The beneficiary written. Present when &#x60;dsaBeneficiary&#x60; was sent. | [optional]
**dsa_payor** | **string** | Meta only. The payor written. Present when &#x60;dsaPayor&#x60; was sent. | [optional]
**regional_regulated_categories** | **string[]** | Meta only. The regional regulated categories written. Present when sent. | [optional]
**regional_regulation_identities** | **array<string,string>** | Meta only. The regional regulation identities written. Present when sent. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
