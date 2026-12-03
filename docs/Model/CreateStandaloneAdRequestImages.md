# # CreateStandaloneAdRequestImages

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**landscape** | **string** | Landscape 1.91:1 marketing image URL (e.g. 1200x628). Also accepted via the top-level &#x60;imageUrl&#x60; for backward compatibility. | [optional]
**square** | **string** | Square 1:1 marketing image URL (e.g. 1080x1080). Required for Google Display. | [optional]
**logo** | **string** | Google Search only (ignored on every other campaign type and on Microsoft Ads). The business logo shown with the ads of the new campaign, attached to it after the create as a campaign asset (&#x60;field_type&#x60; BUSINESS_LOGO) when Google accepts it.  It never fails the create: when it is not attached, the response carries a &#x60;business_logo_not_attached:&#x60; (or &#x60;business_identity_not_attached:&#x60;) entry in &#x60;warnings&#x60; with the reason.  - PNG or JPG, square (1:1), at least 128x128 (1200x1200 recommended), at most 5120 KB. Zernio downloads it first and skips it with a warning when it is not. - Google accepts it only for an account that completed Advertiser verification and has recent Search activity, when it matches the verified business and appears on the landing page. - Only a create that makes the campaign attaches it; with &#x60;existingCampaignId&#x60; or &#x60;adSetId&#x60; the existing campaign keeps its own. - The response&#39;s &#x60;creative.businessLogo&#x60; echoes the URL with the Google asset &#x60;resourceName&#x60;. Read its approval with GET /v1/ads/campaigns/{campaignId}/assets (&#x60;businessLogos&#x60;). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
