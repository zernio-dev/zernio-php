# # CreatePost200Response

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**dry_run** | **bool** | Always true on this response |
**can_publish** | **bool** | True only when every evaluated TikTok account can publish now |
**tiktok** | [**\Zernio\Model\TikTokDryRunVerdictTiktokInner[]**](TikTokDryRunVerdictTiktokInner.md) | One verdict per &#x60;tiktok&#x60; entry in the request, in request order |
**message** | **string** |  | [optional]
**post** | [**\Zernio\Model\Post**](Post.md) |  | [optional]
**warnings** | **string[]** | Advisory notices about a post that was still created: truncated media, a recycling caveat, a field outside platforms[].platformSpecificData, or another platform&#39;s name for an option (e.g. &#x60;madeWithAi&#x60; on Instagram, which reads &#x60;isAiGenerated&#x60;). Absent when there are none. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
