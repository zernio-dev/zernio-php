# # GetEventsOverviewDaily200ResponseDuplicatesRemoved

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**repeats_not_sent** | **int** | Repeats of an event a destination had already accepted, which Zernio did not send again (once per event and destination). | [optional]
**pixel_copies_merged** | **int** | Website conversions Zernio sent to a platform whose browser pixel also fired with the same event id, so the platform kept one (once per event and platform). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
