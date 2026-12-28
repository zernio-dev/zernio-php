# Zernio\InstagramApi

Instagram-specific read endpoints: list a connected account&#39;s Stories and fetch per-Story insights. All endpoints require an accountId parameter identifying the Instagram-connected account.

All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getInstagramAudio()**](InstagramApi.md#getInstagramAudio) | **GET** /v1/accounts/{accountId}/instagram/audio/{audioId} | Get Instagram audio metadata |
| [**getInstagramBusinessDiscovery()**](InstagramApi.md#getInstagramBusinessDiscovery) | **GET** /v1/accounts/{accountId}/instagram/business-discovery | Look up a public Instagram Business account |
| [**getInstagramMentionedComment()**](InstagramApi.md#getInstagramMentionedComment) | **GET** /v1/accounts/{accountId}/instagram/mentions/comments/{commentId} | Get a comment that mentions an Instagram account |
| [**getInstagramMentionedMedia()**](InstagramApi.md#getInstagramMentionedMedia) | **GET** /v1/accounts/{accountId}/instagram/mentions/media/{mediaId} | Get a post that mentions an Instagram account in its caption |
| [**getInstagramPublishingLimit()**](InstagramApi.md#getInstagramPublishingLimit) | **GET** /v1/accounts/{accountId}/instagram/publishing-limit | Get Instagram publishing limit |
| [**getInstagramStoryInsights()**](InstagramApi.md#getInstagramStoryInsights) | **GET** /v1/accounts/{accountId}/instagram/stories/{storyId}/insights | Get Instagram story insights |
| [**listInstagramCollaborationInvites()**](InstagramApi.md#listInstagramCollaborationInvites) | **GET** /v1/accounts/{accountId}/instagram/collaboration-invites | List the collaboration invites an Instagram account received |
| [**listInstagramLiveMedia()**](InstagramApi.md#listInstagramLiveMedia) | **GET** /v1/accounts/{accountId}/instagram/live-media | List the live broadcasts of an Instagram account |
| [**listInstagramMediaCollaborators()**](InstagramApi.md#listInstagramMediaCollaborators) | **GET** /v1/accounts/{accountId}/instagram/media/{mediaId}/collaborators | List the collaborators of an Instagram post |
| [**listInstagramStories()**](InstagramApi.md#listInstagramStories) | **GET** /v1/accounts/{accountId}/instagram/stories | List active Instagram stories |
| [**listInstagramTaggedMedia()**](InstagramApi.md#listInstagramTaggedMedia) | **GET** /v1/accounts/{accountId}/instagram/tags | List the posts an Instagram account is tagged in |
| [**respondToInstagramCollaborationInvite()**](InstagramApi.md#respondToInstagramCollaborationInvite) | **POST** /v1/accounts/{accountId}/instagram/collaboration-invites/{mediaId} | Accept or decline an Instagram collaboration invite |
| [**searchInstagramAudio()**](InstagramApi.md#searchInstagramAudio) | **GET** /v1/accounts/{accountId}/instagram/audio | Search Instagram audio |
| [**searchInstagramHashtag()**](InstagramApi.md#searchInstagramHashtag) | **GET** /v1/accounts/{accountId}/instagram/hashtag-search | Search public Instagram media by hashtag |


## `getInstagramAudio()`

```php
getInstagramAudio($account_id, $audio_id): \Zernio\Model\GetInstagramAudio200Response
```

Get Instagram audio metadata

Fetch one audio asset's metadata by ID. Use it to re-validate a stored `audioId` before a scheduled Reel publishes, or to refresh the preview `downloadUrl` (Meta expires preview URLs after roughly 1.5 days).  Only tracks Meta licenses for third-party apps resolve. The id of a song picked in the Instagram app that is not in that catalog returns a 400 naming `audioId`, as a removed track does.  Same connection requirement as the search endpoint: Facebook-Login Instagram accounts only.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of the Instagram account
$audio_id = 'audio_id_example'; // string | Instagram audio asset ID

try {
    $result = $apiInstance->getInstagramAudio($account_id, $audio_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->getInstagramAudio: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of the Instagram account | |
| **audio_id** | **string**| Instagram audio asset ID | |

### Return type

[**\Zernio\Model\GetInstagramAudio200Response**](../Model/GetInstagramAudio200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInstagramBusinessDiscovery()`

```php
getInstagramBusinessDiscovery($account_id, $username, $limit): \Zernio\Model\InstagramBusinessDiscovery
```

Look up a public Instagram Business account

Returns the public profile and most recent media of any Instagram Business or Creator account, looked up by username through one of your connected Instagram accounts. Useful for competitor and market research. Personal accounts and private accounts cannot be looked up.  Requires an Instagram account connected via **Facebook Login**. Meta serves business discovery on graph.facebook.com only, so accounts connected with classic Instagram Login receive a 400 (`instagram_business_discovery_requires_facebook_login`) and must be reconnected through Facebook Login. Any one such account can look up any public Business or Creator handle.  To reconnect, call `GET /v1/connect/instagram` with `loginMethod=facebook_login` and `reconnectAccountId`, or use \"Switch to Facebook Login\" in the account's menu on the dashboard's Connections.  `likeCount` is null when the owner hides like counts.  Media URLs are temporary, and fields Meta does not return come back as null, never omitted.  Lookups count toward your workspace's [rate limit](https://docs.zernio.com/guides/rate-limits). Meta's [Platform Rate Limits](https://developers.facebook.com/docs/graph-api/overview/rate-limiting/) also apply.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Instagram account (Facebook Login).
$username = nike; // string | Instagram handle to look up, with or without the leading @. Case-insensitive.
$limit = 12; // int | How many of the most recent media to return.

try {
    $result = $apiInstance->getInstagramBusinessDiscovery($account_id, $username, $limit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->getInstagramBusinessDiscovery: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Instagram account (Facebook Login). | |
| **username** | **string**| Instagram handle to look up, with or without the leading @. Case-insensitive. | |
| **limit** | **int**| How many of the most recent media to return. | [optional] [default to 12] |

### Return type

[**\Zernio\Model\InstagramBusinessDiscovery**](../Model/InstagramBusinessDiscovery.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInstagramMentionedComment()`

```php
getInstagramMentionedComment($account_id, $comment_id): \Zernio\Model\InstagramMentionedComment
```

Get a comment that mentions an Instagram account

Returns a comment in which another Instagram user @mentioned the connected account, with the post it was left on.  Meta sends the comment ID in its mention notification and offers no list of mentions, so this reads one mention by ID. Meta answers an error when comments are disabled on that post.  ### Requires Facebook Login  The Instagram account must be connected via **Facebook Login**. Meta serves mentions on graph.facebook.com only.  Accounts connected with classic Instagram Login receive a 400 (`instagram_mentions_require_facebook_login`) and must be reconnected through Facebook Login.  To reconnect, call `GET /v1/connect/instagram` with `loginMethod=facebook_login` and `reconnectAccountId`, or use \"Switch to Facebook Login\" in the account's menu on the dashboard's Connections.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Instagram account (Facebook Login).
$comment_id = 17894227972186120; // string | Instagram comment ID of the comment that mentions the account (digits only).

try {
    $result = $apiInstance->getInstagramMentionedComment($account_id, $comment_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->getInstagramMentionedComment: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Instagram account (Facebook Login). | |
| **comment_id** | **string**| Instagram comment ID of the comment that mentions the account (digits only). | |

### Return type

[**\Zernio\Model\InstagramMentionedComment**](../Model/InstagramMentionedComment.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInstagramMentionedMedia()`

```php
getInstagramMentionedMedia($account_id, $media_id): \Zernio\Model\InstagramMentionedMedia
```

Get a post that mentions an Instagram account in its caption

Returns a post in which another Instagram user @mentioned the connected account in the caption. Meta sends the media ID in its mention notification and offers no list of mentions, so this reads one mention by ID. Mentions in Stories are not supported by Meta.  Requires an Instagram account connected via **Facebook Login**. Meta serves mentions on graph.facebook.com only, so accounts connected with classic Instagram Login receive a 400 (`instagram_mentions_require_facebook_login`) and must be reconnected through Facebook Login.  To reconnect, call `GET /v1/connect/instagram` with `loginMethod=facebook_login` and `reconnectAccountId`, or use \"Switch to Facebook Login\" in the account's menu on the dashboard's Connections.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Instagram account (Facebook Login).
$media_id = 18027939643230671; // string | Instagram media ID of the post that mentions the account (digits only).

try {
    $result = $apiInstance->getInstagramMentionedMedia($account_id, $media_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->getInstagramMentionedMedia: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Instagram account (Facebook Login). | |
| **media_id** | **string**| Instagram media ID of the post that mentions the account (digits only). | |

### Return type

[**\Zernio\Model\InstagramMentionedMedia**](../Model/InstagramMentionedMedia.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInstagramPublishingLimit()`

```php
getInstagramPublishingLimit($account_id): \Zernio\Model\GetInstagramPublishingLimit200Response
```

Get Instagram publishing limit

Returns the account's remaining content-publishing quota for Instagram's rolling 24-hour window, so you can pace publishing and warn before the cap is reached.  `quotaUsage` counts containers published since the start of the window. Always compare against the returned `quotaTotal` rather than hardcoding a number: Meta's prose documentation and the live API disagree on the value, and the live value is authoritative.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of the Instagram account

try {
    $result = $apiInstance->getInstagramPublishingLimit($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->getInstagramPublishingLimit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of the Instagram account | |

### Return type

[**\Zernio\Model\GetInstagramPublishingLimit200Response**](../Model/GetInstagramPublishingLimit200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInstagramStoryInsights()`

```php
getInstagramStoryInsights($account_id, $story_id): \Zernio\Model\GetInstagramStoryInsights200Response
```

Get Instagram story insights

Returns metrics for a single story. The `source` field discriminates between four states:  - `live`: fetched from Meta in real time (story is still active) - `archived`: the story has expired and Zernio archived it while it was live. Metrics are the last archived reading, raised to Meta's final numbers when its `story_insights` webhook arrived (which also adds the tap breakdown). - `cached`: fetched from a persisted `story_insights` webhook payload (story has expired and was not archived) - `unavailable`: story has expired, was not archived, and Meta sent no `story_insights` webhook for it  Meta sends that webhook most reliably for accounts connected with Facebook Login or with their linked Facebook Page connected. So read insights while the story is live if you need final numbers.  Meta can report an expired story as an empty successful result rather than an error. So an expired story resolves to `archived`, `cached` or `unavailable` even though the upstream request itself succeeded.  ### Field semantics  Field semantics follow Meta's API.  - Counts below 5 may be returned as 0 due to Meta's privacy floor on small audiences. - The `navigation` field is the sum of `tapsForward + tapsBack + exits + swipesForward`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Instagram account ID
$story_id = 'story_id_example'; // string | The Instagram media ID of the story.

try {
    $result = $apiInstance->getInstagramStoryInsights($account_id, $story_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->getInstagramStoryInsights: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Instagram account ID | |
| **story_id** | **string**| The Instagram media ID of the story. | |

### Return type

[**\Zernio\Model\GetInstagramStoryInsights200Response**](../Model/GetInstagramStoryInsights200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listInstagramCollaborationInvites()`

```php
listInstagramCollaborationInvites($account_id, $limit, $cursor): \Zernio\Model\ListInstagramCollaborationInvites200Response
```

List the collaboration invites an Instagram account received

Returns the pending invites to co-author other accounts' feed posts, Reels and carousels. Stories are not supported.  Cursor-paginated: pass `nextCursor` as `cursor` to read the next page.  Requires Facebook Login. Instagram Login accounts get a 400 (`instagram_collaboration_invites_require_facebook_login`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Instagram account (Facebook Login).
$limit = 25; // int | Page size.
$cursor = 'cursor_example'; // string | The `nextCursor` of the previous page.

try {
    $result = $apiInstance->listInstagramCollaborationInvites($account_id, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->listInstagramCollaborationInvites: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Instagram account (Facebook Login). | |
| **limit** | **int**| Page size. | [optional] [default to 25] |
| **cursor** | **string**| The &#x60;nextCursor&#x60; of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListInstagramCollaborationInvites200Response**](../Model/ListInstagramCollaborationInvites200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listInstagramLiveMedia()`

```php
listInstagramLiveMedia($account_id): \Zernio\Model\ListInstagramLiveMedia200Response
```

List the live broadcasts of an Instagram account

Returns the live videos the connected Instagram account is broadcasting right now.  Meta only returns broadcasts in progress at the time of the request, so the list is empty when nothing is live (a 200, not an error).  Pair the returned `id` with comments flagged as live (the live_comments webhook field) or with a `live_comment` comment automation.  ### Requires Facebook Login  The Instagram account must be connected via **Facebook Login**. Meta documents the live_media edge on graph.facebook.com only.  Accounts connected with classic Instagram Login receive a 400 (`instagram_live_media_requires_facebook_login`) and must be reconnected through Facebook Login.  To reconnect, call `GET /v1/connect/instagram` with `loginMethod=facebook_login` and `reconnectAccountId`, or use \"Switch to Facebook Login\" in the account's menu on the dashboard's Connections.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Instagram account (Facebook Login).

try {
    $result = $apiInstance->listInstagramLiveMedia($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->listInstagramLiveMedia: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Instagram account (Facebook Login). | |

### Return type

[**\Zernio\Model\ListInstagramLiveMedia200Response**](../Model/ListInstagramLiveMedia200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listInstagramMediaCollaborators()`

```php
listInstagramMediaCollaborators($account_id, $media_id): \Zernio\Model\ListInstagramMediaCollaborators200Response
```

List the collaborators of an Instagram post

Returns the accounts invited as collaborators on one of the connected account's own posts (feed image, Reel or carousel), with whether each invitation was accepted or is still pending. Use it to check who accepted a collab post after publishing it.  Requires an Instagram account connected via **Facebook Login**. Meta serves this edge on graph.facebook.com only, so accounts connected with classic Instagram Login receive a 400 (`instagram_collaborators_require_facebook_login`) and must be reconnected through Facebook Login.  To reconnect, call `GET /v1/connect/instagram` with `loginMethod=facebook_login` and `reconnectAccountId`, or use \"Switch to Facebook Login\" in the account's menu on the dashboard's Connections.  Meta returns at most 5 collaborators and only those who allow collaborator tagging. A post without collaborators returns an empty list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Instagram account (Facebook Login).
$media_id = 18063237463112345; // string | Instagram media ID of a post published by this account (digits only, e.g. the platformPostId of a published post).

try {
    $result = $apiInstance->listInstagramMediaCollaborators($account_id, $media_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->listInstagramMediaCollaborators: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Instagram account (Facebook Login). | |
| **media_id** | **string**| Instagram media ID of a post published by this account (digits only, e.g. the platformPostId of a published post). | |

### Return type

[**\Zernio\Model\ListInstagramMediaCollaborators200Response**](../Model/ListInstagramMediaCollaborators200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listInstagramStories()`

```php
listInstagramStories($account_id, $include_expired, $limit): \Zernio\Model\ListInstagramStories200Response
```

List active Instagram stories

Returns the IG Business/Creator account's currently-active stories. Meta keeps stories live for 24h.  Pass `includeExpired=true` to also get the stories Zernio archived before they expired: their media is copied into Zernio storage while the story is live, so `mediaUrl` and `thumbnailUrl` keep working after Meta deletes the story.  Archiving needs the insights permission and covers stories posted since the account was connected (hourly readings, a final one at 23h, then Meta's end-of-story numbers when its webhook arrives).  Limitations propagated from Meta (these are NOT bugs): - 24h window only - Live videos excluded - Reshared stories not returned - `mediaUrl` may be null if Meta flagged the story for copyright - `caption`, `likeCount`, `commentsCount` do not apply to story media

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Instagram account ID
$include_expired = false; // bool | Also return archived stories that are no longer live, newest first after the live ones. Every item then carries `expired` and `metrics`.
$limit = 100; // int | Maximum number of archived stories to read when `includeExpired=true` (live stories are always all returned).

try {
    $result = $apiInstance->listInstagramStories($account_id, $include_expired, $limit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->listInstagramStories: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Instagram account ID | |
| **include_expired** | **bool**| Also return archived stories that are no longer live, newest first after the live ones. Every item then carries &#x60;expired&#x60; and &#x60;metrics&#x60;. | [optional] [default to false] |
| **limit** | **int**| Maximum number of archived stories to read when &#x60;includeExpired&#x3D;true&#x60; (live stories are always all returned). | [optional] [default to 100] |

### Return type

[**\Zernio\Model\ListInstagramStories200Response**](../Model/ListInstagramStories200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listInstagramTaggedMedia()`

```php
listInstagramTaggedMedia($account_id, $limit, $cursor): \Zernio\Model\ListInstagramTaggedMedia200Response
```

List the posts an Instagram account is tagged in

Returns the media where other Instagram users photo-tagged the connected account, newest first. Private media is never returned.  Cursor-paginated: pass `nextCursor` from the previous response as `cursor` to read the next page. `nextCursor` is null when there are no more pages. Meta does not say whether a page is the last one, so the final page can come back empty with `nextCursor` null.  Requires an Instagram account connected via **Facebook Login**. Meta does not give Instagram Login access to tagging, so accounts connected with classic Instagram Login receive a 400 (`instagram_tagged_media_requires_facebook_login`) and must be reconnected through Facebook Login.  To reconnect, call `GET /v1/connect/instagram` with `loginMethod=facebook_login` and `reconnectAccountId`, or use \"Switch to Facebook Login\" in the account's menu on the dashboard's Connections.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Instagram account (Facebook Login).
$limit = 25; // int | Page size.
$cursor = 'cursor_example'; // string | The `nextCursor` of the previous page.

try {
    $result = $apiInstance->listInstagramTaggedMedia($account_id, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->listInstagramTaggedMedia: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Instagram account (Facebook Login). | |
| **limit** | **int**| Page size. | [optional] [default to 25] |
| **cursor** | **string**| The &#x60;nextCursor&#x60; of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListInstagramTaggedMedia200Response**](../Model/ListInstagramTaggedMedia200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `respondToInstagramCollaborationInvite()`

```php
respondToInstagramCollaborationInvite($account_id, $media_id, $respond_to_instagram_collaboration_invite_request): \Zernio\Model\RespondToInstagramCollaborationInvite200Response
```

Accept or decline an Instagram collaboration invite

Accepts or declines a pending collaboration invite. Accepting shows the post on the account's profile as a co-author.  Meta allows 50 responses per account every 24 hours.  Requires Facebook Login. Instagram Login accounts get a 400 (`instagram_collaboration_invites_require_facebook_login`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Instagram account (Facebook Login).
$media_id = 18063237463112345; // string | The `mediaId` of a pending invite (digits only).
$respond_to_instagram_collaboration_invite_request = {"action":"accept"}; // \Zernio\Model\RespondToInstagramCollaborationInviteRequest

try {
    $result = $apiInstance->respondToInstagramCollaborationInvite($account_id, $media_id, $respond_to_instagram_collaboration_invite_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->respondToInstagramCollaborationInvite: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Instagram account (Facebook Login). | |
| **media_id** | **string**| The &#x60;mediaId&#x60; of a pending invite (digits only). | |
| **respond_to_instagram_collaboration_invite_request** | [**\Zernio\Model\RespondToInstagramCollaborationInviteRequest**](../Model/RespondToInstagramCollaborationInviteRequest.md)|  | |

### Return type

[**\Zernio\Model\RespondToInstagramCollaborationInvite200Response**](../Model/RespondToInstagramCollaborationInvite200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `searchInstagramAudio()`

```php
searchInstagramAudio($account_id, $audio_type, $q): \Zernio\Model\SearchInstagramAudio200Response
```

Search Instagram audio

Search Instagram's audio catalog (licensed music or original sounds), or list what is currently trending by omitting `q`. Returns up to ~30 assets; Meta exposes no pagination on this edge.  Pass the returned `audioId` as `platformSpecificData.audioConfiguration.audioId` when creating a Reel to publish it with that track.  The catalog is narrower than the Instagram app's: Meta's API only offers tracks licensed for third-party apps, for every account type. A song you can pick in the app may be missing from the results.  Requires an Instagram account connected via **Facebook Login**. Meta hosts this catalog on graph.facebook.com only, so accounts connected with classic Instagram Login receive a 400 (`instagram_audio_requires_facebook_login`) and must be reconnected through Facebook Login.  To reconnect, call `GET /v1/connect/instagram` with `loginMethod=facebook_login` and `reconnectAccountId`, or use \"Switch to Facebook Login\" in the account's menu on the dashboard's Connections.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of the Instagram account
$audio_type = 'audio_type_example'; // string | Catalog to search: licensed music or original sounds from Reels.
$q = 'q_example'; // string | Search keywords. Omit to get the current trending list.

try {
    $result = $apiInstance->searchInstagramAudio($account_id, $audio_type, $q);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->searchInstagramAudio: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of the Instagram account | |
| **audio_type** | **string**| Catalog to search: licensed music or original sounds from Reels. | |
| **q** | **string**| Search keywords. Omit to get the current trending list. | [optional] |

### Return type

[**\Zernio\Model\SearchInstagramAudio200Response**](../Model/SearchInstagramAudio200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `searchInstagramHashtag()`

```php
searchInstagramHashtag($account_id, $hashtag, $limit): \Zernio\Model\InstagramHashtagResearch
```

Search public Instagram media by hashtag

Resolves a hashtag to its Instagram hashtag ID, then returns the top and the recent public media carrying it, read through one of your connected Instagram accounts. Useful for trend, content and competitor research.  Requires an Instagram account connected via **Facebook Login**. Meta serves hashtag search on graph.facebook.com only, so accounts connected with classic Instagram Login receive a 400 (`instagram_hashtag_search_requires_facebook_login`) and must be reconnected through Facebook Login.  To reconnect, call `GET /v1/connect/instagram` with `loginMethod=facebook_login` and `reconnectAccountId`, or use \"Switch to Facebook Login\" in the account's menu on the dashboard's Connections.  **Weekly limit:** Meta lets one Instagram account search at most 30 unique hashtags in a rolling 7 days.  - Searching a hashtag again inside the window does not count twice. - `recentlySearchedCount` shows how much of the budget is used. - Past the limit the request answers 429   `instagram_hashtag_search_limit_reached` until older searches leave   the window. - Another connected account has its own budget.  `recentMedia` only holds media published in the last 24 hours. Meta returns no media for hashtags it considers sensitive or offensive, and never returns the author's username. Media URLs are temporary.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\InstagramApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Instagram account (Facebook Login).
$hashtag = interiordesign; // string | One hashtag: letters, digits or \"_\", with or without the leading #. Case-insensitive.
$limit = 24; // int | How many media to return in each of topMedia and recentMedia.

try {
    $result = $apiInstance->searchInstagramHashtag($account_id, $hashtag, $limit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling InstagramApi->searchInstagramHashtag: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Instagram account (Facebook Login). | |
| **hashtag** | **string**| One hashtag: letters, digits or \&quot;_\&quot;, with or without the leading #. Case-insensitive. | |
| **limit** | **int**| How many media to return in each of topMedia and recentMedia. | [optional] [default to 24] |

### Return type

[**\Zernio\Model\InstagramHashtagResearch**](../Model/InstagramHashtagResearch.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
