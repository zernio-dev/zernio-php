# # WebhookBlogArticle

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The platform&#39;s article id. |
**blog_id** | **string** | The blog id of &#x60;GET /v2/blogs&#x60;: &#x60;{accountId}.{platformBlogId}&#x60;. |
**platform** | **string** |  |
**title** | **string** |  |
**handle** | **string** |  |
**url** | **string** | The live address, when the platform gives one (WordPress, Wix, Webflow). |
**publish_date** | **\DateTime** | The time the article was scheduled for. |
**published_at** | **\DateTime** | When the platform published it. Null on &#x60;blog.article.failed&#x60;. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
