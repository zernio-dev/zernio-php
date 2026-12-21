# # CreateManagedAdsEnrollmentRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**entity_type** | **string** | Who applies: a &#x60;business&#x60;, or an &#x60;individual&#x60; (a sole trader, for example). | [optional] [default to 'business']
**profile_id** | **string** | A profile of the workspace to link the business to (404 when it is not one). | [optional]
**legal_name** | **string** | The business&#39;s registered name, or the person&#39;s full legal name with &#x60;entityType: individual&#x60;. |
**website** | **string** | The business&#39;s website (http or https). |
**industry** | **string** | The business&#39;s industry. &#x60;crypto&#x60;, &#x60;gambling&#x60;, &#x60;finance&#x60;, &#x60;health&#x60;, &#x60;weight_loss&#x60;, &#x60;political&#x60;, &#x60;dating&#x60;, &#x60;adult&#x60;, &#x60;weapons&#x60; and &#x60;tobacco&#x60; are refused (400): Meta and Google restrict them. |
**vat_id** | **string** | An EU VAT number (checked with VIES), or the business&#39;s tax id elsewhere. Required of a business; optional with &#x60;entityType: individual&#x60;, where an application without it waits for review. | [optional]
**country** | **string** | Two-letter country code of the business. |
**currency** | **string** | Only USD for now (the default). | [optional]
**contact_name** | **string** |  |
**contact_email** | **string** | An address on the website&#39;s domain. A code to confirm it is emailed to it. |
**contact_phone** | **string** |  | [optional]
**registered_address** | **string** | The registered address. Defaults to the workspace&#39;s billing address. | [optional]
**registration_document_key** | **string** | A business only: the &#x60;documentKey&#x60; of its company registration document, uploaded with &#x60;POST /v1/ads/managed/enrollment/document&#x60;. A document of another kind, or issued in another country than &#x60;country&#x60;, is refused (400) unless it could not be read clearly. | [optional]
**brand_name** | **string** | The brand or trading name the ads and the website show, when it differs from the legal name. | [optional]
**applying_for** | **string** | &#x60;own&#x60; for your own business, &#x60;client&#x60; when you apply for a client&#39;s business (an agency or freelancer). | [optional]
**client_note** | **string** | Required with &#x60;applyingFor: client&#x60;: how you work with that client, in a sentence. | [optional]
**accept_fee** | **bool** | Must be true to confirm that ad spend is charged to your balance at the amount the ad platforms bill. |
**switch_billing** | **bool** | True to switch a per-seat workspace to usage-based billing in the same request. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
