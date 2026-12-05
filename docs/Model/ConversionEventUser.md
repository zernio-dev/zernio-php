# # ConversionEventUser

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**email** | **string** | Plaintext email, hashed server-side. A SHA-256 hex digest is passed on as it is. | [optional]
**phone** | **string** | Phone number, ideally E.164, hashed server-side. A SHA-256 hex digest is passed on as it is. | [optional]
**email_sha256** | **string** | The SHA-256 hex digest of the trimmed, lower-cased email, when you only have it hashed (GA4&#39;s &#x60;sha256_email_address&#x60;). Sent to every platform as it is, never hashed again. A plain &#x60;email&#x60; sent too wins. | [optional]
**phone_sha256** | **string** | The SHA-256 hex digest of the phone as &#x60;+&#x60; and digits (GA4&#39;s &#x60;sha256_phone_number&#x60;), never hashed again. Meta, Pinterest, Google and AppLovin hash digits only and may not match it. Not joined to site visits. A plain &#x60;phone&#x60; wins. | [optional]
**first_name** | **string** | Plaintext first name. Hashed server-side. | [optional]
**last_name** | **string** | Plaintext last name. Hashed server-side. | [optional]
**external_id** | **string** | Stable customer identifier (e.g. CRM user ID). Hashed server-side for Meta and Google. Sent as plaintext to LinkedIn (LinkedIn&#39;s Conversions API spec requires the raw value). Maximum effective list size on LinkedIn is 1. | [optional]
**ip_address** | **string** | Client IP address. Sent plaintext (Meta, Pinterest, Reddit, OpenAI, Google Ads). | [optional]
**user_agent** | **string** | Client user-agent string. Sent plaintext (Meta, Pinterest, Reddit, OpenAI, Google Ads). | [optional]
**country** | **string** | ISO 3166-1 alpha-2 country code, e.g. &#39;us&#39;. | [optional]
**city** | **string** | Meta advanced matching (ct). Plaintext city; normalized + SHA-256 hashed server-side. Meta only. | [optional]
**state** | **string** | Meta advanced matching (st). 2-letter ANSI for US; hashed server-side. Meta only. | [optional]
**zip** | **string** | Postal code. Meta advanced matching (zp; US uses first 5 digits; hashed server-side). Google Ads sends it plain in an address identifier with firstName, lastName and country, only when all four are present. | [optional]
**dob** | **string** | Meta advanced matching (db). YYYYMMDD; hashed server-side. Meta only. | [optional]
**gender** | **string** | Meta advanced matching (ge). &#39;f&#39; or &#39;m&#39;; hashed server-side. Meta only. | [optional]
**lead_id** | **string** | Meta lead ID from a Lead Ad submission, as a string. Required for Conversion Leads CRM events: send it with &#x60;actionSource: &#39;crm&#39;&#x60; and &#x60;platformData: { event_source: &#39;crm&#39;, lead_event_source: &#39;&lt;CRM name&gt;&#39; }&#x60;. Forwarded unhashed to Meta&#39;s &#x60;user_data.lead_id&#x60;. Meta only. | [optional]
**visitor_id** | **string** | The Zernio tag&#39;s visitor id, from the &#x60;_zid&#x60; cookie the tag sets on your site. Zernio adds the click ids and browser ids of that visit that the event lacks, before storing and forwarding it.  Without it, Zernio finds the visit by the &#x60;email&#x60;, &#x60;phone&#x60; or &#x60;externalId&#x60; the tag saw. Ids you send always win. Never sent to a platform. Read only by &#x60;POST /v1/events&#x60;, for a profile with a tracking site. | [optional]
**click_ids** | [**\Zernio\Model\ConversionEventUserClickIds**](ConversionEventUserClickIds.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
