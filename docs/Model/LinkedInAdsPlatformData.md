# # LinkedInAdsPlatformData

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**cost_type** | **string** | Campaign cost model (billing event). Defaults to &#x60;CPM&#x60;. Required when &#x60;unitCost&#x60; is set so the manual bid applies to an explicit cost model. | [optional]
**unit_cost** | **float** | Manual bid in WHOLE account-currency units (e.g. 2.5 &#x3D; $2.50). Requires &#x60;costType&#x60;. Omit for LinkedIn&#39;s automated (max delivery) bidding. LinkedIn enforces its own per-audience min/max bid bounds. | [optional]
**optimization_target_type** | **string** | Campaign &#x60;optimizationTargetType&#x60; (e.g. &#x60;MAX_CLICK&#x60;, &#x60;TARGET_COST_PER_CLICK&#x60;, &#x60;MAX_IMPRESSION&#x60;). Forwarded verbatim; LinkedIn validates compatibility with the objective and &#x60;costType&#x60;.  **Default** when omitted, derived from the objective:  - &#x60;awareness&#x60;: &#x60;MAX_IMPRESSION&#x60;. - &#x60;video_views&#x60;: &#x60;MAX_VIDEO_VIEW&#x60;. - &#x60;lead_generation&#x60;: &#x60;MAX_LEAD&#x60;. - Every other goal: &#x60;MAX_CLICK&#x60;. That includes &#x60;conversions&#x60;, because &#x60;MAX_CONVERSION&#x60; needs a conversion rule on the campaign and &#x60;conversionRuleIds&#x60; are linked only after the campaign is created.  The default applies only to &#x60;SPONSORED_UPDATES&#x60; campaigns (every boost, and the image, video and carousel standalone ads), never to the &#x60;TEXT_AD&#x60;, &#x60;DYNAMIC&#x60; and &#x60;SPONSORED_INMAILS&#x60; campaigns the other creative formats produce.  It is also skipped when &#x60;unitCost&#x60; or a non-&#x60;CPM&#x60; &#x60;costType&#x60; is set, since those select manual bidding and the bid is then yours to choose. | [optional]
**creative_selection** | **string** | How LinkedIn rotates creatives within the campaign. Defaults to &#x60;OPTIMIZED&#x60;. | [optional]
**audience_expansion_enabled** | **bool** | Enable LinkedIn audience expansion. Defaults to false. | [optional]
**offsite_delivery_enabled** | **bool** | Deliver on the LinkedIn Audience Network. Defaults to false. | [optional]
**connected_television_only** | **bool** | Restrict delivery to Connected TV inventory. | [optional]
**conversion_rule_ids** | **string[]** | LinkedIn conversion rules (ids or &#x60;urn:lla:llaPartnerConversion:N&#x60; URNs, as listed by GET /v1/ads/conversions/destinations) linked to the Campaign that POST /v1/ads/create makes for &#x60;goal: \&quot;conversions\&quot;&#x60;. Optional: without it the campaign is created with no conversion, as LinkedIn allows.  If LinkedIn refuses a rule, nothing is created and the 400 names it. Returns 400 on another goal, when attaching to an existing Campaign (&#x60;adSetId&#x60;) and on boost. | [optional]
**image_link_format** | **string** | LinkedIn shape of an &#x60;imageUrl&#x60; with &#x60;linkUrl&#x60; ad on POST /v1/ads/create.  - &#x60;article&#x60; (default): an article link ad (&#x60;content.article&#x60;, image as the thumbnail). - &#x60;single_image&#x60;: a Single Image Ad (the image as the post media, &#x60;linkUrl&#x60; as the landing page, &#x60;callToAction&#x60; as the button).  &#x60;single_image&#x60; works only with &#x60;imageUrl&#x60;, returns 400 with &#x60;longHeadline&#x60; (LinkedIn does not show it on this format), and is rejected on boost. | [optional] [default to 'article']
**carousel** | [**\Zernio\Model\LinkedInAdsPlatformDataCarousel**](LinkedInAdsPlatformDataCarousel.md) |  | [optional]
**document** | [**\Zernio\Model\LinkedInAdsPlatformDataDocument**](LinkedInAdsPlatformDataDocument.md) |  | [optional]
**spotlight** | [**\Zernio\Model\LinkedInAdsPlatformDataSpotlight**](LinkedInAdsPlatformDataSpotlight.md) |  | [optional]
**follower** | [**\Zernio\Model\LinkedInAdsPlatformDataFollower**](LinkedInAdsPlatformDataFollower.md) |  | [optional]
**jobs** | [**\Zernio\Model\LinkedInAdsPlatformDataJobs**](LinkedInAdsPlatformDataJobs.md) |  | [optional]
**text_ad** | [**\Zernio\Model\LinkedInAdsPlatformDataTextAd**](LinkedInAdsPlatformDataTextAd.md) |  | [optional]
**conversation** | [**\Zernio\Model\LinkedInAdsPlatformDataConversation**](LinkedInAdsPlatformDataConversation.md) |  | [optional]
**event** | [**\Zernio\Model\LinkedInAdsPlatformDataEvent**](LinkedInAdsPlatformDataEvent.md) |  | [optional]
**thought_leader** | [**\Zernio\Model\LinkedInAdsPlatformDataThoughtLeader**](LinkedInAdsPlatformDataThoughtLeader.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
