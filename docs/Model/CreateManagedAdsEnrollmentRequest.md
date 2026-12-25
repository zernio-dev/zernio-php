# # CreateManagedAdsEnrollmentRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**entity_type** | **string** | Optional: inferred from &#x60;legalName&#x60; and &#x60;contactName&#x60; when omitted (&#x60;business&#x60; by default). | [optional]
**profile_id** | **string** | A profile of the workspace to link the business to (404 when it is not one). | [optional]
**legal_name** | **string** | The business&#39;s registered name, or the person&#39;s full legal name with &#x60;entityType: individual&#x60;. |
**website** | **string** | The business&#39;s website (http or https). |
**industry** | **string** | Optional: inferred from the website when omitted. Network-certified verticals (&#x60;crypto&#x60;, &#x60;gambling&#x60;, &#x60;finance&#x60;, &#x60;health&#x60;) require Meta or Google advertiser certification before ad launch. | [optional]
**vat_id** | **string** | Optional VAT ID, EIN or national tax ID. Add it later with &#x60;PATCH /v2/ads/managed-businesses/{enrollmentId}&#x60;, even after approval. If Google asks and we cannot retrieve the document without it, send the number or a registration document by the deadline when Google provides one (usually about 30 days). | [optional]
**country** | **string** | Optional: two-letter country code of the business. Derived from &#x60;vatId&#x60; prefix, address, website ccTLD or workspace billing when omitted. | [optional]
**currency** | **string** | Only USD for now (the default). | [optional]
**contact_name** | **string** | Optional: defaults to the workspace owner&#39;s name when omitted. | [optional]
**contact_email** | **string** | Optional: defaults to the platform workspace&#39;s own email when omitted. | [optional]
**contact_phone** | **string** | Deprecated: optional and ignored. Phone numbers are not collected for enrollment. | [optional]
**registered_address** | **string** | Optional: registered address. Defaults to the workspace&#39;s billing address. | [optional]
**registration_document_key** | **string** | Deprecated: optional. Documents are requested later via PATCH only if Google advertiser verification asks. | [optional]
**brand_name** | **string** | The brand or trading name the ads and the website show, when it differs from the legal name. | [optional]
**applying_for** | **string** | &#x60;own&#x60; for your own business, &#x60;client&#x60; when you apply for a client&#39;s business (an agency or platform). | [optional]
**client_note** | **string** | Optional: note on how an agency or platform works with the client (never required). | [optional]
**accept_fee** | **bool** | Deprecated: optional and ignored. Consent to pass-through ad spend billing is implied under the Terms of Service. | [optional]
**switch_billing** | **bool** | True to switch a per-seat workspace to usage-based billing in the same request. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
