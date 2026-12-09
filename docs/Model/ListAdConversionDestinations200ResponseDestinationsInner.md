# # ListAdConversionDestinations200ResponseDestinationsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Identifier. Meta: pixel ID. Google: conversion action resource name. LinkedIn: numeric conversion rule ID. OpenAI Ads: pixel wire id. Reddit: pixel id (&#x60;a2_...&#x60;). Microsoft Advertising: &#x60;accounts/{id}/conversionGoals/{id}&#x60; or &#x60;accounts/{id}/uetTags/{id}&#x60;. X Ads: pixel event id (&#x60;tw-...&#x60;). Snapchat: Snap Pixel ID (a UUID). Taboola: numeric Account ID. Outbrain: marketer id. Criteo: partner ID.  Spotify Ads: connection ID (a UUID).  Quora Ads: numeric Account ID.  Nextdoor Ads: pixel ID.  AdRoll: Advertisable EID.  Campaign Manager 360: &#x60;&lt;floodlightConfigurationId&gt;:&lt;floodlightActivityId&gt;&#x60;. | [optional]
**name** | **string** |  | [optional]
**type** | **string** | Present when the platform locks event type to the destination (Google conversion actions, LinkedIn conversion rules). | [optional]
**status** | **string** | On Google Ads, &#x60;inactive&#x60; also marks an action Zernio cannot send to: one that is not enabled, or whose source is not an import of conversions from clicks (&#x60;UPLOAD_CLICKS&#x60;). | [optional]
**ad_account_id** | **string** | Set by adapters whose destinations are scoped to a specific ad account (LinkedIn, Reddit). On LinkedIn, pass it back on subsequent CRUD calls. On Campaign Manager 360, one advertiser of the activity&#39;s Floodlight configuration. | [optional]
**conversion_events** | [**\Zernio\Model\ListAdConversionDestinations200ResponseDestinationsInnerConversionEventsInner[]**](ListAdConversionDestinations200ResponseDestinationsInnerConversionEventsInner.md) | OpenAI Ads only: the conversion event settings wired to this pixel. Pass one&#39;s &#x60;id&#x60;, &#x60;eventType&#x60; or &#x60;name&#x60; as &#x60;promotedObject.customEventType&#x60; on a &#x60;goal: conversions&#x60; create (POST /v1/ads/create or POST /v1/ads/campaigns) to optimize for it. Without it, the account&#39;s most recently created &#x60;optimizable&#x60; event is used; when none is, the create returns 400. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
