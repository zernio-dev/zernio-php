# # ListSipTrunks200ResponseTrunksInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**label** | **string** |  | [optional]
**sip_host** | **string** |  | [optional]
**sip_port** | **int** |  | [optional]
**transport** | **string** |  | [optional]
**termination** | [**\Zernio\Model\ListSipTrunks200ResponseTrunksInnerTermination**](ListSipTrunks200ResponseTrunksInnerTermination.md) |  | [optional]
**numbers_attached** | **int** |  | [optional]
**outbound_status** | **string** | Whether the trunk can place outbound calls. paused_billing: billing is stopped on the paying account (empty balance, overdue payment or account hold); outbound resumes once that is cleared. disabled: switched off by Zernio support. Null when it could not be read. Inbound calls ring in every state. | [optional]
**created_at** | **\DateTime** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
