# # ListWhatsAppCalls200ResponseCallsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**_id** | **string** |  | [optional]
**direction** | **string** |  | [optional]
**from** | **string** |  | [optional]
**to** | **string** |  | [optional]
**status** | **string** |  | [optional]
**started_at** | **\DateTime** |  | [optional]
**ended_at** | **\DateTime** |  | [optional]
**duration_seconds** | **int** |  | [optional]
**end_reason** | **string** | Why the call ended. &#x60;rejected&#x60;: the other party declined or was busy. &#x60;meta_rejected&#x60;: WhatsApp refused to place an outbound WhatsApp call before the person was rung, usually because they have not allowed calls from your business or the number cannot take business calls. | [optional]
**recording_url** | **string** |  | [optional]
**billing** | [**\Zernio\Model\ListWhatsAppCalls200ResponseCallsInnerBilling**](ListWhatsAppCalls200ResponseCallsInnerBilling.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
