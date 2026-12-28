# # CallRecord

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**_id** | **string** |  | [optional]
**account_id** | **string** | Owning account. The unified /v1/calls/{id} detail + recording endpoints work for any channel; the channel-specific endpoints remain for account-scoped access. | [optional]
**conversation_id** | **string** | Inbox conversation with the counterparty, when one exists. | [optional]
**contact_id** | **string** | CRM Contact for the counterparty, when resolved. | [optional]
**channel** | **string** |  | [optional]
**direction** | **string** |  | [optional]
**from** | **string** | Caller number (E.164). | [optional]
**to** | **string** | Callee number (E.164). | [optional]
**forward_to** | **string** | Destination the call was routed to (tel:/sip:/wss:), snapshotted at routing time. | [optional]
**greeting** | **string** | Outbound PSTN only. Message spoken to the callee on answer. | [optional]
**status** | **string** |  | [optional]
**is_voicemail** | **bool** | True when an inbound call went to voicemail. | [optional]
**amd** | **bool** | Outbound answering-machine detection was requested for this call. | [optional]
**answered_machine** | **bool** | With &#x60;amd&#x60;, whether a machine (vs a human) answered. | [optional]
**forward_caller_id** | **string** | Caller ID presented on the forwarded leg. | [optional]
**recording_enabled** | **bool** | Effective flag for THIS call (number default + per-call override, resolved at create time). | [optional]
**transcription_enabled** | **bool** |  | [optional]
**transcription_language** | **string** |  | [optional]
**started_at** | **\DateTime** |  | [optional]
**answered_at** | **\DateTime** | Outbound calls: when the person answered. With &#x60;amd&#x60;, when the detection result arrived, so it is later than the pickup, and null if the call ended first. Always null on inbound calls. | [optional]
**bridge_started_at** | **\DateTime** | When Zernio started connecting the two sides, after any greeting or recording notice. Null if the call ended before that, and on inbound WhatsApp calls without a notice. It can be set on a call whose connection failed, whose forward destination did not pick up, or that went to voicemail.  Outbound calls without a greeting or notice: set once the connection request succeeds, null if it fails. Browser calls: when the person answered, or when the greeting or notice ended; null if the call ended before that. | [optional]
**transfer_started_at** | **\DateTime** | Internal marker, not a transfer you asked for (that is &#x60;transferredAt&#x60;). Outbound calls: the same moment as &#x60;answeredAt&#x60;, or when your browser joined on a browser call. Inbound calls: set only when one of several ringing browsers picks up. Use &#x60;bridgeStartedAt&#x60; for when the bridge started. | [optional]
**ended_at** | **\DateTime** |  | [optional]
**transferred_at** | **\DateTime** | When the call was blind-transferred (POST /v1/voice/calls/{id}/transfer). | [optional]
**duration_seconds** | **int** |  | [optional]
**end_reason** | **string** | Why the call ended. &#x60;rejected&#x60;: the other party declined or was busy. &#x60;meta_rejected&#x60;: WhatsApp refused to place an outbound WhatsApp call before the person was rung, usually because they have not allowed calls from your business or the number cannot take business calls. | [optional]
**hangup_cause** | **string** | The specific reason the call ended, such as normal_clearing, not_found or time_limit. Use it when endReason is too general. | [optional]
**sip_hangup_cause** | **string** | SIP response code that ended the call, when SIP-signalled (e.g. &#39;403&#39;, &#39;488&#39;). The real failure reason for SIP legs. | [optional]
**call_errors** | [**\Zernio\Model\CallRecordCallErrorsInner[]**](CallRecordCallErrorsInner.md) | Per-call failure log (dial failed, bridge failed, recording error). | [optional]
**recording_url** | **string** | May be expired. Resolve a fresh playable URL via GET /v1/calls/{id}/recording (any channel). | [optional]
**last_transcript_snippet** | **string** | Most recent transcript segment, for list previews. | [optional]
**content_not_retained** | **bool** | True when this team does not retain content and the call asked for a recording, a transcript or a voicemail. Use the &#x60;call.transcript_segment&#x60; and &#x60;call.recording_ready&#x60; webhooks. | [optional]
**transcript** | [**\Zernio\Model\CallRecordTranscriptInner[]**](CallRecordTranscriptInner.md) | Full transcript segments (detail endpoint only; omitted from lists). | [optional]
**billing** | [**\Zernio\Model\CallRecordBilling**](CallRecordBilling.md) |  | [optional]
**created_at** | **\DateTime** |  | [optional]
**updated_at** | **\DateTime** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
