# # ListCampaignAssets200ResponseBusinessLogosInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**primary_status** | **string** | Serving state of the campaign link (&#x60;campaign_asset.primary_status&#x60;): ELIGIBLE, LIMITED, NOT_ELIGIBLE, PENDING, PAUSED, REMOVED or UNKNOWN. | [optional]
**primary_status_reasons** | **string[]** | Why it is not serving at full capacity (&#x60;campaign_asset.primary_status_reasons&#x60;): ASSET_UNDER_REVIEW, ASSET_DISAPPROVED, ASSET_APPROVED_LABELED, ASSET_LINK_PAUSED or ASSET_LINK_REMOVED. | [optional]
**approval_status** | **string** | Policy approval of the asset (&#x60;asset.policy_summary.approval_status&#x60;): APPROVED, APPROVED_LIMITED, AREA_OF_INTEREST_ONLY, DISAPPROVED or UNKNOWN. | [optional]
**review_status** | **string** | Policy review progress (&#x60;asset.policy_summary.review_status&#x60;): REVIEW_IN_PROGRESS, REVIEWED, UNDER_APPEAL, ELIGIBLE_MAY_SERVE or UNKNOWN. | [optional]
**asset_resource_name** | **string** |  | [optional]
**campaign_asset_resource_name** | **string** |  | [optional]
**image_url** | **string** | Google-hosted copy of the logo. | [optional]
**width** | **int** |  | [optional]
**height** | **int** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
