# # GetPhoneNumber200ResponsePhoneNumber

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**phone_number** | **string** |  | [optional]
**label** | **string** | Optional label set by the user to organize numbers (up to 64 characters). Absent when unset. | [optional]
**status** | **string** |  | [optional]
**country** | **string** |  | [optional]
**meta_preverified_id** | **string** |  | [optional]
**meta_verification_status** | **string** |  | [optional]
**onfido_verification_url** | **string** | For a regulated number with an Onfido ID step: the link to forward to the end user. Appears once the order is placed; null otherwise. | [optional]
**end_user_first_name** | **string** |  | [optional]
**end_user_last_name** | **string** |  | [optional]
**regulatory_decline_reason** | **string** | Reviewer rejection reason when status is regulatory_declined. | [optional]
**provisioned_at** | **\DateTime** |  | [optional]
**sip_trunk_id** | **string** | SIP trunk the number is attached to; null when not trunked. While attached, enabling Calls or WhatsApp calling, requesting WhatsApp verification, and releasing the number all return 409. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
