# # ListTrackingSiteRecentHits200ResponseHitsInner

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The hit&#39;s event id. |
**received_at** | **\DateTime** |  |
**event_name** | **string** | Such as &#x60;PageView&#x60;, &#x60;Purchase&#x60;, or a name the site pushed. |
**page_path** | **string** | The page&#39;s path, without its query. |
**pixels** | **string[]** | The ad pixels that fired for this hit. |
**ad_storage** | **bool** | Whether the visitor allowed ad storage. |
**bot** | **bool** | Whether the hit came from a bot. |
**unmapped** | **bool** | An event name the site sent that neither its &#x60;customEvents&#x60; nor the standard names match. It is recorded but not stored as a conversion or forwarded. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
