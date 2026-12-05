# # ManagedAdsEnrollment

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  |
**status** | **string** | &#x60;awaiting_email_verification&#x60; until the code emailed to &#x60;contactEmail&#x60; is confirmed (&#x60;POST /v1/ads/managed/enrollment/verify-email&#x60;). Then &#x60;approved&#x60; when the checks passed, or &#x60;pending&#x60; while Zernio reviews it. &#x60;rejected&#x60; gives &#x60;decisionReason&#x60;. |
**review** | **string** | While pending: &#x60;automatic&#x60; (the automatic check, usually a few minutes) or &#x60;person&#x60; (a person at Zernio, usually within a business day: for example a contact email at a public provider). Null once decided. | [optional]
**entity_type** | **string** | Who applied: a business, or a person (a sole trader, for example). |
**legal_name** | **string** |  |
**website** | **string** |  |
**industry** | **string** | One of the industry ids &#x60;POST /v1/ads/managed/enrollment&#x60; accepts. |
**vat_id** | **string** | The tax id applied with: an EU VAT number, or the business&#39;s tax id elsewhere. An empty string when an individual applied without one. |
**country** | **string** | Two-letter country code. |
**currency** | **string** | Always &#x60;USD&#x60; for now. |
**contact_name** | **string** |  |
**contact_email** | **string** |  |
**contact_email_verified** | **bool** |  |
**contact_email_verification_sent_at** | **string** | When the latest confirmation code was sent (ISO 8601). Null once the email is confirmed. |
**contact_email_verification_expires_at** | **string** | When the latest confirmation code expires (ISO 8601). Null once the email is confirmed. |
**contact_phone** | **string** |  |
**registered_address** | **string** | The registered address. Null when none was sent; the workspace&#39;s billing address stands in. |
**registration_document_uploaded** | **bool** | Whether the company registration document is on file. |
**representative_id_uploaded** | **bool** | Whether the photo ID of the business&#39;s authorized representative is on file. |
**fee_bps** | **int** | The Zernio fee on media spend the applicant accepted, in basis points (500 &#x3D; 5%). |
**fee_accepted_at** | **\DateTime** |  |
**decision_reason** | **string** | Why the application was rejected. Null otherwise. |
**decided_at** | **\DateTime** |  |
**created_at** | **\DateTime** |  |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
