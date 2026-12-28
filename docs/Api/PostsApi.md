# Zernio\PostsApi

Create, schedule, list, update, and delete posts across all connected accounts.

All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**bulkDeletePosts()**](PostsApi.md#bulkDeletePosts) | **DELETE** /v1/posts/bulk-delete | Delete posts in bulk |
| [**bulkUploadPosts()**](PostsApi.md#bulkUploadPosts) | **POST** /v1/posts/bulk-upload | Bulk upload from CSV |
| [**createPost()**](PostsApi.md#createPost) | **POST** /v1/posts | Create post |
| [**deletePost()**](PostsApi.md#deletePost) | **DELETE** /v1/posts/{postId} | Delete post |
| [**editPost()**](PostsApi.md#editPost) | **POST** /v1/posts/{postId}/edit | Edit published post |
| [**getPost()**](PostsApi.md#getPost) | **GET** /v1/posts/{postId} | Get post |
| [**hidePost()**](PostsApi.md#hidePost) | **POST** /v1/posts/{postId}/hide | Hide post |
| [**listPosts()**](PostsApi.md#listPosts) | **GET** /v1/posts | List posts |
| [**pinPost()**](PostsApi.md#pinPost) | **POST** /v1/posts/{postId}/pin | Pin post |
| [**retryPost()**](PostsApi.md#retryPost) | **POST** /v1/posts/{postId}/retry | Retry failed post |
| [**reviewPost()**](PostsApi.md#reviewPost) | **POST** /v1/posts/{postId}/review | Approve or reject a post |
| [**setPostCommentsEnabled()**](PostsApi.md#setPostCommentsEnabled) | **POST** /v1/posts/{postId}/comments-enabled | Turn comments on or off |
| [**unpinPost()**](PostsApi.md#unpinPost) | **POST** /v1/posts/{postId}/unpin | Unpin post |
| [**unpublishPost()**](PostsApi.md#unpublishPost) | **POST** /v1/posts/{postId}/unpublish | Unpublish post |
| [**updatePost()**](PostsApi.md#updatePost) | **PUT** /v1/posts/{postId} | Update post |
| [**updatePostMetadata()**](PostsApi.md#updatePostMetadata) | **POST** /v1/posts/{postId}/update-metadata | Update post metadata |


## `bulkDeletePosts()`

```php
bulkDeletePosts($bulk_delete_posts_request): \Zernio\Model\BulkDeletePosts200Response
```

Delete posts in bulk

Deletes several posts in one call, chosen by ID or by filter.  - `postIds`: up to 100 post IDs. - `filters`: the same filters as `GET /v1/posts` (`status`, `platform`, `profileId`, `createdBy`, `dateFrom`, `dateTo`, `timezone`). Up to 500 matching posts are deleted per call; call again until the answer's counts are 0. Hidden posts are not matched.  When both are sent, `filters` wins.  Posts in any status other than `published` are deleted, with the same refunds and side effects as `DELETE /v1/posts/{postId}`. Published posts are not deleted: they are hidden from your post list (as `POST /v1/posts/{postId}/hide` does) and stay live on the platforms. Use `POST /v1/posts/{postId}/unpublish` to remove them from a platform.  The call is all or nothing on access: when any matched post is outside what the caller may delete, nothing is deleted and the answer is 400 with the IDs sorted into `unauthorizedPosts`, `publishedPosts` and `validPosts`. A profile-scoped API key must reach every account of every matched post.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$bulk_delete_posts_request = {"postIds":["6650f1c2a1b2c3d4e5f60718","6650f1c2a1b2c3d4e5f60719"]}; // \Zernio\Model\BulkDeletePostsRequest

try {
    $result = $apiInstance->bulkDeletePosts($bulk_delete_posts_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->bulkDeletePosts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **bulk_delete_posts_request** | [**\Zernio\Model\BulkDeletePostsRequest**](../Model/BulkDeletePostsRequest.md)|  | |

### Return type

[**\Zernio\Model\BulkDeletePosts200Response**](../Model/BulkDeletePosts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `bulkUploadPosts()`

```php
bulkUploadPosts($dry_run, $file): \Zernio\Model\BulkUploadResult
```

Bulk upload from CSV

Create multiple posts by uploading a CSV file. Use dryRun=true to validate without creating posts.  ### Required columns  - `platforms`, `profiles`, and a schedule: one of `schedule_time`, a `schedule_time_<platform>` override, `publish_now=true`, `use_queue=true`, or `is_draft=true`. - Content: at least one of `post_content`, `title`, or `media_urls`.  ### Aliases  A handful of columns accept the JSON field name from POST /v1/posts, since integrators infer the CSV shape from that endpoint's body. When both are present the real CSV column wins, unless it is blank for that row, in which case the alias value is used.  - `content` aliases `post_content` - `timezone` aliases `tz` - `scheduledFor` aliases `schedule_time` - `mediaUrls` aliases `media_urls`  ### Per-platform overrides  Three dynamic column prefixes, one column per platform (e.g. `schedule_time_instagram`, `custom_content_tiktok`, `custom_media_youtube`):  - `schedule_time_<platform>` - `custom_content_<platform>` - `custom_media_<platform>`  ### Other columns and warnings  - Any other column is not read. It does not error, but it is reported in the response's `warnings` array as `unknown_columns:<a,b,c>` (see BulkUploadResult), so a misnamed or unsupported column is never silently dropped. - The `hashtags` and `mentions` columns are stored on the post but not added to the caption. Put them in `post_content` (or a `custom_content_<platform>` column). A filled column adds `not_added_to_caption:<columns>` to `warnings`. - Facebook takes one video per post. Rows whose Facebook post has several videos publish the first one, and are listed in `warnings` as `facebook_first_video_only:<rows>`. A Facebook Story takes one photo or video: rows with more are listed as `facebook_story_first_item_only:<rows>`.  ### Timezone  `tz` sets the zone `schedule_time` is read in. A row without `tz` uses its profile's `timezone` (when all its target profiles share one), else UTC.  ### Row limits  - 5000 rows is a hard cap that returns 400 above it. - 500 rows is only an advisory threshold: it adds `rows_exceed_advisory_limit:500` to `warnings` and the request still processes.  ### Example  Header + one data row:  ``` post_content,platforms,profiles,schedule_time,tz \"Hello world\",instagram,MyProfile,2026-09-01 10:00,America/New_York ```

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$dry_run = false; // bool
$file = '/path/to/file.txt'; // \SplFileObject

try {
    $result = $apiInstance->bulkUploadPosts($dry_run, $file);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->bulkUploadPosts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **dry_run** | **bool**|  | [optional] [default to false] |
| **file** | **\SplFileObject****\SplFileObject**|  | [optional] |

### Return type

[**\Zernio\Model\BulkUploadResult**](../Model/BulkUploadResult.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createPost()`

```php
createPost($create_post_request, $idempotency_key, $x_request_id): \Zernio\Model\CreatePost200Response
```

Create post

Create a post, and optionally publish it in the same request. A post published immediately (`publishNow: true`) comes back with `platformPostUrl` in the response, empty for a Facebook draft (`facebookSettings.draft`).  On prepaid-balance billing, X posts are paid from the balance ($0.015 per post, $0.20 with a link). At a $0 balance, publishing to X now returns 402 `insufficient_balance` with `funding_url`, and a post saved for later waits for funds (202).  ## Optional content  `content` is optional in four cases:  - media is attached - all platforms have `customContent` - every platform entry is an X Article (`platformSpecificData.article`) - every platform entry is a LinkedIn text-free reshare (`platformSpecificData.reshareUrl` with no text)  See each platform's schema for media constraints.  ## Scheduling  Pick one of:  - `scheduledFor`: publish at the scheduled time - `publishNow: true`: publish synchronously, inside this request - `queuedFromProfile`: publish in the profile's next queue slot  With none of them and `isDraft` unset, the post is saved as a draft. `platforms` is required unless the post is a draft.  Precedence:  - `isDraft: true` wins over `publishNow` and `scheduledFor` (the post is saved, never published). - `publishNow: true` wins over `scheduledFor`. - A `scheduledFor` already in the past is not rejected: the post is published synchronously in the same request, exactly like `publishNow`.  ## Idempotency  Three layers of duplicate-protection apply, so safe-to-retry callers (network blips, n8n / Zapier retries, etc.) don't accidentally double-post. They are checked in this order:  1. An `Idempotency-Key` match (200) 2. Same-`x-request-id` retries (200) 3. The content-hash dedup (409)  ### 1. `Idempotency-Key` (recommended for retries, 24-hour window)  Send an `Idempotency-Key` header (a UUID per logical post, up to 255 characters). Reuse it when you retry after a 5xx, a timeout or a dropped connection.  A retry with the same key within 24 hours returns **HTTP 200** with the original post in the `post` field, and no new post is created.  The match is on the key alone, not on the body: a retry returns the original post even if its body differs (for example a re-uploaded media URL).  It covers drafts, and a post that was saved even though the original response was a 5xx or timed out.  - If the first request is still being processed, the retry gets **HTTP 409** with `code: idempotency_conflict` and a `Retry-After` header; retry after that delay. - If the first request failed without creating a post, the retry is processed as a new request.  Keys are scoped to your user. Never reuse a key for a different post: that post would not be created, and the earlier one would be returned instead.  ### 2. `x-request-id` retry detection (24-hour window)  A request may carry the same `x-request-id` as an earlier one AND collide with it on the content fingerprint below (same account, content and media URLs).  Then we return **HTTP 200** with the original post in the `post` field (or **HTTP 202** with `postId` if the original is still being saved) instead of a 409.  A request with the same `x-request-id` but different content is a new post. When both headers are sent, `Idempotency-Key` wins and `x-request-id` is ignored for matching.  The official Zernio SDKs auto-generate a unique `x-request-id` per call. On a generic HTTP client (curl, n8n's HTTP node, Zapier, custom code), either:  - Set a unique `x-request-id` per logical call (UUIDv4 is fine) - Or omit the header, and we'll treat each request as new  ### 3. Content-hash dedup (24-hour window)  Independently, we hash `(platform, accountId, content + media URLs)` and reject duplicates within 24 hours with **HTTP 409**. This catches genuine \"same content posted twice to the same account\" cases regardless of `x-request-id`.  The response carries `error`, `accountId`, `platform`, and `existingPostId` so you can find the original.  To intentionally re-post identical content within 24h, change something (the caption, the media, the account), because the dedup is keyed on the full content fingerprint.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_post_request = {"content":"We just launched!","platforms":[{"platform":"twitter","accountId":"64e1f0a9e2b5af0012ab34cd"}],"scheduledFor":"2024-11-01T10:00:00Z","timezone":"UTC"}; // \Zernio\Model\CreatePostRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated key (a UUID per logical post) that makes retries safe. Reuse it on every retry of the same post, especially after a 5xx or a timeout.  - A retry with the same key within 24 hours returns the original post (HTTP 200), whatever its body. - While the original is still processing, it returns 409 `idempotency_conflict` with `Retry-After`. - Longer than 255 characters returns 400.  Takes precedence over `x-request-id`. See the operation description for the full contract.
$x_request_id = 'x_request_id_example'; // string | Optional client-generated request identifier. SDKs set it automatically.  A request with the same value as an earlier one within 24 hours that also matches its content fingerprint (same account, content and media URLs) returns the original post (HTTP 200) instead of a duplicate-content 409.  It does not protect a retry whose body differs; use `Idempotency-Key` for that. See the operation description for the full idempotency contract.

try {
    $result = $apiInstance->createPost($create_post_request, $idempotency_key, $x_request_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->createPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_post_request** | [**\Zernio\Model\CreatePostRequest**](../Model/CreatePostRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated key (a UUID per logical post) that makes retries safe. Reuse it on every retry of the same post, especially after a 5xx or a timeout.  - A retry with the same key within 24 hours returns the original post (HTTP 200), whatever its body. - While the original is still processing, it returns 409 &#x60;idempotency_conflict&#x60; with &#x60;Retry-After&#x60;. - Longer than 255 characters returns 400.  Takes precedence over &#x60;x-request-id&#x60;. See the operation description for the full contract. | [optional] |
| **x_request_id** | **string**| Optional client-generated request identifier. SDKs set it automatically.  A request with the same value as an earlier one within 24 hours that also matches its content fingerprint (same account, content and media URLs) returns the original post (HTTP 200) instead of a duplicate-content 409.  It does not protect a retry whose body differs; use &#x60;Idempotency-Key&#x60; for that. See the operation description for the full idempotency contract. | [optional] |

### Return type

[**\Zernio\Model\CreatePost200Response**](../Model/CreatePost200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deletePost()`

```php
deletePost($post_id): \Zernio\Model\PostDeleteResponse
```

Delete post

Delete a post from Zernio. Upload quota is automatically refunded for draft and scheduled posts.  Any status except `published` can be deleted:  - `draft` - `scheduled` - `publishing` - `failed` - `partial` - `cancelled`  Published posts cannot be deleted; use the Unpublish endpoint instead.  ### Stopping pending entries  Deleting a `publishing` or `partial` post is how you stop entries that are still pending, for example entries held on a disconnected account.  It removes the whole post record from Zernio, including the entries that were already published. It does not remove anything already live on a platform (use Unpublish for that first if needed).  An entry that a worker has already started sending when you delete may still go out. It may also fail, because media uploaded to Zernio and not used by another post is deleted with the post.  Zernio checks for due scheduled posts every minute, so deleting a post at least a minute before its `scheduledFor` cancels it everywhere except YouTube.  A YouTube entry uploads up to 15 minutes early (a public video stays private until YouTube releases it at `scheduledFor`). Deleting the post after that upload leaves the video on YouTube.  A post whose only entry is YouTube reads `published` once that upload finishes, so it can no longer be deleted.  ### Side effects  - Analytics for entries already published are removed too. - Deleting frees the content for re-creation, so the same caption and media are no longer reported as a duplicate.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string

try {
    $result = $apiInstance->deletePost($post_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->deletePost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**|  | |

### Return type

[**\Zernio\Model\PostDeleteResponse**](../Model/PostDeleteResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `editPost()`

```php
editPost($post_id, $edit_post_request): \Zernio\Model\EditPost200Response
```

Edit published post

Edit the text of an already-published post. Supported on X, Discord, Facebook, Reddit, LinkedIn, Telegram, Pinterest, Google Business Profile, YouTube, and Slack.  When a post was published to several accounts on the same platform, pass `accountId` to pick which account's copy to edit (without it the request returns 409). Each platform enforces its own rules.  **X**  - Connected X account must have an active X Premium subscription - Must be within 1 hour of original publish time - Maximum 5 edits per tweet (enforced by X) - Threads cannot be edited, only single tweets - X assigns a NEW post ID on edit, returned as `id`  **Discord**  - No time limit and no premium requirement - The message ID is unchanged after the edit  **Facebook**  - Graph only permits editing a post that the same app created. This works on posts published through Zernio and is rejected for posts created in Meta Business Suite / Composer or by another tool - Media cannot be swapped, only the message text - Reactions, comments, and shares are preserved. The post ID is unchanged  **Reddit**  - Self-posts only. A link post has no editable body and is rejected before the write - Body only. Reddit exposes no API to edit a post title, ever - The post ID is unchanged  **LinkedIn**  - Text only, no time limit. Media, polls, articles, and reshare targets cannot be changed - Works for member and organization posts published through this API. The post keeps its ID and LinkedIn shows an \"edited\" marker - Text is limited to 3,000 characters; mentions and hashtags are preserved  **Telegram**  - No time limit; messages published through Zernio are editable indefinitely - Text posts: edits the message text (up to 4096 characters) - Media posts: edits the caption only (up to 1024 characters). The media itself cannot be swapped - For albums, the caption shown on the album (its first message) is edited - The message ID is unchanged  **Pinterest**  - Description only, maximum 800 characters. Media, link, and board cannot be changed, and a pin title derived from the old content's first line at publish stays as-is - Pinterest's pin-update endpoint is currently in closed beta. Until the app is allowlisted by Pinterest, edits are rejected with a \"beta feature not yet enabled\" error - The pin ID is unchanged  **Google Business Profile**  - Post body (summary) text only. Call-to-action, event/offer fields, and media are untouched - No time limit and no edit limit. The post ID is unchanged - The post must still exist on Google: a post deleted from the Business Profile dashboard, or an event/offer post past its end date, returns a 404  **YouTube**  - `content` replaces the video description only. The title is unchanged, even if it was originally derived from the content's first line at publish time - Title, tags, thumbnail, and privacy edits belong to `POST /v1/posts/{postId}/update-metadata` - No time window and no edit cap. The video ID is unchanged  **Slack**  - Text only, up to 4,000 characters. Media cannot be swapped, and media posts whose share message reference never resolved cannot be edited - No time limit unless workspace admins restrict message editing - The message ID is unchanged  Media edits are not supported on any platform. The post record in Zernio is updated with the new content and an edit-history entry.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string
$edit_post_request = {"platform":"facebook","content":"Updated post text with corrected information"}; // \Zernio\Model\EditPostRequest

try {
    $result = $apiInstance->editPost($post_id, $edit_post_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->editPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**|  | |
| **edit_post_request** | [**\Zernio\Model\EditPostRequest**](../Model/EditPostRequest.md)|  | |

### Return type

[**\Zernio\Model\EditPost200Response**](../Model/EditPost200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPost()`

```php
getPost($post_id): \Zernio\Model\PostGetResponse
```

Get post

Fetch a single post created through Zernio by ID. For published posts, this returns platformPostUrl for each platform. A platform draft (such as Facebook or TikTok) reads `published` with an empty or missing URL.  Passing a synced external post `_id` (from `GET /v1/external-posts` or `GET /v1/posts?source=external`) returns `404` `post_not_found`. To look up or import a single external post, call `POST /v1/posts/sync-external` with `accountId` and the platform `postId` or post `url` (requires `posts:write`). To read metrics for a stored external post ID, call `GET /v1/analytics?postId=`.  To wait for a post to publish, subscribe to the `post.published`, `post.failed` and `post.partial` webhooks instead of polling this endpoint. Each event carries the post, so no follow-up read is needed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string

try {
    $result = $apiInstance->getPost($post_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->getPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**|  | |

### Return type

[**\Zernio\Model\PostGetResponse**](../Model/PostGetResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `hidePost()`

```php
hidePost($post_id): \Zernio\Model\HidePost200Response
```

Hide post

Hides a post from your Zernio post list and calendar. Works in any status, published included. Nothing changes on the platforms: a published post stays live. To remove it from a platform, use `POST /v1/posts/{postId}/unpublish`; to remove a post that is not published, use `DELETE /v1/posts/{postId}`.  `GET /v1/posts` leaves hidden posts out unless `includeHidden=true`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string

try {
    $result = $apiInstance->hidePost($post_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->hidePost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**|  | |

### Return type

[**\Zernio\Model\HidePost200Response**](../Model/HidePost200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPosts()`

```php
listPosts($page, $limit, $offset, $cursor, $fields, $view, $updated_since, $external_id, $source, $status, $platform, $profile_id, $created_by, $from_date, $to_date, $date_from, $date_to, $include_hidden, $search, $tags, $sort_by, $account_id): \Zernio\Model\PostsListResponse
```

List posts

Returns a paginated list of posts. Published posts include platformPostUrl with the public URL on each platform. A platform draft (such as Facebook or TikTok) reads `published` with an empty or missing URL.  A query parameter that is not listed here returns 400 naming it and the accepted parameters, so a misspelled filter never silently returns the unfiltered list.  To learn when posts publish or fail, subscribe to the `post.published`, `post.failed` and `post.partial` webhooks instead of re-reading this list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$page = 1; // int | Page number (1-based)
$limit = 10; // int | Page size. Values above the maximum return 400 rather than being clamped.
$offset = 56; // int | Row offset. Takes precedence over page when both are sent; the response pagination.page is derived from it.
$cursor = 'cursor_example'; // string | Opaque cursor from a previous response's `pagination.nextCursor`. Returns the next page in the same `sortBy` order and takes precedence over `page` and `offset`.  Each cursor page costs the same however deep it is, unlike `page`/`offset`, which get slower the further you go. Prefer it to walk a long history.  - Send the same filters and `sortBy` as the request that issued it. A cursor from another `sortBy` returns 400. - Not available with `sortBy=status` or `sortBy=platform`, or with `source=external`.
$fields = status,scheduledFor,platforms; // string | Comma-separated list of post fields to return. Each post then carries `_id` plus only these fields, which makes large pages much cheaper: leave out `platforms`, `content`, `mediaItems` or `metadata` when you do not need them.  Accepted: `userId`, `title`, `content`, `mediaItems`, `platforms`, `scheduledFor`, `timezone`, `status`, `tags`, `hashtags`, `mentions`, `visibility`, `metadata`, `externalId`, `recycling`, `recycledFromPostId`, `queuedFromProfile`, `queueId`, `createdAt`, `updatedAt`.  An unknown field returns 400 naming it. `fields=_id` returns ids only. Omit it (or send it empty) for the full post. Not available with `source=external`.
$view = 'full'; // string | `full` returns the whole post. `summary` returns only what an agent needs to read a page of posts:  - Post: `_id`, `title`, `content`, `externalId`, `status`, `scheduledFor`, `timezone`, `tags`, `createdAt`, `updatedAt`, and `contentNotRetained` when set. - Each platform: `platform`, `status`, `accountId` (the id), `username`, `scheduledFor`, `publishedAt`, `platformPostId`, `platformPostUrl`, `errorMessage`, `errorCategory`. - Left out: the author (`userId`), `mediaItems`, `metadata`, `recycling`, and each platform's custom content, custom media and `platformSpecificData`. Null values are left out too.  Works with both sources. Send either `fields` or `view=summary`: both together return 400.
$updated_since = 2026-10-27T18:00:00Z; // \DateTime | Only posts whose `updatedAt` is at or after this ISO 8601 timestamp (an offset or `Z` required).  `updatedAt` moves when the post or any of its platforms changes (an edit, a status change, a platform publishing or failing). To keep a copy in sync, send the time your previous sync started instead of reading every page again.  For a stable walk, pair it with `sortBy=created-asc` and follow `pagination.nextCursor` until it is null: the cursor is keyed on (`createdAt`, `_id`), which never change, so a post edited during the walk is neither skipped nor repeated, and it comes back on the next sync.  Combines with the other filters and with `cursor`. Deleted posts are not returned. Not available with `source=external`.
$external_id = cms-article-8812; // string | Only posts whose `externalId` equals this value exactly (case-sensitive). Returns every matching post, since `externalId` is not unique.  Combines with the other filters. Not available with `source=external`.  Values stored in `metadata` cannot be filtered: set `externalId` on create or update to look a post up by your own id.
$source = 'zernio'; // string | Which collection to read. `zernio` (default) returns posts authored through Zernio. `external` returns posts synced from the platform (existing/historical posts that were published outside Zernio). Combine with `accountId` and paginate via `page`/`limit` to walk the full synced history (we keep up to the last ~12 months per account).
$status = scheduled,failed; // string | Filter posts to those in one of these statuses. Send one status or a comma-separated list of `draft`, `pending_approval`, `scheduled`, `publishing`, `published`, `partial`, `failed` and `cancelled`.
$platform = instagram,twitter,linkedin; // string | Filter posts to those with at least one destination on one of these platforms. Send one platform or a comma-separated list. Unknown platform names are ignored; when none is known the list is empty.
$profile_id = 'profile_id_example'; // string | Filter posts to these profiles, drafts filed under them included. Send one profile id (24-char hex ObjectId) or up to 100 comma-separated. A profile you cannot access returns 403. Omit it, or send `all` or an empty value, for every profile.
$created_by = 'created_by_example'; // string | Filter posts to those created by a specific team user (24-char hex ObjectId).
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Zero-padded YYYY-MM-DD, or a full ISO 8601 datetime. An empty value means no date filter; any other malformed value returns 400. The same name the other date-window filters use (ads, analytics).
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Zero-padded YYYY-MM-DD, or a full ISO 8601 datetime. An empty value means no date filter; any other malformed value returns 400. The same name the other date-window filters use (ads, analytics).
$date_from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$date_to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers
$include_hidden = false; // bool
$search = 'search_example'; // string | Search posts by text content. Not available with `source=external` (400).
$tags = job,engineering; // string | Comma-separated tags (at most 20). Returns only posts carrying every listed tag, matched exactly and case-sensitively against the tags set when the post was created. An empty value means no tag filter. `tag` is accepted as an alias.
$sort_by = 'scheduled-desc'; // string | Sort order for results.
$account_id = 'account_id_example'; // string | Filter posts to those published via a specific account (24-char hex ObjectId).

try {
    $result = $apiInstance->listPosts($page, $limit, $offset, $cursor, $fields, $view, $updated_since, $external_id, $source, $status, $platform, $profile_id, $created_by, $from_date, $to_date, $date_from, $date_to, $include_hidden, $search, $tags, $sort_by, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->listPosts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **page** | **int**| Page number (1-based) | [optional] [default to 1] |
| **limit** | **int**| Page size. Values above the maximum return 400 rather than being clamped. | [optional] [default to 10] |
| **offset** | **int**| Row offset. Takes precedence over page when both are sent; the response pagination.page is derived from it. | [optional] |
| **cursor** | **string**| Opaque cursor from a previous response&#39;s &#x60;pagination.nextCursor&#x60;. Returns the next page in the same &#x60;sortBy&#x60; order and takes precedence over &#x60;page&#x60; and &#x60;offset&#x60;.  Each cursor page costs the same however deep it is, unlike &#x60;page&#x60;/&#x60;offset&#x60;, which get slower the further you go. Prefer it to walk a long history.  - Send the same filters and &#x60;sortBy&#x60; as the request that issued it. A cursor from another &#x60;sortBy&#x60; returns 400. - Not available with &#x60;sortBy&#x3D;status&#x60; or &#x60;sortBy&#x3D;platform&#x60;, or with &#x60;source&#x3D;external&#x60;. | [optional] |
| **fields** | **string**| Comma-separated list of post fields to return. Each post then carries &#x60;_id&#x60; plus only these fields, which makes large pages much cheaper: leave out &#x60;platforms&#x60;, &#x60;content&#x60;, &#x60;mediaItems&#x60; or &#x60;metadata&#x60; when you do not need them.  Accepted: &#x60;userId&#x60;, &#x60;title&#x60;, &#x60;content&#x60;, &#x60;mediaItems&#x60;, &#x60;platforms&#x60;, &#x60;scheduledFor&#x60;, &#x60;timezone&#x60;, &#x60;status&#x60;, &#x60;tags&#x60;, &#x60;hashtags&#x60;, &#x60;mentions&#x60;, &#x60;visibility&#x60;, &#x60;metadata&#x60;, &#x60;externalId&#x60;, &#x60;recycling&#x60;, &#x60;recycledFromPostId&#x60;, &#x60;queuedFromProfile&#x60;, &#x60;queueId&#x60;, &#x60;createdAt&#x60;, &#x60;updatedAt&#x60;.  An unknown field returns 400 naming it. &#x60;fields&#x3D;_id&#x60; returns ids only. Omit it (or send it empty) for the full post. Not available with &#x60;source&#x3D;external&#x60;. | [optional] |
| **view** | **string**| &#x60;full&#x60; returns the whole post. &#x60;summary&#x60; returns only what an agent needs to read a page of posts:  - Post: &#x60;_id&#x60;, &#x60;title&#x60;, &#x60;content&#x60;, &#x60;externalId&#x60;, &#x60;status&#x60;, &#x60;scheduledFor&#x60;, &#x60;timezone&#x60;, &#x60;tags&#x60;, &#x60;createdAt&#x60;, &#x60;updatedAt&#x60;, and &#x60;contentNotRetained&#x60; when set. - Each platform: &#x60;platform&#x60;, &#x60;status&#x60;, &#x60;accountId&#x60; (the id), &#x60;username&#x60;, &#x60;scheduledFor&#x60;, &#x60;publishedAt&#x60;, &#x60;platformPostId&#x60;, &#x60;platformPostUrl&#x60;, &#x60;errorMessage&#x60;, &#x60;errorCategory&#x60;. - Left out: the author (&#x60;userId&#x60;), &#x60;mediaItems&#x60;, &#x60;metadata&#x60;, &#x60;recycling&#x60;, and each platform&#39;s custom content, custom media and &#x60;platformSpecificData&#x60;. Null values are left out too.  Works with both sources. Send either &#x60;fields&#x60; or &#x60;view&#x3D;summary&#x60;: both together return 400. | [optional] [default to &#39;full&#39;] |
| **updated_since** | **\DateTime**| Only posts whose &#x60;updatedAt&#x60; is at or after this ISO 8601 timestamp (an offset or &#x60;Z&#x60; required).  &#x60;updatedAt&#x60; moves when the post or any of its platforms changes (an edit, a status change, a platform publishing or failing). To keep a copy in sync, send the time your previous sync started instead of reading every page again.  For a stable walk, pair it with &#x60;sortBy&#x3D;created-asc&#x60; and follow &#x60;pagination.nextCursor&#x60; until it is null: the cursor is keyed on (&#x60;createdAt&#x60;, &#x60;_id&#x60;), which never change, so a post edited during the walk is neither skipped nor repeated, and it comes back on the next sync.  Combines with the other filters and with &#x60;cursor&#x60;. Deleted posts are not returned. Not available with &#x60;source&#x3D;external&#x60;. | [optional] |
| **external_id** | **string**| Only posts whose &#x60;externalId&#x60; equals this value exactly (case-sensitive). Returns every matching post, since &#x60;externalId&#x60; is not unique.  Combines with the other filters. Not available with &#x60;source&#x3D;external&#x60;.  Values stored in &#x60;metadata&#x60; cannot be filtered: set &#x60;externalId&#x60; on create or update to look a post up by your own id. | [optional] |
| **source** | **string**| Which collection to read. &#x60;zernio&#x60; (default) returns posts authored through Zernio. &#x60;external&#x60; returns posts synced from the platform (existing/historical posts that were published outside Zernio). Combine with &#x60;accountId&#x60; and paginate via &#x60;page&#x60;/&#x60;limit&#x60; to walk the full synced history (we keep up to the last ~12 months per account). | [optional] [default to &#39;zernio&#39;] |
| **status** | **string**| Filter posts to those in one of these statuses. Send one status or a comma-separated list of &#x60;draft&#x60;, &#x60;pending_approval&#x60;, &#x60;scheduled&#x60;, &#x60;publishing&#x60;, &#x60;published&#x60;, &#x60;partial&#x60;, &#x60;failed&#x60; and &#x60;cancelled&#x60;. | [optional] |
| **platform** | **string**| Filter posts to those with at least one destination on one of these platforms. Send one platform or a comma-separated list. Unknown platform names are ignored; when none is known the list is empty. | [optional] |
| **profile_id** | **string**| Filter posts to these profiles, drafts filed under them included. Send one profile id (24-char hex ObjectId) or up to 100 comma-separated. A profile you cannot access returns 403. Omit it, or send &#x60;all&#x60; or an empty value, for every profile. | [optional] |
| **created_by** | **string**| Filter posts to those created by a specific team user (24-char hex ObjectId). | [optional] |
| **from_date** | **\DateTime**| Zero-padded YYYY-MM-DD, or a full ISO 8601 datetime. An empty value means no date filter; any other malformed value returns 400. The same name the other date-window filters use (ads, analytics). | [optional] |
| **to_date** | **\DateTime**| Zero-padded YYYY-MM-DD, or a full ISO 8601 datetime. An empty value means no date filter; any other malformed value returns 400. The same name the other date-window filters use (ads, analytics). | [optional] |
| **date_from** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **date_to** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |
| **include_hidden** | **bool**|  | [optional] [default to false] |
| **search** | **string**| Search posts by text content. Not available with &#x60;source&#x3D;external&#x60; (400). | [optional] |
| **tags** | **string**| Comma-separated tags (at most 20). Returns only posts carrying every listed tag, matched exactly and case-sensitively against the tags set when the post was created. An empty value means no tag filter. &#x60;tag&#x60; is accepted as an alias. | [optional] |
| **sort_by** | **string**| Sort order for results. | [optional] [default to &#39;scheduled-desc&#39;] |
| **account_id** | **string**| Filter posts to those published via a specific account (24-char hex ObjectId). | [optional] |

### Return type

[**\Zernio\Model\PostsListResponse**](../Model/PostsListResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `pinPost()`

```php
pinPost($post_id, $pin_post_request): \Zernio\Model\PinPostResponse
```

Pin post

Pins a published Facebook Page post to the top of its Page. Only Facebook posts can be pinned; any other platform answers 400 `platform_not_supported`. Works for posts on Pages connected through Facebook Login.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string
$pin_post_request = {"platform":"facebook"}; // \Zernio\Model\PinPostRequest

try {
    $result = $apiInstance->pinPost($post_id, $pin_post_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->pinPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**|  | |
| **pin_post_request** | [**\Zernio\Model\PinPostRequest**](../Model/PinPostRequest.md)|  | |

### Return type

[**\Zernio\Model\PinPostResponse**](../Model/PinPostResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `retryPost()`

```php
retryPost($post_id, $post_retry_request): \Zernio\Model\PostRetryResponse
```

Retry failed post

Immediately retries publishing a failed or partial post and returns the updated post with a per-platform result.  - Without a body, every failed or pending platform is retried. - On a `publishing` post, only the failed platforms are retried, and the waiting ones are left alone. Listing a waiting one in `platforms` answers 400 `invalid_resource_state` and retries nothing. - Pass `platforms` to retry only some of them, for example the one platform that failed on a partial post. Platforms not listed are left alone. - Prefer this over creating the post again, which posts a second time to the platforms that already published. - If a platform's error says the post may already be live, check the profile before retrying: a retry sends the post again and can publish it twice.  A retry never collides with its own post in the 24-hour duplicate-content check. It still answers 409 when another post with identical content published, or is about to publish, to the same account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string
$post_retry_request = {"platforms":[{"platform":"twitter"}]}; // \Zernio\Model\PostRetryRequest

try {
    $result = $apiInstance->retryPost($post_id, $post_retry_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->retryPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**|  | |
| **post_retry_request** | [**\Zernio\Model\PostRetryRequest**](../Model/PostRetryRequest.md)|  | [optional] |

### Return type

[**\Zernio\Model\PostRetryResponse**](../Model/PostRetryResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `reviewPost()`

```php
reviewPost($post_id, $review_post_request): \Zernio\Model\PostGetResponse
```

Approve or reject a post

Approves or rejects a post saved with `requiresApproval: true` (status `pending_approval`). `approve` schedules the post for its `scheduledFor` and fires the `post.scheduled` webhook. When that time has already passed, the post publishes within a couple of minutes. `reject` returns the post to `draft`.  Team members who can approve a post get one email every 15 minutes listing the posts sent for their approval.  The decision, the optional `comment`, the reviewer's user id and the time are kept on the post as `metadata.review`. Returns 409 when the post is not `pending_approval`.  Any team member who can write in one of the post's profiles may review it, and so may an `approver` (a role that can only see and review posts in its profiles). A `viewer` cannot.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string
$review_post_request = {"decision":"reject","comment":"Swap the cover image before this goes out"}; // \Zernio\Model\ReviewPostRequest

try {
    $result = $apiInstance->reviewPost($post_id, $review_post_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->reviewPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**|  | |
| **review_post_request** | [**\Zernio\Model\ReviewPostRequest**](../Model/ReviewPostRequest.md)|  | |

### Return type

[**\Zernio\Model\PostGetResponse**](../Model/PostGetResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setPostCommentsEnabled()`

```php
setPostCommentsEnabled($post_id, $set_post_comments_enabled_request): \Zernio\Model\SetPostCommentsEnabledResponse
```

Turn comments on or off

Turns comments on or off on a published Instagram post, Reel or carousel, after publishing. Works for accounts connected through Instagram Login and through Facebook Login.  Only Instagram posts are supported; any other platform answers 400 `platform_not_supported`. To turn comments off at publish time instead, send `commentsEnabled: false` in the Instagram platform options when creating the post.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string
$set_post_comments_enabled_request = {"platform":"instagram","enabled":false}; // \Zernio\Model\SetPostCommentsEnabledRequest

try {
    $result = $apiInstance->setPostCommentsEnabled($post_id, $set_post_comments_enabled_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->setPostCommentsEnabled: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**|  | |
| **set_post_comments_enabled_request** | [**\Zernio\Model\SetPostCommentsEnabledRequest**](../Model/SetPostCommentsEnabledRequest.md)|  | |

### Return type

[**\Zernio\Model\SetPostCommentsEnabledResponse**](../Model/SetPostCommentsEnabledResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `unpinPost()`

```php
unpinPost($post_id, $pin_post_request): \Zernio\Model\PinPostResponse
```

Unpin post

Unpins a published Facebook Page post from the top of its Page. Only Facebook posts can be unpinned; any other platform answers 400 `platform_not_supported`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string
$pin_post_request = {platform=facebook}; // \Zernio\Model\PinPostRequest

try {
    $result = $apiInstance->unpinPost($post_id, $pin_post_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->unpinPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**|  | |
| **pin_post_request** | [**\Zernio\Model\PinPostRequest**](../Model/PinPostRequest.md)|  | |

### Return type

[**\Zernio\Model\PinPostResponse**](../Model/PinPostResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `unpublishPost()`

```php
unpublishPost($post_id, $unpublish_post_request): \Zernio\Model\UnpublishPost200Response
```

Unpublish post

Deletes a published post from the specified platform. The post record in Zernio is kept but its status is updated to cancelled. Not supported on Instagram, TikTok, or Snapchat. Threaded posts delete all items. YouTube deletion is permanent.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string
$unpublish_post_request = {"platform":"threads"}; // \Zernio\Model\UnpublishPostRequest

try {
    $result = $apiInstance->unpublishPost($post_id, $unpublish_post_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->unpublishPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**|  | |
| **unpublish_post_request** | [**\Zernio\Model\UnpublishPostRequest**](../Model/UnpublishPostRequest.md)|  | |

### Return type

[**\Zernio\Model\UnpublishPost200Response**](../Model/UnpublishPost200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updatePost()`

```php
updatePost($post_id, $update_post_request): \Zernio\Model\PostUpdateResponse
```

Update post

Update an existing post. Draft, scheduled, failed, partial, and cancelled posts can be edited. Published posts can only have their recycling config and `externalId` updated: to change the text of a live post, use `POST /v1/posts/{postId}/edit`.  To promote a draft to scheduled, send `isDraft: false` together with `scheduledFor` (or `publishNow: true`, or `queuedFromProfile`). If `isDraft` is omitted the post keeps its current draft status, so sending only `scheduledFor` to a draft returns 200 but the post remains a draft.  Non-draft updates run the same per-platform validation as post creation (media requirements, platform-specific field rules, etc.) against the resulting platforms, returning 400 on failure.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string
$update_post_request = {"content":"Updated content for our launch post!","scheduledFor":"2024-11-02T14:00:00Z"}; // \Zernio\Model\UpdatePostRequest

try {
    $result = $apiInstance->updatePost($post_id, $update_post_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->updatePost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**|  | |
| **update_post_request** | [**\Zernio\Model\UpdatePostRequest**](../Model/UpdatePostRequest.md)|  | |

### Return type

[**\Zernio\Model\PostUpdateResponse**](../Model/PostUpdateResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updatePostMetadata()`

```php
updatePostMetadata($post_id, $update_post_metadata_request): \Zernio\Model\UpdatePostMetadata200Response
```

Update post metadata

Updates metadata of a published video on the specified platform without re-uploading. Supported on YouTube and Facebook. At least one updatable field is required.  ### Platforms  - YouTube: every field below. - Facebook: `thumbnailUrl` only, on a feed video or Reel published through Zernio (post-based mode). It replaces the video's cover. Any other field, a Story, a non-video post, or direct `videoId` mode returns 400. - Instagram: not supported. Meta does not allow changing a Reel or video cover after publishing, so set `instagramThumbnail` when creating the post.  ### Two modes  1. Post-based (video published through Zernio): pass the Zernio postId in the URL and platform in the body. 2. Direct video ID (YouTube only, video uploaded outside Zernio): use _ as the postId, and pass videoId + accountId + platform in the body. The accountId is the Zernio account ID for the connected YouTube channel.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\PostsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string | Zernio post ID, or \"_\" when using direct video ID mode
$update_post_metadata_request = {"platform":"youtube","title":"Updated Video Title","description":"New SEO-optimized description","tags":["seo","marketing","tutorial"]}; // \Zernio\Model\UpdatePostMetadataRequest

try {
    $result = $apiInstance->updatePostMetadata($post_id, $update_post_metadata_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PostsApi->updatePostMetadata: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**| Zernio post ID, or \&quot;_\&quot; when using direct video ID mode | |
| **update_post_metadata_request** | [**\Zernio\Model\UpdatePostMetadataRequest**](../Model/UpdatePostMetadataRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdatePostMetadata200Response**](../Model/UpdatePostMetadata200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
