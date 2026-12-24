# # InlineObject11

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**error** | **string** | Human-readable error message. |
**type** | **string** | Error class. Absent with &#x60;PAYMENT_REQUIRED&#x60;. | [optional]
**code** | **string** |  |
**reason** | **string** | Only with &#x60;PAYMENT_REQUIRED&#x60;: &#x60;workspace_billing_required&#x60; when the workspace has no billing set up. | [optional]
**platform** | **string** | Only with &#x60;platform_api_error&#x60;: &#x60;twitter&#x60;. | [optional]
**billing_url** | **string** | Only with &#x60;PAYMENT_REQUIRED&#x60;: the billing page where the overdue bill is paid. | [optional]
**funding_url** | **string** | Only with &#x60;insufficient_balance&#x60;, &#x60;usage_limit_reached&#x60; and &#x60;account_deletion_scheduled&#x60;: the dashboard Billing page that adds funds. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
