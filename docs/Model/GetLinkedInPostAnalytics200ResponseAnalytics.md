# # GetLinkedInPostAnalytics200ResponseAnalytics

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**impressions** | **int** | Times the post was shown | [optional]
**reach** | **int** | Unique members who saw the post | [optional]
**likes** | **int** | Reactions on the post | [optional]
**comments** | **int** | Comments on the post | [optional]
**shares** | **int** | Reshares of the post | [optional]
**saves** | **int** | Times the post was saved (personal accounts only; 0 for organization accounts) | [optional]
**sends** | **int** | Times the post was sent via LinkedIn messaging (personal accounts only; 0 for organization accounts) | [optional]
**clicks** | **int** | Organization accounts: all clicks on the post (LinkedIn clickCount). Personal accounts: clicks on links in the post. | [optional]
**profile_views** | **int** | Profile views that came from the post (personal accounts only; 0 for organization accounts) | [optional]
**follows** | **int** | Follows gained from the post (personal accounts only; 0 for organization accounts) | [optional]
**premium_cta_clicks** | **int** | Clicks on the author&#39;s LinkedIn Premium custom button from this post (personal accounts only; 0 for organization accounts) | [optional]
**views** | **int** | Video views (video posts only) | [optional]
**engagement_rate** | **float** | Engagement rate, as a percentage rounded to 2 decimals: (likes + comments + shares + clicks + saves + sends) / impressions * 100.  Unlike PostAnalytics.engagementRate on GET /v1/analytics, this one DOES count clicks and has no fallback denominator, so it is 0 whenever impressions is 0.  For organization accounts the value is the rate LinkedIn returns, not one computed here. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
