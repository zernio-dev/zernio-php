# # RecyclingConfig

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**enabled** | **bool** | Set to false to disable recycling on this post | [optional] [default to true]
**gap** | **int** | Number of interval units between each repost. Required when enabling recycling. | [optional]
**gap_freq** | **string** | Interval unit for the gap. Defaults to &#39;month&#39;. | [optional] [default to 'month']
**start_date** | **\DateTime** | The first copy is scheduled one &#x60;gap&#x60; after the later of this date and the post&#39;s publish time. | [optional]
**expire_count** | **int** | Stop recycling after this many copies have been created. Send null on update to clear this limit. | [optional]
**expire_date** | **\DateTime** | Stop recycling after this date, regardless of count. Send null on update to clear this limit. | [optional]
**content_variations** | **string[]** | Content variations for recycled copies. Each recycle uses the next variation, in round-robin order. Recommended for X and Pinterest to avoid duplicate content flags.  - If omitted, the original post content is used for all recycled copies. - Send an empty array [] to clear existing variations. - Must have 2+ entries when setting variations. - Platform-level customContent still overrides the base content per platform. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
