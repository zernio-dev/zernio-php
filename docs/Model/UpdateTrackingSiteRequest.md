# # UpdateTrackingSiteRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** |  | [optional]
**pixels** | [**\Zernio\Model\TrackingSitePixel[]**](TrackingSitePixel.md) | The ad pixels the tag loads once consent allows, up to 20, one Microsoft UET tag at most. &#x60;null&#x60; or &#x60;[]&#x60; removes them. | [optional]
**consent_mode_bridge** | **bool** | Write the site&#39;s consent banner into Google Consent Mode v2: a denied default in the EEA, UK and Switzerland where the page sets none, then each update. | [optional]
**domains** | **string[]** | Hosts allowed to send events, such as &#x60;brand.com&#x60;. Events from any other origin are dropped. | [optional]
**consent_mode** | [**\Zernio\Model\TrackingSiteConsentMode**](TrackingSiteConsentMode.md) |  | [optional]
**destinations_mode** | **string** | &#x60;auto&#x60;: the profile&#39;s ad accounts get a forwarding rule for the site&#39;s conversions when it is set up. &#x60;manual&#x60;: only the forwarding rules you create. | [optional]
**conversion_value** | **string** | Which amount a purchase carries as its conversion value. | [optional]
**custom_events** | [**\Zernio\Model\UpdateTrackingSiteRequestCustomEventsInner[]**](UpdateTrackingSiteRequestCustomEventsInner.md) | Up to 50, names unique ignoring case. &#x60;null&#x60; or &#x60;[]&#x60; removes them. | [optional]
**capture_leads** | **bool** | Turn a submitted form with an email or phone into a lead, besides its Lead conversion. | [optional]
**capture_widgets** | **bool** | Turn a booking or form submission in an embedded widget (Calendly, Cal.com, HubSpot, Typeform, Jotform) into a &#x60;Schedule&#x60; or &#x60;Lead&#x60;. | [optional]
**links_only** | **bool** | The site only uses Zernio tracking links and needs no tag: stops the install check and setup reminders. &#x60;false&#x60; waits for the tag again. | [optional]
**custom_hostname** | **string** | A subdomain of one of the site&#39;s domains, never the domain itself. &#x60;null&#x60; removes it. | [optional]
**proxy_path** | **string** | The path your server forwards to the collector, such as &#x60;/zt&#x60;. &#x60;null&#x60; removes it. | [optional]
**google_tag_ids** | **string[]** | Google tag ids such as &#x60;GTM-XXXXXXX&#x60;, &#x60;G-XXXXXXXXXX&#x60; or &#x60;AW-XXXXXXXXXX&#x60;, up to 10. &#x60;null&#x60; or &#x60;[]&#x60; removes them. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
