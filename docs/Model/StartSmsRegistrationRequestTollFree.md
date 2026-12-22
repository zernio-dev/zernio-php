# # StartSmsRegistrationRequestTollFree

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**business_name** | **string** |  |
**corporate_website** | **string** |  |
**phone_numbers** | **string[]** |  |
**use_case** | **string** | Toll-free use case category, such as 2FA, Order Notifications, Appointments, General Marketing or Mixed. Any other value answers 400 with the full list. |
**use_case_summary** | **string** |  |
**production_message_content** | **string** |  |
**opt_in_workflow** | **string** | How recipients opt in to your messages. |
**opt_in_workflow_image_urls** | **string[]** | Screenshot URL(s) showing the opt-in flow (at least one). |
**message_volume** | **string** | Expected monthly message volume tier. |
**additional_information** | **string** |  |
**business_addr1** | **string** |  |
**business_addr2** | **string** |  | [optional]
**business_city** | **string** |  |
**business_state** | **string** |  |
**business_zip** | **string** |  |
**business_contact_first_name** | **string** |  |
**business_contact_last_name** | **string** |  |
**business_contact_email** | **string** |  |
**business_contact_phone** | **string** |  |
**business_registration_number** | **string** |  |
**business_registration_type** | **string** | e.g. EIN (US), Companies House (UK), ABN (AU). |
**business_registration_country** | **string** | ISO 3166-1 alpha-2. |
**entity_type** | **string** | Type of organisation. The toll-free registry refuses a request without it, so leaving it out answers 400. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
