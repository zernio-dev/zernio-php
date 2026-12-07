# # CreateZernioManagedAdAccountRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**profile_id** | **string** | The profile to open the account in. |
**time_zone** | **string** | IANA time zone of the account, for example &#x60;Europe/Madrid&#x60;. Days of spend are counted in it. |
**enrollment_id** | **string** | The business the account is for: the &#x60;id&#x60; of one of the workspace&#39;s applications (&#x60;GET /v1/ads/managed/enrollment&#x60;, &#x60;enrollments&#x60;). Optional when the workspace has one business. | [optional]
**customer_legal_name** | **string** | The legal name of the business the ads are for. Without &#x60;enrollmentId&#x60;, it picks the business whose legal name matches exactly (case, punctuation and legal suffix aside). Required before the workspace has applied. | [optional]
**name** | **string** | The account&#39;s name. | [optional]
**end_advertiser_id** | **string** | Meta: the numeric id of your Facebook Page the ads are for. | [optional]
**dsa_payor** | **string** | Meta: who pays for the ads, as the EU Digital Services Act asks. | [optional]
**alert_email** | **string** | Where account alerts are emailed. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
