# # GetManagedAdsEnrollment200ResponseGoogleVerificationsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**managed_ad_account_id** | **string** |  |
**enrollment_id** | **string** | The business the account was opened for: Google verifies that business. | [optional]
**name** | **string** |  |
**platform_ad_account_id** | **string** | The Google Ads customer id. |
**display** | **string** | &#x60;handled&#x60;: Zernio completes the verification, nothing for you to do unless &#x60;missingDetails&#x60; lists something. &#x60;documents_needed&#x60;: upload what &#x60;needs&#x60; lists. &#x60;verify_with_google&#x60;: verify at Google, at &#x60;link&#x60;, which Zernio shared (usually for an individual applicant). |
**verified** | **bool** | With &#x60;handled&#x60;: whether Google verified the advertiser. | [optional]
**stage** | **string** | With &#x60;handled&#x60;: &#x60;not_asked&#x60; while Google has not asked for verification, &#x60;in_progress&#x60; once it has, &#x60;verified&#x60; once Google confirmed the advertiser. | [optional]
**missing_details** | **string[]** | With &#x60;handled&#x60;: what the application still lacks for Google to verify the business. Send it with &#x60;PATCH /v1/ads/managed/enrollment&#x60;, as &#x60;registeredAddress&#x60; and &#x60;registrationDocumentKey&#x60;. Absent when nothing is missing. | [optional]
**link** | **string** | With &#x60;verify_with_google&#x60;: Google&#39;s verification page. | [optional]
**needs** | **string[]** | With &#x60;documents_needed&#x60;: the documents still missing. | [optional]
**deadline** | **\DateTime** | With &#x60;documents_needed&#x60; or &#x60;verify_with_google&#x60;: Google&#39;s deadline. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
