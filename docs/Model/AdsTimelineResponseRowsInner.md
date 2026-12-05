# # AdsTimelineResponseRowsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**date** | **\DateTime** |  | [optional]
**currency** | **string** | ISO 4217 currency of every money field in this row (spend, cpc, cpm, costPerConversion, purchaseValue, actionValues). Null when the currency of the row&#39;s ad accounts is unknown. Added 2026-10-23.  An account whose ad accounts bill in different currencies gets one row per currency for that day, never a sum across currencies. | [optional]
**ad_account_id** | **string** | Only with &#x60;breakdown&#x3D;adAccount&#x60;. The platform ad account of this row (e.g. Meta &#x60;act_…&#x60;); null for rows ingested before 2026-05-13. Added 2026-11-23. | [optional]
**spend** | **float** | Native currency units (matches /ads/tree convention), in &#x60;currency&#x60;. | [optional]
**impressions** | **int** |  | [optional]
**reach** | **int** | Reach summed across the account&#39;s ads for this single day. A person seen by two ads the same day counts twice, and reach is de-duplicated per day only: do NOT sum it across days (people reached on multiple days would be double-counted). | [optional]
**clicks** | **int** |  | [optional]
**engagement** | **int** |  | [optional]
**ctr** | **float** | Click-through rate as a percentage (0 to 100). | [optional]
**cpc** | **float** | Cost per click in native currency. | [optional]
**cpm** | **float** | Cost per 1000 impressions in native currency. | [optional]
**conversions** | **float** | Sum of conversion events over the range. Fractional values are normal (attribution splitting + Google modeled conversions). Meta: the ad set Ads Manager Results (see AdMetrics.conversions). Google: tracked conversions. X / LinkedIn: reported website/lead conversions (added 2026-07). | [optional]
**all_conversions** | **float** | All conversions, including actions excluded from the Conversions column (Google metrics.all_conversions; Microsoft Ads AllConversionsQualified, which adds goals with \&quot;Include in Conversions\&quot; off, added 2026-12-05). 0 on platforms without the concept. | [optional]
**conversions_by_type** | **array<string,float>** | &#x60;conversions&#x60; split by what was counted. Empty before 2026-11.  - Meta: keys are the action_type (e.g. &#x60;offsite_conversion.fb_pixel_purchase&#x60;), so a goal change shows as one key ending and another starting. - Google: keys are the conversion action name. - Microsoft Ads (added 2026-12-05): keys are the conversion goal name. - Reddit (added 2026-12): keys are its standard events (&#x60;purchase&#x60;, &#x60;lead&#x60;, &#x60;sign_up&#x60;, &#x60;add_to_cart&#x60;, &#x60;add_to_wishlist&#x60;, &#x60;page_visit&#x60;, &#x60;view_content&#x60;, &#x60;search&#x60;, and &#x60;custom&#x60; for all custom events together), each click-through plus view-through. Reddit &#x60;conversions&#x60; counts only the ad&#39;s key event, so the other events come on top of it. - Other platforms: empty. | [optional]
**cost_per_conversion** | **float** |  | [optional]
**actions** | **array<string,float>** | Per-action-type counts merged across all ads on this day. Keys are platform-native action types. Reddit: &#x60;&lt;event&gt;_clicks&#x60; and &#x60;&lt;event&gt;_views&#x60; for each &#x60;conversionsByType&#x60; event (added 2026-12). | [optional]
**action_values** | **array<string,float>** | Monetary mirror of &#x60;actions&#x60; in native currency. Reddit: keyed by event (&#x60;purchase&#x60;, &#x60;lead&#x60;, &#x60;sign_up&#x60;, &#x60;add_to_cart&#x60;, &#x60;add_to_wishlist&#x60;, &#x60;custom&#x60;), since Reddit reports one value per event. | [optional]
**purchase_value** | **float** | Sum of purchase-type action values on this day, native currency. | [optional]
**roas** | **float** | Derived purchaseValue / spend. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
