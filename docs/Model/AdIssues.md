# # AdIssues

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**issues_info** | [**\Zernio\Model\AdIssuesIssuesInfoInner[]**](AdIssuesIssuesInfoInner.md) | Meta only. The ad&#39;s &#x60;issues_info&#x60; from the last Meta read whose issues Zernio stored: at most 10 issues, each text cut to 500 characters, with credentials redacted. A field Meta left out is absent.  It can include ad set and account level issues (see &#x60;level&#x60;), which are not necessarily why an ad was rejected.  Returned by &#x60;GET /v1/ads&#x60;, &#x60;GET /v1/ads/{adId}&#x60;, the ad of the boost and update responses and the ads of &#x60;POST /v1/ads/create&#x60;. An ad with &#x60;synced: false&#x60; carries the issues just read from Meta, and nothing is stored.  &#x60;null&#x60; when that read found no issues, when no read has stored them yet, and on every other network.  The sync adds no Meta request for this. Its recurring walk reads ads Meta lists as changed, plus the ads of changed campaigns and ad sets. An existing ad fills in when one of those reads, or a single-ad read, covers it.  A resolved issue can stay here until a later read of the ad finds none, so &#x60;null&#x60; or a listed issue is not a live answer. Read &#x60;GET /v1/ads/{adId}/review&#x60; for the issues Meta reports now. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
