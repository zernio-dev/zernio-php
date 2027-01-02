# # ManagedAdsEnrollment

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**status** | **string** | &#x60;approved&#x60; when the checks passed, &#x60;pending&#x60; while Zernio reviews it, or &#x60;rejected&#x60; with &#x60;decisionReason&#x60;. &#x60;awaiting_email_verification&#x60; is a legacy status only. |
**review** | **string** | While pending: &#x60;automatic&#x60; (the automatic check, usually a few minutes) or &#x60;person&#x60; (a person at Zernio, usually within a business day: for example a contact email at a public provider). Null once decided. | [optional]
**entity_type** | **string** | Who applied: a business, or a person (a sole trader, for example). |
**verifies_with_google** | **bool** | True when the applicant verifies their own identity at Google through a client link Zernio shares: an individual, or a sole trader who applied as a business. False otherwise: Zernio sets up the payments profile. | [optional]
**legal_name** | **string** |  |
**website** | **string** |  |
**industry** | **string** | One of the industry ids &#x60;POST /v1/ads/managed/enrollment&#x60; accepts. |
**vat_id** | **string** | The tax id applied with: an EU VAT number, or the business&#39;s tax id elsewhere. An empty string when an individual applied without one. |
**country** | **string** | Two-letter country code. |
**currency** | **string** | Always &#x60;USD&#x60; for now. |
**contact_name** | **string** |  |
**contact_email** | **string** | Contact email for the application, defaulting to the workspace email when omitted; null when neither is available. |
**contact_email_verified** | **bool** |  |
**contact_email_verification_sent_at** | **string** | Legacy field; always null for new enrollments (no email verification code is sent). |
**contact_email_verification_expires_at** | **string** | Legacy field; always null for new enrollments (no email verification code is sent). |
**contact_phone** | **string** |  |
**registered_address** | **string** | The registered address. Null when none was sent; the workspace&#39;s billing address stands in. |
**registration_document_uploaded** | **bool** | Whether the company registration document is on file. |
**representative_id_uploaded** | **bool** | Whether the photo ID of the business&#39;s authorized representative is on file. |
**brand_name** | **string** | The brand or trading name the ads show, when it differs from the legal name. Null when not given. | [optional]
**applying_for** | **string** | &#x60;own&#x60;: the applicant&#39;s own business; &#x60;client&#x60;: an agency or freelancer applying for a client&#39;s business. Null on applications made before it was asked. | [optional]
**replace_on_suspension** | **bool** | Whether a Google account closed for inactivity should be replaced automatically. Meta is not available yet. |
**client_note** | **string** | With &#x60;applyingFor: client&#x60;: how the applicant works with that client. | [optional]
**info_request** | [**\Zernio\Model\ManagedAdsEnrollmentInfoRequest**](ManagedAdsEnrollmentInfoRequest.md) |  | [optional]
**dns_proof** | [**\Zernio\Model\ManagedAdsEnrollmentDnsProof**](ManagedAdsEnrollmentDnsProof.md) |  | [optional]
**fee_bps** | **int** | The Zernio fee on media spend the applicant accepted, in basis points. Current managed ad spend has no platform fee. |
**fee_accepted_at** | **\DateTime** |  |
**decision_reason** | **string** | Why the application was rejected. Null otherwise. |
**decided_at** | **\DateTime** |  |
**created_at** | **\DateTime** |  |
**profile_id** | **string** | The profile the business is linked to, if any. Set when the business applies (&#x60;profileId&#x60;). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
