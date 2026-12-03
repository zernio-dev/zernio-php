# # ListInboxReviews200ResponseDataInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Review identifier. For Google Business Profile this is the full review resource name (accounts/{accountId}/locations/{locationId}/reviews/{reviewId}), so it also encodes the location. | [optional]
**platform** | **string** |  | [optional]
**account_id** | **string** |  | [optional]
**account_username** | **string** |  | [optional]
**location_id** | **string** | Bare Google Business Profile location id the review belongs to. Google Business Profile only; absent for other platforms. | [optional]
**location_name** | **string** | Human-readable Google Business Profile location display name. Google Business Profile only; absent for other platforms. | [optional]
**reviewer** | [**\Zernio\Model\ListInboxReviews200ResponseDataInnerReviewer**](ListInboxReviews200ResponseDataInnerReviewer.md) |  | [optional]
**rating** | **int** | Star rating the reviewer gave, 1 to 5. Null for a Facebook recommendation without stars (see recommendationType). | [optional]
**recommendation_type** | **string** | Facebook recommendation: positive means recommends, negative means does not recommend. Null or absent when unavailable; absent for other platforms. Independent of the numeric rating. | [optional]
**text** | **string** |  | [optional]
**created** | **\DateTime** |  | [optional]
**has_reply** | **bool** |  | [optional]
**has_photos** | **bool** | Whether the review has at least one photo. Google Business Profile only; always false for other platforms. | [optional]
**photo_count** | **int** | Number of photos attached to the review (photos only; videos are not counted). Google Business Profile only; 0 for other platforms. | [optional]
**photos** | [**\Zernio\Model\ListInboxReviews200ResponseDataInnerPhotosInner[]**](ListInboxReviews200ResponseDataInnerPhotosInner.md) | Photos attached to the review. Google Business Profile only; always an empty array for other platforms. | [optional]
**reply** | [**\Zernio\Model\ListInboxReviews200ResponseDataInnerReply**](ListInboxReviews200ResponseDataInnerReply.md) |  | [optional]
**replies** | [**\Zernio\Model\ListInboxReviews200ResponseDataInnerRepliesInner[]**](ListInboxReviews200ResponseDataInnerRepliesInner.md) | Facebook only: every comment on the review, the Page&#39;s own replies and the reviewer&#39;s answers alike, in thread order (each top-level comment, oldest first, followed by its answers).  Up to 25 top-level comments and 25 answers to each. reply is the first top-level comment of the Page. Absent on Google Business Profile, which keeps a single reply. | [optional]
**review_url** | **string** |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
