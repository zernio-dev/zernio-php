# # UpdateAdRequestCreative

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**promotion** | **object** | Not supported. Send null or omit the field, and set the Promotion on the ad in Ads Manager. Any object is rejected with 400 invalid_field_value.  Meta validates creative_sourcing_spec.promotion_metadata_spec on the create call and then discards it, so a Promotion set through the Marketing API never reaches the creative. Verified on 2026-09-11 across Graph v19.0 to v25.0 and every write path. | [optional]
**creative_features** | **array<string,string>** | Meta Advantage+ creative enhancements. Map snake_case feature names to OPT_IN or OPT_OUT; Meta validates supported keys. On creation Zernio sends only the keys you name, so Meta&#39;s default applies to the rest; on PUT /v1/ads/{adId} omitted keys keep the creative&#39;s current value. Send OPT_OUT to switch an enhancement off.  auto_promotion_tag is an Advantage+ enhancement, not the Ads Manager Promotion setting. The deprecated standard_enhancements bundle (subcode 3858504) is a 400 before any Meta call. So is multi_advertiser: set multi-advertiser ads with the top-level multiAdvertiser field when creating an ad or a standalone creative. | [optional]
**message_extensions** | [**\Zernio\Model\MetaMessageExtensionsInner[]**](MetaMessageExtensionsInner.md) | Meta only. Rebuilds the creative with this messaging add-on and repoints the ad at it. A rebuild that does not send it keeps the add-on the creative already has. Returns 400 with &#x60;existingCreativeId&#x60; or on another network. | [optional]
**catalog_format** | **string** | Meta catalog template ads only. Rebuilds the creative with this &#x60;template_data.format_option&#x60; (same mapping as on create) and repoints the ad at the new creative.  Returns 400 on any other network, on a Meta ad without a catalog template creative, or with &#x60;existingCreativeId&#x60;. Copy or media fields return 422 on a catalog creative. | [optional]
**headline** | **string** | Meta and LinkedIn (TikTok has no headline slot) | [optional]
**long_headline** | **string** | Google Display only. Replaces the responsive display ad&#39;s long headline. | [optional]
**business_name** | **string** | Google Display only. Replaces the responsive display ad&#39;s business name. | [optional]
**square_image_url** | **string** | Google Display only. Uploaded as a new square (1:1) marketing image asset that replaces the current one. | [optional]
**body** | **string** | Primary text. On a Meta asset_feed creative it replaces the feed&#39;s only body option and the story text (422 when it has several: send &#x60;bodies&#x60;). Sent with &#x60;bodies&#x60;, it sets the story&#39;s fallback primary text (&#x60;link_data.message&#x60; or &#x60;video_data.message&#x60;) while &#x60;bodies&#x60; replaces the options. | [optional]
**bodies** | **string[]** | Meta only. The primary text options of an asset_feed creative, one text per option in the order GET /v1/ads/{adId} returns them. Each replaces the option in its position and keeps its rule.  A different count returns 422, as does a single-text creative (send &#x60;body&#x60;). Add &#x60;body&#x60; to set the story&#39;s fallback text as well. | [optional]
**headlines** | **string[]** | Meta only. Same as &#x60;bodies&#x60;, for the headline options (Meta &#x60;asset_feed_spec.titles&#x60;). Add &#x60;headline&#x60; to set the story&#39;s fallback title. Not the top-level Google &#x60;headlines&#x60;. | [optional]
**description** | **string** | Link description slot (Meta &#x60;link_data.description&#x60; / &#x60;video_data.link_description&#x60;, LinkedIn creative description). | [optional]
**descriptions** | **string[]** | Meta only. Same as &#x60;bodies&#x60;, for the description options. Add &#x60;description&#x60; to set the story&#39;s fallback description. Not the top-level Google &#x60;descriptions&#x60;. | [optional]
**call_to_action** | **string** |  | [optional]
**link_url** | **string** |  | [optional]
**image_url** | **string** |  | [optional]
**video_url** | **string** |  | [optional]
**video_id** | **string** | Meta only. Reuse an already-uploaded ad video (from POST /v1/ads/videos or GET /v1/ads/videos) instead of re-uploading via videoUrl. | [optional]
**existing_creative_id** | **string** | Meta only. Repoint the ad at an existing library creative (from GET /v1/ads/creatives); all other creative fields are ignored. | [optional]
**lead_gen_form_id** | **string** | Meta only. Moves a lead ad to another instant form (from GET /v1/ads/lead-forms), keeping the rest of the creative. Returns 422 on an ad that does not open an instant form. | [optional]
**caption** | **string** | Meta only. The display link shown on link (image) ads, Meta link_data.caption. Returns 422 on video creatives and on asset feeds without a link. | [optional]
**call_to_action_link** | **string** | Meta only. The map location the &#x60;GET_DIRECTIONS&#x60; button opens, while the ad link stays as it is. Send it with &#x60;callToAction: GET_DIRECTIONS&#x60;.  - 400 with any other &#x60;callToAction&#x60;, with a value that is not an &#x60;fbgeo://&#x60; location, and on other networks. - 422 on video ads (their only link is the button, so change &#x60;linkUrl&#x60;), on lead ads, and on asset feed creatives that list their calls to action in the feed. - Required with &#x60;callToAction: GET_DIRECTIONS&#x60; on a full image creative (headline, body, callToAction, linkUrl, imageUrl), and on a partial edit of an image ad whose button has no location yet. Without it the request is a 400, and no other field of it reaches Meta. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
