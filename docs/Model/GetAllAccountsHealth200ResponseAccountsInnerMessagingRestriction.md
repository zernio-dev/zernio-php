# # GetAllAccountsHealth200ResponseAccountsInnerMessagingRestriction

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**code** | **int** | WhatsApp Cloud API error code. Null on Facebook and Instagram. | [optional]
**subcode** | **int** | Meta error subcode. On WhatsApp usually null, except 2593184 with code 10. | [optional]
**message** | **string** |  | [optional]
**first_seen_at** | **\DateTime** |  | [optional]
**last_seen_at** | **\DateTime** |  | [optional]
**paused_until** | **\DateTime** | When held automation DMs are next retried. Null when nothing is held. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
