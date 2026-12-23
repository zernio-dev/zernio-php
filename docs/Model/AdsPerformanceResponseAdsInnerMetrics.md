# # AdsPerformanceResponseAdsInnerMetrics

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**spend** | **float** | In the ad&#39;s currency. | [optional]
**impressions** | **int** |  | [optional]
**reach** | **int** | People who saw the ad. De-duplicated over the range on Meta and TikTok when the platform returns it; otherwise, and on other networks, the sum of each day&#39;s reach, which counts a person once per day. | [optional]
**frequency** | **float** | Average times each person saw the ad: &#x60;impressions / reach&#x60;. 0 when the platform reports no reach. | [optional]
**clicks** | **int** |  | [optional]
**ctr** | **float** | Percent. | [optional]
**conversions** | **float** | Results over the range (see AdMetrics.conversions). | [optional]
**cost_per_conversion** | **float** |  | [optional]
**purchase_value** | **float** |  | [optional]
**roas** | **float** |  | [optional]
**conversions_by_type** | **array<string,float>** | &#x60;conversions&#x60; split by what was counted (Meta action_type, Google conversion action name or Microsoft Ads conversion goal name). Reddit lists every standard event (&#x60;purchase&#x60;, &#x60;lead&#x60;, &#x60;sign_up&#x60;, &#x60;add_to_cart&#x60;, &#x60;add_to_wishlist&#x60;, &#x60;page_visit&#x60;, &#x60;view_content&#x60;, &#x60;search&#x60;, &#x60;custom&#x60;), each click-through plus view-through, so only the key event&#39;s entry is part of &#x60;conversions&#x60;. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
