# # ListPartnershipAdContent200ResponseMediaInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**permalink** | **string** |  | [optional]
**owner_id** | **string** |  | [optional]
**has_permission_for_partnership_ad** | **bool** | True when Meta reports the post as AD_READY or NEEDS_ATTENTION, false for INELIGIBLE or EXCLUDED. Absent when Meta reports no eligibility for the post. | [optional]
**ad_eligibility** | **string** | Meta&#39;s eligibility for the post: AD_READY, NEEDS_ATTENTION, INELIGIBLE or EXCLUDED. | [optional]
**eligibility_errors** | **string[]** | Why Meta will not run the post, or what needs attention. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
