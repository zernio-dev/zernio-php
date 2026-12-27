# Zernio\AnalyticsApi

Post and account analytics across platforms (insights, demographics, follower history, best time to post, content decay, and aggregated metrics).

All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**cancelTrackingWindow()**](AnalyticsApi.md#cancelTrackingWindow) | **DELETE** /v1/analytics/tracking/{windowId} | Cancel a tracking window |
| [**getAnalytics()**](AnalyticsApi.md#getAnalytics) | **GET** /v1/analytics | Get post analytics |
| [**getAnalyticsDashboard()**](AnalyticsApi.md#getAnalyticsDashboard) | **GET** /v1/analytics/dashboard | Get an analytics dashboard |
| [**getAnalyticsDelta()**](AnalyticsApi.md#getAnalyticsDelta) | **GET** /v1/analytics/delta | Analytics changed since a cursor |
| [**getAnalyticsShareCard()**](AnalyticsApi.md#getAnalyticsShareCard) | **GET** /v1/analytics/share-card | Get a period&#39;s shareable stats |
| [**getAnalyticsShareCardImage()**](AnalyticsApi.md#getAnalyticsShareCardImage) | **GET** /v1/analytics/share-card/image | Get a period&#39;s share card image |
| [**getBestTimeToPost()**](AnalyticsApi.md#getBestTimeToPost) | **GET** /v1/analytics/best-time | Get best times to post |
| [**getCampaignManagerFloodlightReport()**](AnalyticsApi.md#getCampaignManagerFloodlightReport) | **GET** /v1/analytics/campaignmanager360/reports/floodlight | Get a Campaign Manager 360 Floodlight report |
| [**getCampaignManagerStandardReport()**](AnalyticsApi.md#getCampaignManagerStandardReport) | **GET** /v1/analytics/campaignmanager360/reports/standard | Get a Campaign Manager 360 standard report |
| [**getContentDecay()**](AnalyticsApi.md#getContentDecay) | **GET** /v1/analytics/content-decay | Get content performance decay |
| [**getContentFormatBreakdown()**](AnalyticsApi.md#getContentFormatBreakdown) | **GET** /v1/analytics/format-breakdown | Get performance by content format |
| [**getDailyMetrics()**](AnalyticsApi.md#getDailyMetrics) | **GET** /v1/analytics/daily-metrics | Get daily aggregated metrics |
| [**getFacebookDemographics()**](AnalyticsApi.md#getFacebookDemographics) | **GET** /v1/analytics/facebook/demographics | Get Facebook Page demographics |
| [**getFacebookPageInsights()**](AnalyticsApi.md#getFacebookPageInsights) | **GET** /v1/analytics/facebook/page-insights | Get Facebook Page insights |
| [**getFacebookPostEarnings()**](AnalyticsApi.md#getFacebookPostEarnings) | **GET** /v1/analytics/facebook/post-earnings | Get Facebook post monetization earnings |
| [**getFacebookPostReactions()**](AnalyticsApi.md#getFacebookPostReactions) | **GET** /v1/accounts/{accountId}/facebook-post-reactions | Get Facebook post reactions |
| [**getFollowerStats()**](AnalyticsApi.md#getFollowerStats) | **GET** /v1/accounts/follower-stats | Get follower stats |
| [**getGoogleAnalyticsMetadata()**](AnalyticsApi.md#getGoogleAnalyticsMetadata) | **GET** /v1/analytics/googleanalytics/metadata | List Google Analytics (GA4) dimensions and metrics |
| [**getGoogleBusinessPerformance()**](AnalyticsApi.md#getGoogleBusinessPerformance) | **GET** /v1/analytics/googlebusiness/performance | Get Google Business Profile performance metrics |
| [**getGoogleBusinessSearchKeywords()**](AnalyticsApi.md#getGoogleBusinessSearchKeywords) | **GET** /v1/analytics/googlebusiness/search-keywords | Get Google Business Profile search keywords |
| [**getInstagramAccountInsights()**](AnalyticsApi.md#getInstagramAccountInsights) | **GET** /v1/analytics/instagram/account-insights | Get Instagram insights |
| [**getInstagramDemographics()**](AnalyticsApi.md#getInstagramDemographics) | **GET** /v1/analytics/instagram/demographics | Get Instagram demographics |
| [**getInstagramFollowerHistory()**](AnalyticsApi.md#getInstagramFollowerHistory) | **GET** /v1/analytics/instagram/follower-history | Get Instagram follower history |
| [**getInstagramOnlineFollowers()**](AnalyticsApi.md#getInstagramOnlineFollowers) | **GET** /v1/analytics/instagram/online-followers | Get Instagram online followers |
| [**getLinkedInAggregateAnalytics()**](AnalyticsApi.md#getLinkedInAggregateAnalytics) | **GET** /v1/accounts/{accountId}/linkedin-aggregate-analytics | Get LinkedIn aggregate stats |
| [**getLinkedInDemographics()**](AnalyticsApi.md#getLinkedInDemographics) | **GET** /v1/analytics/linkedin/demographics | Get LinkedIn organization follower demographics |
| [**getLinkedInOrgAggregateAnalytics()**](AnalyticsApi.md#getLinkedInOrgAggregateAnalytics) | **GET** /v1/analytics/linkedin/org-aggregate-analytics | Get LinkedIn org analytics |
| [**getLinkedInPostAnalytics()**](AnalyticsApi.md#getLinkedInPostAnalytics) | **GET** /v1/accounts/{accountId}/linkedin-post-analytics | Get LinkedIn post stats |
| [**getLinkedInPostReactions()**](AnalyticsApi.md#getLinkedInPostReactions) | **GET** /v1/accounts/{accountId}/linkedin-post-reactions | Get LinkedIn post reactions |
| [**getPinterestAccountInsights()**](AnalyticsApi.md#getPinterestAccountInsights) | **GET** /v1/analytics/pinterest/account-insights | Get Pinterest account-level insights |
| [**getPostAuthenticity()**](AnalyticsApi.md#getPostAuthenticity) | **GET** /v1/posts/{postId}/authenticity | Get a post&#39;s authenticity score |
| [**getPostSamples()**](AnalyticsApi.md#getPostSamples) | **GET** /v1/analytics/samples | Get post samples |
| [**getPostTimeline()**](AnalyticsApi.md#getPostTimeline) | **GET** /v1/analytics/post-timeline | Get post analytics timeline |
| [**getPostingFrequency()**](AnalyticsApi.md#getPostingFrequency) | **GET** /v1/analytics/posting-frequency | Get frequency vs engagement |
| [**getTikTokAccountInsights()**](AnalyticsApi.md#getTikTokAccountInsights) | **GET** /v1/analytics/tiktok/account-insights | Get TikTok account-level insights |
| [**getTikTokDemographics()**](AnalyticsApi.md#getTikTokDemographics) | **GET** /v1/analytics/tiktok/demographics | Get TikTok follower demographics |
| [**getTrackingWindow()**](AnalyticsApi.md#getTrackingWindow) | **GET** /v1/analytics/tracking/{windowId} | Get a tracking window |
| [**getYouTubeChannelInsights()**](AnalyticsApi.md#getYouTubeChannelInsights) | **GET** /v1/analytics/youtube/channel-insights | Get YouTube channel insights |
| [**getYouTubeDailyViews()**](AnalyticsApi.md#getYouTubeDailyViews) | **GET** /v1/analytics/youtube/daily-views | Get YouTube daily views |
| [**getYouTubeDemographics()**](AnalyticsApi.md#getYouTubeDemographics) | **GET** /v1/analytics/youtube/demographics | Get YouTube demographics |
| [**getYouTubeVideoRetention()**](AnalyticsApi.md#getYouTubeVideoRetention) | **GET** /v1/analytics/youtube/video-retention | Get YouTube video retention curve |
| [**inspectGoogleSearchConsoleUrl()**](AnalyticsApi.md#inspectGoogleSearchConsoleUrl) | **POST** /v1/analytics/googlesearchconsole/url-inspection | Inspect a URL in Google Search Console |
| [**listExternalPosts()**](AnalyticsApi.md#listExternalPosts) | **GET** /v1/external-posts | List an account&#39;s synced posts |
| [**listFacebookTaggedPosts()**](AnalyticsApi.md#listFacebookTaggedPosts) | **GET** /v1/accounts/{accountId}/facebook-tagged-posts | List the posts a Facebook Page is tagged in |
| [**listFacebookVisitorPosts()**](AnalyticsApi.md#listFacebookVisitorPosts) | **GET** /v1/accounts/{accountId}/facebook-visitor-posts | List visitor posts on a Facebook Page |
| [**listGoogleSearchConsoleSitemaps()**](AnalyticsApi.md#listGoogleSearchConsoleSitemaps) | **GET** /v1/analytics/googlesearchconsole/sitemaps | List Google Search Console sitemaps |
| [**listPostAuthenticity()**](AnalyticsApi.md#listPostAuthenticity) | **GET** /v1/analytics/authenticity | List authenticity scores |
| [**listTrackingWindows()**](AnalyticsApi.md#listTrackingWindows) | **GET** /v1/analytics/tracking | List tracking windows |
| [**openTrackingWindow()**](AnalyticsApi.md#openTrackingWindow) | **POST** /v1/analytics/tracking | Open a tracking window |
| [**queryGoogleSearchConsoleSearchAnalytics()**](AnalyticsApi.md#queryGoogleSearchConsoleSearchAnalytics) | **POST** /v1/analytics/googlesearchconsole/search-analytics | Query Google Search Console search analytics |
| [**runGoogleAnalyticsRealtimeReport()**](AnalyticsApi.md#runGoogleAnalyticsRealtimeReport) | **POST** /v1/analytics/googleanalytics/realtime | Run a Google Analytics (GA4) realtime report |
| [**runGoogleAnalyticsReport()**](AnalyticsApi.md#runGoogleAnalyticsReport) | **POST** /v1/analytics/googleanalytics/report | Run a Google Analytics (GA4) report |
| [**syncExternalPosts()**](AnalyticsApi.md#syncExternalPosts) | **POST** /v1/posts/sync-external | Sync an external post |


## `cancelTrackingWindow()`

```php
cancelTrackingWindow($window_id): \Zernio\Model\TrackingWindowResponse
```

Cancel a tracking window

Stops tracking and returns the window with its final status. A window that already completed keeps its `completed` status and its final read. A cancelled window gets no final read and fires no `post.tracking_completed` webhook.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$window_id = 'window_id_example'; // string

try {
    $result = $apiInstance->cancelTrackingWindow($window_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->cancelTrackingWindow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **window_id** | **string**|  | |

### Return type

[**\Zernio\Model\TrackingWindowResponse**](../Model/TrackingWindowResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAnalytics()`

```php
getAnalytics($post_id, $platform, $profile_id, $account_id, $source, $from_date, $to_date, $limit, $page, $sort_by, $order, $tags, $view): \Zernio\Model\GetAnalytics200Response
```

Get post analytics

Returns analytics for posts. With postId, returns a single post. Without it, returns a paginated list with overview stats.  To keep a local copy in sync, do not poll this endpoint per account or per post. Subscribe to the `analytics.synced` webhook and read only what changed from `GET /v1/analytics/delta`.  - Accepts both Zernio Post IDs and External Post IDs (auto-resolved). - fromDate defaults to 90 days ago if omitted, max range 366 days. - Single post lookups may return 202 (sync pending) or 424 (all platforms failed). - For follower stats, use /v1/accounts/follower-stats. - Accounts creators connected to your creator campaigns are left out, here and in every other analytics, follower-stats, account health, inbox and external posts read, unless the request names their profileId or accountId.  ### Paging a large list  When the filters match a large number of posts:  - `pagination.total` and `overview.totalPosts` are an upper bound: they can count posts that are no longer returned, such as deleted posts. - A page before the last can hold fewer than `limit` posts, or none. Keep requesting pages until `page` reaches `pagination.pages` instead of stopping at a short or empty page. - Narrowing the request (a shorter `fromDate`/`toDate` window, or a `platform` or `accountId` filter) until it matches fewer posts gives an exact total and full pages.  ### LinkedIn personal accounts  Posts published through Zernio are tracked automatically. LinkedIn restricts `r_member_social`, so personal profiles have no listing API and external posts are not discovered automatically.  Import external personal posts individually via `POST /v1/posts/sync-external` with `url` or `postId`. LinkedIn only returns metrics for posts authored by the connected member; organization page analytics work for all posts.  ### Facebook Page stories  Stories on a connected Page, published through Zernio or natively, are collected while they are live and returned like any other post (platformPostUrl points to the story). Metrics for a story published through Zernio are available on its Zernio post ID.  Their lifetime metrics refresh about hourly, with a final reading shortly before the story expires at 24 hours. After that the values stay at that last reading.  Mapping:  - impressions = story media views (Meta stopped accepting per-story impressions in October 2026, so impressions equals views) - reach = unique story media viewers - views = story media views - likes = story reactions - comments = story replies - shares = story shares - clicks: always 0, because Meta exposes no link-click metric for stories  The newer way to read this is `GET /v1/metrics/posts`: by `postId` or `platformPostId`, or as a list by `accountId` or `profileId`, sorted by date or by a metric.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string | Returns analytics for a single post. Accepts Zernio Post IDs, External Post IDs and the platform's native post ID. Zernio IDs are auto-resolved to External Post analytics.
$platform = 'platform_example'; // string | Filter by platform (default \"all\"). Send one platform or a comma-separated list, such as instagram,twitter,linkedin.
$profile_id = 'profile_id_example'; // string | Filter by profile ID (default \"all\"). With a native postId, selects that profile's copy of the post.
$account_id = 'account_id_example'; // string | Filter by account ID. With a native postId, selects that account's copy of the post.
$source = 'all'; // string | Filter by post source: late (posted via Zernio API), external (synced from platform), all (default)
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive lower bound (YYYY-MM-DD). Defaults to 90 days ago if omitted. Max range is 366 days.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive upper bound (YYYY-MM-DD). Defaults to today if omitted.
$limit = 50; // int | Page size (default 50)
$page = 1; // int | Page number (default 1)
$sort_by = 'date'; // string | Sort by date, engagement, or a specific metric. Platform-specific metrics (follows, reposts, reels_skip_rate, ig_reels_*, completion_rate, profile_views, website_clicks) sort a null value as 0.
$order = 'desc'; // string | Sort order
$tags = job; // string | Comma-separated tags (at most 20). Lists only posts created through Zernio that carry every listed tag, matched exactly and case-sensitively. Up to 200 published posts can match within the date range; more returns 400 asking to narrow fromDate and toDate. Ignored when postId is set.
$view = 'full'; // string | full returns the listing as before. summary leaves out the accounts list, each platform entry's copy of analytics, the impressionSources, audienceTypes, audienceCountries and retentionCurve maps, and mediaItems (thumbnailUrl stays). Ignored when postId is set.

try {
    $result = $apiInstance->getAnalytics($post_id, $platform, $profile_id, $account_id, $source, $from_date, $to_date, $limit, $page, $sort_by, $order, $tags, $view);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getAnalytics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**| Returns analytics for a single post. Accepts Zernio Post IDs, External Post IDs and the platform&#39;s native post ID. Zernio IDs are auto-resolved to External Post analytics. | [optional] |
| **platform** | **string**| Filter by platform (default \&quot;all\&quot;). Send one platform or a comma-separated list, such as instagram,twitter,linkedin. | [optional] |
| **profile_id** | **string**| Filter by profile ID (default \&quot;all\&quot;). With a native postId, selects that profile&#39;s copy of the post. | [optional] |
| **account_id** | **string**| Filter by account ID. With a native postId, selects that account&#39;s copy of the post. | [optional] |
| **source** | **string**| Filter by post source: late (posted via Zernio API), external (synced from platform), all (default) | [optional] [default to &#39;all&#39;] |
| **from_date** | **\DateTime**| Inclusive lower bound (YYYY-MM-DD). Defaults to 90 days ago if omitted. Max range is 366 days. | [optional] |
| **to_date** | **\DateTime**| Inclusive upper bound (YYYY-MM-DD). Defaults to today if omitted. | [optional] |
| **limit** | **int**| Page size (default 50) | [optional] [default to 50] |
| **page** | **int**| Page number (default 1) | [optional] [default to 1] |
| **sort_by** | **string**| Sort by date, engagement, or a specific metric. Platform-specific metrics (follows, reposts, reels_skip_rate, ig_reels_*, completion_rate, profile_views, website_clicks) sort a null value as 0. | [optional] [default to &#39;date&#39;] |
| **order** | **string**| Sort order | [optional] [default to &#39;desc&#39;] |
| **tags** | **string**| Comma-separated tags (at most 20). Lists only posts created through Zernio that carry every listed tag, matched exactly and case-sensitively. Up to 200 published posts can match within the date range; more returns 400 asking to narrow fromDate and toDate. Ignored when postId is set. | [optional] |
| **view** | **string**| full returns the listing as before. summary leaves out the accounts list, each platform entry&#39;s copy of analytics, the impressionSources, audienceTypes, audienceCountries and retentionCurve maps, and mediaItems (thumbnailUrl stays). Ignored when postId is set. | [optional] [default to &#39;full&#39;] |

### Return type

[**\Zernio\Model\GetAnalytics200Response**](../Model/GetAnalytics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAnalyticsDashboard()`

```php
getAnalyticsDashboard($from_date, $to_date, $profile_id, $platform, $compare, $top_posts, $recent_posts): \Zernio\Model\GetAnalyticsDashboard200Response
```

Get an analytics dashboard

Everything an analytics dashboard needs in one call: window totals, follower growth, a per-day series, top posts, recent posts and, optionally, the same figures for the previous period.  All dates are UTC days.  ### Daily and total metrics  Daily and total metrics use received attribution: each day holds the engagement that arrived that day, on any post, and a post's first reading counts on its publish day. So `totals` is always the sum of `daily`.  Days computed before 2026-12-17 keep an older split: everything a post had by the end of its first sync day counts on its publish day.  ### Post lists  `topPosts` and `recentPosts` list posts published in the window with their lifetime metrics. A post cross-posted to several platforms appears once per platform.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from_date = 2026-09-01; // \DateTime | First day of the window (YYYY-MM-DD, inclusive).
$to_date = 2026-09-30; // \DateTime | Last day of the window (YYYY-MM-DD, inclusive). May equal fromDate. The window covers at most 366 days.
$profile_id = 'all'; // string | Profile ID, or \"all\" for every profile you can access.
$platform = 'all'; // string | Platform to cover (e.g. \"instagram\"), or \"all\".
$compare = 'compare_example'; // string | Set to \"previous_period\" to also return previousTotals and previousFollowers for the window of the same length that ends the day before fromDate.
$top_posts = 5; // int | How many top posts to return, ranked by engagement (likes, comments, shares and saves, the same sum as daily engagement).
$recent_posts = 10; // int | How many of the most recently published posts to return.

try {
    $result = $apiInstance->getAnalyticsDashboard($from_date, $to_date, $profile_id, $platform, $compare, $top_posts, $recent_posts);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getAnalyticsDashboard: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from_date** | **\DateTime**| First day of the window (YYYY-MM-DD, inclusive). | |
| **to_date** | **\DateTime**| Last day of the window (YYYY-MM-DD, inclusive). May equal fromDate. The window covers at most 366 days. | |
| **profile_id** | **string**| Profile ID, or \&quot;all\&quot; for every profile you can access. | [optional] [default to &#39;all&#39;] |
| **platform** | **string**| Platform to cover (e.g. \&quot;instagram\&quot;), or \&quot;all\&quot;. | [optional] [default to &#39;all&#39;] |
| **compare** | **string**| Set to \&quot;previous_period\&quot; to also return previousTotals and previousFollowers for the window of the same length that ends the day before fromDate. | [optional] |
| **top_posts** | **int**| How many top posts to return, ranked by engagement (likes, comments, shares and saves, the same sum as daily engagement). | [optional] [default to 5] |
| **recent_posts** | **int**| How many of the most recently published posts to return. | [optional] [default to 10] |

### Return type

[**\Zernio\Model\GetAnalyticsDashboard200Response**](../Model/GetAnalyticsDashboard200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAnalyticsDelta()`

```php
getAnalyticsDelta($cursor, $limit, $platform, $profile_id): \Zernio\Model\AnalyticsDeltaResponse
```

Analytics changed since a cursor

Cursor feed of the analytics snapshots that CHANGED, across every account you can read, in one paginated stream. Built for integrations that would otherwise call `GET /v1/analytics` once per connected account.  Each page carries changes from many accounts at once, so your call count scales with how much actually changed rather than with how many accounts you have.  Measured against a fleet of roughly 1,600 connected accounts: about 1,599 per-account analytics calls an hour became about 205 delta calls an hour, a 7.8x reduction.  ### Bootstrap once, then stay in sync  1. Take the cursor FIRST: call this endpoint with NO `cursor`. It answers with an empty `data` array plus the feed's current position in `nextCursor`. 2. Load your baseline from `GET /v1/analytics`, the historical endpoint. This one is a rolling 7-day change log and cannot replay history. 3. Resume from the cursor you took before the baseline.  Taking the cursor afterwards instead drops every change that lands while the baseline is loading: it is in neither the row you already read nor the feed you resume behind it.  The overlap this order creates is safe. Metrics are absolute values rather than increments, so draining it leaves every post on its newest value.  `nextCursor` is present on every response, empty pages included, so you always have something to advance with.  ### Ordering  Entries come back oldest first, in the order the feed received them. That order is NOT `syncedAt`. `syncedAt` is stamped when an account's sync cycle started, and a slow cycle writes its rows after a faster cycle that started later, so `syncedAt` can go backwards between consecutive entries.  Do not sort, filter or resume on `syncedAt`. The cursor is the only stable position, and it is opaque: pass it back verbatim, and do not parse, construct or compare cursors.  ### `hasMore: false` does not mean the feed ended  This stream has no end and `nextCursor` is never null.  - `hasMore: true`: more changes are already waiting, so call again straight away. - `hasMore: false`: you are caught up. Keep the cursor and poll again on your normal interval.  ### The newest changes settle before they are served  The feed deliberately holds back its last few seconds of writes, so that a row can never become visible behind a cursor you have already advanced past.  A read issued the instant an `analytics.synced` webhook lands will therefore often return an empty page for that account. Do not read an empty page as \"nothing changed\": poll again with the SAME cursor you last used rather than advancing.  ### Repeats inside one instant  A sync cycle occasionally records the same post twice at the same feed position. When that happens the feed delivers one of those rows, not both.  Measured over a day of production traffic, about 1.3% of rows fall in such a group and 99.4% of those groups are identical rows, so this is far more often deduplication than loss.  Metrics are absolute values rather than increments, so a later entry for the same post supersedes an earlier one.  ### Retention is 7 days  Changes older than that leave the feed. A cursor older than 6 days is rejected with a `400` (a day of margin, because expiry is lazy).  Recover the same way you bootstrapped:  1. Take a fresh cursor from a call to this endpoint with no `cursor`. 2. Re-load from `GET /v1/analytics`. 3. Resume from that cursor.  A consumer that polls at least daily never reaches this.  ### Webhook and access  Pairs with the `analytics.synced` webhook, so changes can be read on notification instead of on a timer. That event carries no cursor of its own: keep using the `nextCursor` this endpoint gave you.  Requires the same analytics access as `GET /v1/analytics`, and shares the stricter per-second rate-limit window applied to analytics endpoints.  The newer way to read this is `GET /v1/metrics/posts` with `changedSince`: the same feed and cursors, with the metric names of the catalog.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$cursor = v1.WyIyMDI2LTA5LTAxIDE3OjEyOjA0IiwiNjVmMWMwYTllMmI1YWYwMDEyYWIzNGNkIl0; // string | Opaque cursor from a previous response's `nextCursor`. Omit it to start from now: the response is then an empty page carrying the feed's current position. Rejected with a `400` when malformed, or when older than the retention window.
$limit = 50; // int | Page size. Out-of-range values are a 400, never a silent clamp.
$platform = 'platform_example'; // string | Filter to a single platform (for example \"youtube\"). Omit for every platform.
$profile_id = 'all'; // string | Filter by profile ID (default \"all\"). Must be a valid profile ID or \"all\".

try {
    $result = $apiInstance->getAnalyticsDelta($cursor, $limit, $platform, $profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getAnalyticsDelta: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **cursor** | **string**| Opaque cursor from a previous response&#39;s &#x60;nextCursor&#x60;. Omit it to start from now: the response is then an empty page carrying the feed&#39;s current position. Rejected with a &#x60;400&#x60; when malformed, or when older than the retention window. | [optional] |
| **limit** | **int**| Page size. Out-of-range values are a 400, never a silent clamp. | [optional] [default to 50] |
| **platform** | **string**| Filter to a single platform (for example \&quot;youtube\&quot;). Omit for every platform. | [optional] |
| **profile_id** | **string**| Filter by profile ID (default \&quot;all\&quot;). Must be a valid profile ID or \&quot;all\&quot;. | [optional] [default to &#39;all&#39;] |

### Return type

[**\Zernio\Model\AnalyticsDeltaResponse**](../Model/AnalyticsDeltaResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAnalyticsShareCard()`

```php
getAnalyticsShareCard($from_date, $to_date, $platform, $profile_id, $account_id, $source): \Zernio\Model\AnalyticsShareCard
```

Get a period's shareable stats

The figures of a shareable summary card for one period: exposure (views, or impressions on platforms that report no views), followers, engagement rate, interactions, posts published and the top post by views.  With `accountId`, or when the scope holds a single account, the card is about that account (`subject.kind` `account`). Otherwise it covers the workspace (`subject.kind` `workspace`) and ranks up to 6 platforms by exposure.  `GET /v1/analytics/share-card/image` draws the same figures as a PNG.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | First day of the period (`YYYY-MM-DD`, inclusive). The period covers at most 366 days.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Last day of the period (`YYYY-MM-DD`, inclusive). Defaults to today (UTC).
$platform = 'all'; // string | Filter by platform (e.g. \"instagram\", \"tiktok\"). Omit for all platforms.
$profile_id = 'all'; // string | Filter by profile ID. Omit for all profiles.
$account_id = 'account_id_example'; // string | One account to make the card about. Omit for the whole scope.
$source = 'all'; // string | Filter by post origin. \"late\" for posts published via Zernio, \"external\" for posts imported from platforms.

try {
    $result = $apiInstance->getAnalyticsShareCard($from_date, $to_date, $platform, $profile_id, $account_id, $source);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getAnalyticsShareCard: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from_date** | **\DateTime**| First day of the period (&#x60;YYYY-MM-DD&#x60;, inclusive). The period covers at most 366 days. | |
| **to_date** | **\DateTime**| Last day of the period (&#x60;YYYY-MM-DD&#x60;, inclusive). Defaults to today (UTC). | [optional] |
| **platform** | **string**| Filter by platform (e.g. \&quot;instagram\&quot;, \&quot;tiktok\&quot;). Omit for all platforms. | [optional] [default to &#39;all&#39;] |
| **profile_id** | **string**| Filter by profile ID. Omit for all profiles. | [optional] [default to &#39;all&#39;] |
| **account_id** | **string**| One account to make the card about. Omit for the whole scope. | [optional] |
| **source** | **string**| Filter by post origin. \&quot;late\&quot; for posts published via Zernio, \&quot;external\&quot; for posts imported from platforms. | [optional] [default to &#39;all&#39;] |

### Return type

[**\Zernio\Model\AnalyticsShareCard**](../Model/AnalyticsShareCard.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAnalyticsShareCardImage()`

```php
getAnalyticsShareCardImage($from_date, $to_date, $platform, $profile_id, $account_id, $source, $format, $theme, $hero, $stats, $top_post, $download): \SplFileObject
```

Get a period's share card image

Draws the figures of `GET /v1/analytics/share-card` as a PNG to post or send: 1080x1080 (`square`), 1080x1350 (`portrait`) or 1080x1920 (`story`).  `hero`, `stats` and `topPost` pick what the card shows. Every one is optional, so a URL without them draws the default card. A stat with no value in the period (a 0) is left out, and `bestPlatform` is never the headline.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | First day of the period (`YYYY-MM-DD`, inclusive). The period covers at most 366 days.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Last day of the period (`YYYY-MM-DD`, inclusive). Defaults to today (UTC).
$platform = 'all'; // string | Filter by platform (e.g. \"instagram\", \"tiktok\"). Omit for all platforms.
$profile_id = 'all'; // string | Filter by profile ID. Omit for all profiles.
$account_id = 'account_id_example'; // string | One account to make the card about. Omit for the whole scope.
$source = 'all'; // string | Filter by post origin. \"late\" for posts published via Zernio, \"external\" for posts imported from platforms.
$format = 'square'; // string | The image size.
$theme = 'coral'; // string
$hero = 'hero_example'; // string | The headline figure. Defaults to the first of views, likes, engagementRate, followers and posts with a value.
$stats = 'stats_example'; // string | Up to 4 stats under the headline, comma-separated, in the order drawn, from the `hero` values (e.g. `followersGained,engagementRate,posts,bestPlatform`). The headline is not repeated.
$top_post = True; // bool | Whether to draw the top post. Defaults to true.
$download = True; // bool | With true, the response carries `Content-Disposition` attachment with a file name naming the period and format.

try {
    $result = $apiInstance->getAnalyticsShareCardImage($from_date, $to_date, $platform, $profile_id, $account_id, $source, $format, $theme, $hero, $stats, $top_post, $download);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getAnalyticsShareCardImage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from_date** | **\DateTime**| First day of the period (&#x60;YYYY-MM-DD&#x60;, inclusive). The period covers at most 366 days. | |
| **to_date** | **\DateTime**| Last day of the period (&#x60;YYYY-MM-DD&#x60;, inclusive). Defaults to today (UTC). | [optional] |
| **platform** | **string**| Filter by platform (e.g. \&quot;instagram\&quot;, \&quot;tiktok\&quot;). Omit for all platforms. | [optional] [default to &#39;all&#39;] |
| **profile_id** | **string**| Filter by profile ID. Omit for all profiles. | [optional] [default to &#39;all&#39;] |
| **account_id** | **string**| One account to make the card about. Omit for the whole scope. | [optional] |
| **source** | **string**| Filter by post origin. \&quot;late\&quot; for posts published via Zernio, \&quot;external\&quot; for posts imported from platforms. | [optional] [default to &#39;all&#39;] |
| **format** | **string**| The image size. | [optional] [default to &#39;square&#39;] |
| **theme** | **string**|  | [optional] [default to &#39;coral&#39;] |
| **hero** | **string**| The headline figure. Defaults to the first of views, likes, engagementRate, followers and posts with a value. | [optional] |
| **stats** | **string**| Up to 4 stats under the headline, comma-separated, in the order drawn, from the &#x60;hero&#x60; values (e.g. &#x60;followersGained,engagementRate,posts,bestPlatform&#x60;). The headline is not repeated. | [optional] |
| **top_post** | **bool**| Whether to draw the top post. Defaults to true. | [optional] |
| **download** | **bool**| With true, the response carries &#x60;Content-Disposition&#x60; attachment with a file name naming the period and format. | [optional] |

### Return type

**\SplFileObject**

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `image/png`, `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getBestTimeToPost()`

```php
getBestTimeToPost($platform, $profile_id, $account_id, $source): \Zernio\Model\GetBestTimeToPost200Response
```

Get best times to post

Returns the best times to post based on historical engagement data. Groups all published posts by day of week and hour (UTC), calculating average engagement per slot. Use this to auto-schedule posts at optimal times.  The newer way to read this is `GET /v1/metrics/posts` with `groupBy=dayOfWeek,hour` and a list scope (`accountId` or `profileId`): one row per UTC weekday and hour, with any of its post metrics.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string | Filter by platform (e.g. \"instagram\", \"tiktok\"). Omit for all platforms.
$profile_id = 'profile_id_example'; // string | Filter by profile ID. Omit for all profiles.
$account_id = 'account_id_example'; // string | Filter by account ID. Omit for all accounts.
$source = 'all'; // string | Filter by post origin. \"late\" for posts published via Zernio, \"external\" for posts imported from platforms.

try {
    $result = $apiInstance->getBestTimeToPost($platform, $profile_id, $account_id, $source);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getBestTimeToPost: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**| Filter by platform (e.g. \&quot;instagram\&quot;, \&quot;tiktok\&quot;). Omit for all platforms. | [optional] |
| **profile_id** | **string**| Filter by profile ID. Omit for all profiles. | [optional] |
| **account_id** | **string**| Filter by account ID. Omit for all accounts. | [optional] |
| **source** | **string**| Filter by post origin. \&quot;late\&quot; for posts published via Zernio, \&quot;external\&quot; for posts imported from platforms. | [optional] [default to &#39;all&#39;] |

### Return type

[**\Zernio\Model\GetBestTimeToPost200Response**](../Model/GetBestTimeToPost200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCampaignManagerFloodlightReport()`

```php
getCampaignManagerFloodlightReport($account_id, $floodlight_configuration_id, $from_date, $to_date): \Zernio\Model\GetCampaignManagerFloodlightReport200Response
```

Get a Campaign Manager 360 Floodlight report

Conversions and revenue of each Floodlight activity of one Floodlight configuration, by day, from a CM360 Floodlight report. Click-through and view-through conversions are split out.  Runs like the standard report: 200 with the rows when CM360 finishes within about 20 seconds, otherwise 202 with `Retry-After`, and the same request later collects the run. Zernio reruns one saved report per CM360 user profile, named `Zernio API floodlight report`.  Needs the reports scope: 403 `campaignmanager360_reconnect_for_reports` on a connection made before reports launched, until it reconnects once.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio account ID of the Campaign Manager 360 connection.
$floodlight_configuration_id = 'floodlight_configuration_id_example'; // string | Floodlight configuration ID: the part before the colon of a destination `id` from GET /v1/ads/conversions/destinations, or, for any advertiser including one with no Floodlight activities, its `floodlightConfigurationId` in `meta.advertisers` of GET /v2/tracking/destinations.
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | First day, inclusive (YYYY-MM-DD). Defaults to 27 days before toDate.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Last day, inclusive (YYYY-MM-DD). Defaults to yesterday, Pacific time. At most 366 days after fromDate.

try {
    $result = $apiInstance->getCampaignManagerFloodlightReport($account_id, $floodlight_configuration_id, $from_date, $to_date);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getCampaignManagerFloodlightReport: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio account ID of the Campaign Manager 360 connection. | |
| **floodlight_configuration_id** | **string**| Floodlight configuration ID: the part before the colon of a destination &#x60;id&#x60; from GET /v1/ads/conversions/destinations, or, for any advertiser including one with no Floodlight activities, its &#x60;floodlightConfigurationId&#x60; in &#x60;meta.advertisers&#x60; of GET /v2/tracking/destinations. | |
| **from_date** | **\DateTime**| First day, inclusive (YYYY-MM-DD). Defaults to 27 days before toDate. | [optional] |
| **to_date** | **\DateTime**| Last day, inclusive (YYYY-MM-DD). Defaults to yesterday, Pacific time. At most 366 days after fromDate. | [optional] |

### Return type

[**\Zernio\Model\GetCampaignManagerFloodlightReport200Response**](../Model/GetCampaignManagerFloodlightReport200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCampaignManagerStandardReport()`

```php
getCampaignManagerStandardReport($account_id, $advertiser_id, $from_date, $to_date): \Zernio\Model\GetCampaignManagerStandardReport200Response
```

Get a Campaign Manager 360 standard report

Impressions, clicks, media cost and total conversions of one CM360 advertiser, by day and campaign, from a CM360 standard report.  CM360 builds reports asynchronously. Zernio starts the run and waits up to about 20 seconds: a finished report answers 200 with its rows, a longer one answers 202 with `Retry-After`.  Send the same request again after that many seconds to collect it; the run is not started twice. Finished rows are cached for 10 minutes.  Zernio reruns one saved report per CM360 user profile, named `Zernio API standard report`, instead of creating a new report on every call.  The connection needs the reports scope. New connections get it; accounts connected before reports launched answer 403 `campaignmanager360_reconnect_for_reports` until they reconnect once. `metadata.campaignmanager360.reportsEnabled` on the account says whether it has it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio account ID of the Campaign Manager 360 connection.
$advertiser_id = 'advertiser_id_example'; // string | CM360 advertiser ID, as listed in `adAccountId` by GET /v1/ads/conversions/destinations.
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | First day, inclusive (YYYY-MM-DD). Defaults to 27 days before toDate.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Last day, inclusive (YYYY-MM-DD). Defaults to yesterday, Pacific time. At most 366 days after fromDate.

try {
    $result = $apiInstance->getCampaignManagerStandardReport($account_id, $advertiser_id, $from_date, $to_date);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getCampaignManagerStandardReport: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio account ID of the Campaign Manager 360 connection. | |
| **advertiser_id** | **string**| CM360 advertiser ID, as listed in &#x60;adAccountId&#x60; by GET /v1/ads/conversions/destinations. | |
| **from_date** | **\DateTime**| First day, inclusive (YYYY-MM-DD). Defaults to 27 days before toDate. | [optional] |
| **to_date** | **\DateTime**| Last day, inclusive (YYYY-MM-DD). Defaults to yesterday, Pacific time. At most 366 days after fromDate. | [optional] |

### Return type

[**\Zernio\Model\GetCampaignManagerStandardReport200Response**](../Model/GetCampaignManagerStandardReport200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getContentDecay()`

```php
getContentDecay($platform, $profile_id, $account_id, $source): \Zernio\Model\GetContentDecay200Response
```

Get content performance decay

Returns how engagement accumulates over time after a post is published. Each bucket shows what percentage of the post's total engagement had been reached by that time window. Useful for understanding content lifespan (e.g. \"posts reach 78% of total engagement within 24 hours\").  The newer way to read this is `GET /v1/metrics/posts` with `groupBy=postAge` and a list scope (`accountId` or `profileId`): one row per post age with `engagementShareOfFinal`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string | Filter by platform (e.g. \"instagram\", \"tiktok\"). Omit for all platforms.
$profile_id = 'profile_id_example'; // string | Filter by profile ID. Omit for all profiles.
$account_id = 'account_id_example'; // string | Filter by account ID. Omit for all accounts.
$source = 'all'; // string | Filter by post origin. \"late\" for posts published via Zernio, \"external\" for posts imported from platforms.

try {
    $result = $apiInstance->getContentDecay($platform, $profile_id, $account_id, $source);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getContentDecay: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**| Filter by platform (e.g. \&quot;instagram\&quot;, \&quot;tiktok\&quot;). Omit for all platforms. | [optional] |
| **profile_id** | **string**| Filter by profile ID. Omit for all profiles. | [optional] |
| **account_id** | **string**| Filter by account ID. Omit for all accounts. | [optional] |
| **source** | **string**| Filter by post origin. \&quot;late\&quot; for posts published via Zernio, \&quot;external\&quot; for posts imported from platforms. | [optional] [default to &#39;all&#39;] |

### Return type

[**\Zernio\Model\GetContentDecay200Response**](../Model/GetContentDecay200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getContentFormatBreakdown()`

```php
getContentFormatBreakdown($platform, $profile_id, $account_id, $source, $from_date, $to_date): \Zernio\Model\GetContentFormatBreakdown200Response
```

Get performance by content format

Compares content formats (image, video, carousel, text) over a date range: how many posts of each format were published and what they received. A GIF counts as `image` and a document as `text`. `formats` is sorted by `avgEngagementRate`, the best first, and lists only formats with posts in the range.  `postCount` counts every post in the range. The metric totals and engagement rates read the newest 4,000 posts of the range.  Defaults to the last 30 days. Accounts on Telegram are left out when `platform` is omitted.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'all'; // string | Filter by platform (e.g. \"instagram\", \"tiktok\"). Omit for all platforms.
$profile_id = 'all'; // string | Filter by profile ID. Omit for all profiles.
$account_id = 'account_id_example'; // string | Filter by account ID. Omit for all accounts.
$source = 'all'; // string | Filter by post origin. \"late\" for posts published via Zernio, \"external\" for posts imported from platforms.
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive start day (`YYYY-MM-DD` or an ISO 8601 timestamp, read as its UTC day). Defaults to 30 days ago.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive end day (`YYYY-MM-DD` or an ISO 8601 timestamp, read as its UTC day). Defaults to today.

try {
    $result = $apiInstance->getContentFormatBreakdown($platform, $profile_id, $account_id, $source, $from_date, $to_date);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getContentFormatBreakdown: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**| Filter by platform (e.g. \&quot;instagram\&quot;, \&quot;tiktok\&quot;). Omit for all platforms. | [optional] [default to &#39;all&#39;] |
| **profile_id** | **string**| Filter by profile ID. Omit for all profiles. | [optional] [default to &#39;all&#39;] |
| **account_id** | **string**| Filter by account ID. Omit for all accounts. | [optional] |
| **source** | **string**| Filter by post origin. \&quot;late\&quot; for posts published via Zernio, \&quot;external\&quot; for posts imported from platforms. | [optional] [default to &#39;all&#39;] |
| **from_date** | **\DateTime**| Inclusive start day (&#x60;YYYY-MM-DD&#x60; or an ISO 8601 timestamp, read as its UTC day). Defaults to 30 days ago. | [optional] |
| **to_date** | **\DateTime**| Inclusive end day (&#x60;YYYY-MM-DD&#x60; or an ISO 8601 timestamp, read as its UTC day). Defaults to today. | [optional] |

### Return type

[**\Zernio\Model\GetContentFormatBreakdown200Response**](../Model/GetContentFormatBreakdown200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDailyMetrics()`

```php
getDailyMetrics($platform, $profile_id, $account_id, $from_date, $to_date, $source, $attribution): \Zernio\Model\GetDailyMetrics200Response
```

Get daily aggregated metrics

Returns daily aggregated analytics metrics and a per-platform breakdown. Each day includes post count, platform distribution, and summed metrics (impressions, reach, likes, comments, shares, saves, clicks, views). Defaults to the last 180 days.  `totals` sums the whole range for the applied filters (pass `accountId` for one account). With attribution \"publish\" they are the lifetime metrics of posts published in the range, with \"received\" the engagement that arrived in the range.  With \"received\", a post's first reading is the exception: it counts in `totals` only when the range holds the post's publish date.  The newer way to read this is `GET /v1/metrics/accounts` with `granularity=day`, grouped by `account`, `platform` or `none`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string | Filter by platform (e.g. \"instagram\", \"tiktok\"). Omit for all platforms.
$profile_id = 'profile_id_example'; // string | Filter by profile ID. Omit for all profiles.
$account_id = 'account_id_example'; // string | Filter by account ID
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive start date (ISO 8601). Defaults to 180 days ago.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive end date (ISO 8601). Defaults to now.
$source = 'all'; // string | Filter by post origin. \"late\" for posts published via Zernio, \"external\" for posts imported from platforms.
$attribution = 'publish'; // string | How each post's engagement is attributed to a day.  - \"publish\" (default): sums each post's lifetime total on its publish date. - \"received\": buckets the per-day increase in engagement by the day it actually arrived (engagement-over-time), so engagement on older posts appears on the day it was gained rather than the post's publish date.  With \"received\", a post's first reading is the exception: everything it had gained by then counts on its publish date, along with the post in `postCount`. Days before tracking started therefore show only that credit, for the posts published on them.  Days computed before 2026-12-17 keep an older split: everything a post had by the end of its first sync day counts on its publish date.

try {
    $result = $apiInstance->getDailyMetrics($platform, $profile_id, $account_id, $from_date, $to_date, $source, $attribution);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getDailyMetrics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**| Filter by platform (e.g. \&quot;instagram\&quot;, \&quot;tiktok\&quot;). Omit for all platforms. | [optional] |
| **profile_id** | **string**| Filter by profile ID. Omit for all profiles. | [optional] |
| **account_id** | **string**| Filter by account ID | [optional] |
| **from_date** | **\DateTime**| Inclusive start date (ISO 8601). Defaults to 180 days ago. | [optional] |
| **to_date** | **\DateTime**| Inclusive end date (ISO 8601). Defaults to now. | [optional] |
| **source** | **string**| Filter by post origin. \&quot;late\&quot; for posts published via Zernio, \&quot;external\&quot; for posts imported from platforms. | [optional] [default to &#39;all&#39;] |
| **attribution** | **string**| How each post&#39;s engagement is attributed to a day.  - \&quot;publish\&quot; (default): sums each post&#39;s lifetime total on its publish date. - \&quot;received\&quot;: buckets the per-day increase in engagement by the day it actually arrived (engagement-over-time), so engagement on older posts appears on the day it was gained rather than the post&#39;s publish date.  With \&quot;received\&quot;, a post&#39;s first reading is the exception: everything it had gained by then counts on its publish date, along with the post in &#x60;postCount&#x60;. Days before tracking started therefore show only that credit, for the posts published on them.  Days computed before 2026-12-17 keep an older split: everything a post had by the end of its first sync day counts on its publish date. | [optional] [default to &#39;publish&#39;] |

### Return type

[**\Zernio\Model\GetDailyMetrics200Response**](../Model/GetDailyMetrics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getFacebookDemographics()`

```php
getFacebookDemographics($account_id, $breakdown): \Zernio\Model\GetFacebookDemographics200Response
```

Get Facebook Page demographics

Returns the follower breakdown of a connected Facebook Page by country and/or city, from Meta's latest daily snapshot.  ### Keys  - Country keys are ISO 3166-1 alpha-2 codes. - City keys are \"City, Region, Country\" strings as Meta returns them.  ### Limits  Meta removed age and gender demographics for Pages (page_fans_gender_age) on November 15 2025 with no replacement, so only country and city are available.  Meta reports small counts at a privacy floor, so the long tail can show identical low values.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the Facebook account
$breakdown = 'breakdown_example'; // string | Comma-separated list of demographic dimensions: country, city. Defaults to both if omitted.

try {
    $result = $apiInstance->getFacebookDemographics($account_id, $breakdown);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getFacebookDemographics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the Facebook account | |
| **breakdown** | **string**| Comma-separated list of demographic dimensions: country, city. Defaults to both if omitted. | [optional] |

### Return type

[**\Zernio\Model\GetFacebookDemographics200Response**](../Model/GetFacebookDemographics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getFacebookPageInsights()`

```php
getFacebookPageInsights($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type): \Zernio\Model\InstagramAccountInsightsResponse
```

Get Facebook Page insights

Returns page-level Facebook insights (media views, reach, views, post engagements, reaction counts, video metrics, follower counts). The response shape matches /v1/analytics/instagram/account-insights, so the same client handling works across platforms.  Max 89 days, defaults to last 30 days.  ### Metric names  Metric names track the current (post-November 2025) Meta Graph API. These legacy metrics were deprecated by Meta on November 15, 2025 and are NOT accepted by this endpoint:  - page_impressions - page_fans - page_fan_adds - page_fan_removes  page_impressions_unique is deprecated above Graph API v25 and is not accepted; use page_total_media_view_unique. Meta's Page Insights reference (https://developers.facebook.com/docs/graph-api/reference/insights) also deprecates a number of Page Insights metrics for all API versions by June 15, 2026.  Use the replacements below. Because Meta did not provide direct adds/removes replacements, Zernio synthesizes followers_gained / followers_lost from the daily follower snapshotter.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the connected Facebook Page.
$metrics = 'metrics_example'; // string | Comma-separated list of metrics. Defaults to \"page_media_view,page_post_engagements,page_follows,followers_gained,followers_lost\".  **Live Meta metrics** (current names, post-Nov-2025):  - page_media_view (replaces deprecated page_impressions) - page_total_media_view_unique (reach: unique viewers, replaces deprecated page_impressions_unique). The reach total sums daily unique viewers, not unique people over the range: a viewer seen on several days counts once per day. For a range of exactly 28 days it is Meta's 28-day unique viewers when Meta returns them. - page_views_total - page_post_engagements (content interactions: reactions, comments, shares and more) - page_video_views - page_video_view_time - page_follows (replaces deprecated page_fans) - page_actions_post_reactions_like_total, page_actions_post_reactions_love_total, page_actions_post_reactions_wow_total, page_actions_post_reactions_haha_total, page_actions_post_reactions_sorry_total, page_actions_post_reactions_anger_total (reactions by type; like includes care)  **Zernio-synthesized** from daily follower snapshots (filling the Nov-2025 gap left by the page_fan_adds / page_fan_removes deprecation):  - followers_gained - followers_lost  **Monetization** (opt-in, not in the defaults):  - content_monetization_earnings: an object per day, always with unit \"micro_amount\" and an ISO 4217 \"currency\". - monetization_approximate_earnings: a bare number per day; unit is always \"unspecified\" and \"currency\" always null.  Each monetization metric costs its own Graph call, so requesting both adds two calls. Values are approximate and Meta restates them later. The two are on different scales and not comparable. Both keep daily \"values\" on every metricType and are never rescaled by Zernio.  Earnings are Page-level daily buckets and \"total\" is their sum. Meta does not document whether a bucket is that day's earnings or a running total, and every Page measured so far earned exactly 0.  Reconcile \"total\" against the Page's Meta export before relying on it (daily \"values\" are always returned for this).  Per-post lifetime earnings: GET /v1/analytics/facebook/post-earnings.  A Page not enrolled in monetization, or that earned nothing, returns normal daily buckets of 0 in \"metrics\" (Meta does not distinguish them), so a 0 total does NOT mean the Page is enrolled.  \"unavailableMetrics\" covers the narrower case where Meta returned no bucket at all (\"no_data\") or rejected the request; the metric is then omitted from \"metrics\" rather than reported as 0.
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date (YYYY-MM-DD). Defaults to 30 days ago.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date (YYYY-MM-DD). Defaults to today.
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$until = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers
$metric_type = 'total_value'; // string | \"total_value\" (default) returns aggregated totals only. \"time_series\" returns daily values in the \"values\" array.

try {
    $result = $apiInstance->getFacebookPageInsights($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getFacebookPageInsights: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the connected Facebook Page. | |
| **metrics** | **string**| Comma-separated list of metrics. Defaults to \&quot;page_media_view,page_post_engagements,page_follows,followers_gained,followers_lost\&quot;.  **Live Meta metrics** (current names, post-Nov-2025):  - page_media_view (replaces deprecated page_impressions) - page_total_media_view_unique (reach: unique viewers, replaces deprecated page_impressions_unique). The reach total sums daily unique viewers, not unique people over the range: a viewer seen on several days counts once per day. For a range of exactly 28 days it is Meta&#39;s 28-day unique viewers when Meta returns them. - page_views_total - page_post_engagements (content interactions: reactions, comments, shares and more) - page_video_views - page_video_view_time - page_follows (replaces deprecated page_fans) - page_actions_post_reactions_like_total, page_actions_post_reactions_love_total, page_actions_post_reactions_wow_total, page_actions_post_reactions_haha_total, page_actions_post_reactions_sorry_total, page_actions_post_reactions_anger_total (reactions by type; like includes care)  **Zernio-synthesized** from daily follower snapshots (filling the Nov-2025 gap left by the page_fan_adds / page_fan_removes deprecation):  - followers_gained - followers_lost  **Monetization** (opt-in, not in the defaults):  - content_monetization_earnings: an object per day, always with unit \&quot;micro_amount\&quot; and an ISO 4217 \&quot;currency\&quot;. - monetization_approximate_earnings: a bare number per day; unit is always \&quot;unspecified\&quot; and \&quot;currency\&quot; always null.  Each monetization metric costs its own Graph call, so requesting both adds two calls. Values are approximate and Meta restates them later. The two are on different scales and not comparable. Both keep daily \&quot;values\&quot; on every metricType and are never rescaled by Zernio.  Earnings are Page-level daily buckets and \&quot;total\&quot; is their sum. Meta does not document whether a bucket is that day&#39;s earnings or a running total, and every Page measured so far earned exactly 0.  Reconcile \&quot;total\&quot; against the Page&#39;s Meta export before relying on it (daily \&quot;values\&quot; are always returned for this).  Per-post lifetime earnings: GET /v1/analytics/facebook/post-earnings.  A Page not enrolled in monetization, or that earned nothing, returns normal daily buckets of 0 in \&quot;metrics\&quot; (Meta does not distinguish them), so a 0 total does NOT mean the Page is enrolled.  \&quot;unavailableMetrics\&quot; covers the narrower case where Meta returned no bucket at all (\&quot;no_data\&quot;) or rejected the request; the metric is then omitted from \&quot;metrics\&quot; rather than reported as 0. | [optional] |
| **from_date** | **\DateTime**| Start date (YYYY-MM-DD). Defaults to 30 days ago. | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD). Defaults to today. | [optional] |
| **since** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **until** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |
| **metric_type** | **string**| \&quot;total_value\&quot; (default) returns aggregated totals only. \&quot;time_series\&quot; returns daily values in the \&quot;values\&quot; array. | [optional] [default to &#39;total_value&#39;] |

### Return type

[**\Zernio\Model\InstagramAccountInsightsResponse**](../Model/InstagramAccountInsightsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getFacebookPostEarnings()`

```php
getFacebookPostEarnings($account_id, $post_id, $metrics): \Zernio\Model\FacebookPostEarningsResponse
```

Get Facebook post monetization earnings

Returns lifetime monetization earnings for ONE Facebook post, read live from Meta on every request.  ### Lifetime totals only  Earnings are CUMULATIVE since the post was published, not earnings within a date range. So this endpoint takes no since/until, and the totals must not be summed across dates or across posts. Page-level daily earnings live on /v1/analytics/facebook/page-insights.  ### Zeros and missing metrics  - A post on a Page that is not enrolled in monetization, or that earned nothing, returns \"total\": 0 rather than an error: Meta does not distinguish the two. - A metric Meta returned no bucket for at all is reported in \"unavailableMetrics\" and omitted from \"metrics\", never as a 0.  Amounts are the platform's raw numbers in the stated \"unit\" and are never rescaled by Zernio.  ### Rejected parameters  These are rejected with 400:  - \"breakdown\": breakdown dimensions are not exposed. - \"since\", \"until\", \"period\", and \"metricType\": scoping this endpoint to a window is not possible.  Silently returning the lifetime total for a window would let a caller sum a year of weekly requests into a figure ~52x the post's real earnings.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the connected Facebook Page.
$post_id = 'post_id_example'; // string | The platform post ID, exactly as returned in platformAnalytics[].platformPostId by /v1/analytics: \"{pageId}_{postId}\", or the bare video ID for Reels.
$metrics = 'metrics_example'; // string | Comma-separated list of monetization metrics. Defaults to both:   - content_monetization_earnings   - monetization_approximate_earnings  content_monetization_earnings always carries unit \"micro_amount\" plus an ISO 4217 \"currency\". monetization_approximate_earnings is always a bare number, so its unit is \"unspecified\" and its \"currency\" is null. The two are on different scales and are not comparable to each other. Any other metric name is rejected with 400.

try {
    $result = $apiInstance->getFacebookPostEarnings($account_id, $post_id, $metrics);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getFacebookPostEarnings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the connected Facebook Page. | |
| **post_id** | **string**| The platform post ID, exactly as returned in platformAnalytics[].platformPostId by /v1/analytics: \&quot;{pageId}_{postId}\&quot;, or the bare video ID for Reels. | |
| **metrics** | **string**| Comma-separated list of monetization metrics. Defaults to both:   - content_monetization_earnings   - monetization_approximate_earnings  content_monetization_earnings always carries unit \&quot;micro_amount\&quot; plus an ISO 4217 \&quot;currency\&quot;. monetization_approximate_earnings is always a bare number, so its unit is \&quot;unspecified\&quot; and its \&quot;currency\&quot; is null. The two are on different scales and are not comparable to each other. Any other metric name is rejected with 400. | [optional] |

### Return type

[**\Zernio\Model\FacebookPostEarningsResponse**](../Model/FacebookPostEarningsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getFacebookPostReactions()`

```php
getFacebookPostReactions($account_id, $post_id): \Zernio\Model\GetFacebookPostReactions200Response
```

Get Facebook post reactions

Returns the reaction breakdown for a Facebook Page post: a count per reaction type plus the overall total.  The whole breakdown is fetched in a single Graph call. The post analytics endpoint reports only an aggregate reaction count (surfaced there as `likes`), so use this endpoint when you need per-type counts.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of the Facebook Page account
$post_id = 1234567890_9876543210; // string | The Facebook post ID

try {
    $result = $apiInstance->getFacebookPostReactions($account_id, $post_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getFacebookPostReactions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of the Facebook Page account | |
| **post_id** | **string**| The Facebook post ID | |

### Return type

[**\Zernio\Model\GetFacebookPostReactions200Response**](../Model/GetFacebookPostReactions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getFollowerStats()`

```php
getFollowerStats($account_ids, $profile_id, $from_date, $to_date, $granularity, $limit, $cursor): \Zernio\Model\FollowerStatsResponse
```

Get follower stats

Returns follower count history and growth metrics for connected accounts. Requires analytics access. Follower counts are refreshed once per day.  ### Limits  - At most 25 accounts per request: up to 25 `accountIds`, or a page of accounts. More than 25 `accountIds` returns 400. - Without `accountIds`, the response is the first page of 25 accounts even when `limit` and `cursor` are omitted. Pass `pagination.nextCursor` back as `cursor` for the next one. - When that default page cuts the list, the response also carries a `warning` and the headers `X-Result-Truncated: true` and `X-Result-Limit: 25`. - At most 1 year between `fromDate` and `toDate`. A longer range is cut to the year before `toDate`: `dateRange.from` shows where the data starts and the response carries a `warning`.  The newer way to read this is `GET /v1/metrics/accounts` with `metrics=followers` and the granularity you need. `followersGrowth` works with `granularity=total` only.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_ids = 'account_ids_example'; // string | Comma-separated list of up to 25 account IDs. Optional: without it, the response pages through all your accounts.
$profile_id = 'profile_id_example'; // string | Filter by profile ID
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date in YYYY-MM-DD format (defaults to one year before toDate). An earlier date is moved to one year before toDate.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date in YYYY-MM-DD format (defaults to today)
$granularity = 'daily'; // string | Data aggregation level
$limit = 56; // int | Accounts per page, ordered by account id; the response carries `pagination.nextCursor`. Without limit or cursor, a request without accountIds still gets a first page of 25.
$cursor = 'cursor_example'; // string | Opaque cursor from a previous response's `pagination.nextCursor`; returns the next page of `limit` accounts (25 when limit is omitted). A cursor we cannot parse returns 400.

try {
    $result = $apiInstance->getFollowerStats($account_ids, $profile_id, $from_date, $to_date, $granularity, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getFollowerStats: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_ids** | **string**| Comma-separated list of up to 25 account IDs. Optional: without it, the response pages through all your accounts. | [optional] |
| **profile_id** | **string**| Filter by profile ID | [optional] |
| **from_date** | **\DateTime**| Start date in YYYY-MM-DD format (defaults to one year before toDate). An earlier date is moved to one year before toDate. | [optional] |
| **to_date** | **\DateTime**| End date in YYYY-MM-DD format (defaults to today) | [optional] |
| **granularity** | **string**| Data aggregation level | [optional] [default to &#39;daily&#39;] |
| **limit** | **int**| Accounts per page, ordered by account id; the response carries &#x60;pagination.nextCursor&#x60;. Without limit or cursor, a request without accountIds still gets a first page of 25. | [optional] |
| **cursor** | **string**| Opaque cursor from a previous response&#39;s &#x60;pagination.nextCursor&#x60;; returns the next page of &#x60;limit&#x60; accounts (25 when limit is omitted). A cursor we cannot parse returns 400. | [optional] |

### Return type

[**\Zernio\Model\FollowerStatsResponse**](../Model/FollowerStatsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getGoogleAnalyticsMetadata()`

```php
getGoogleAnalyticsMetadata($account_id): \Zernio\Model\GetGoogleAnalyticsMetadata200Response
```

List Google Analytics (GA4) dimensions and metrics

Every dimension and metric the connected GA4 property accepts in a report, including its custom definitions. Cached for one hour.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio account ID of the Google Analytics connection.

try {
    $result = $apiInstance->getGoogleAnalyticsMetadata($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getGoogleAnalyticsMetadata: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio account ID of the Google Analytics connection. | |

### Return type

[**\Zernio\Model\GetGoogleAnalyticsMetadata200Response**](../Model/GetGoogleAnalyticsMetadata200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getGoogleBusinessPerformance()`

```php
getGoogleBusinessPerformance($account_id, $metrics, $from_date, $to_date, $start_date, $end_date): \Zernio\Model\GetGoogleBusinessPerformance200Response
```

Get Google Business Profile performance metrics

Returns daily performance metrics for a Google Business Profile location. Metrics include impressions (Maps/Search, desktop/mobile), website clicks, call clicks, direction requests, conversations, bookings, and food orders. Data may be delayed 2-3 days. Max 18 months of historical data.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the Google Business Profile account.
$metrics = 'metrics_example'; // string | Comma-separated metric names. Defaults to all available metrics. Valid values: BUSINESS_IMPRESSIONS_DESKTOP_MAPS, BUSINESS_IMPRESSIONS_DESKTOP_SEARCH, BUSINESS_IMPRESSIONS_MOBILE_MAPS, BUSINESS_IMPRESSIONS_MOBILE_SEARCH, BUSINESS_CONVERSATIONS, BUSINESS_DIRECTION_REQUESTS, CALL_CLICKS, WEBSITE_CLICKS, BUSINESS_BOOKINGS, BUSINESS_FOOD_ORDERS, BUSINESS_FOOD_MENU_CLICKS
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date (YYYY-MM-DD). Defaults to 30 days ago. Max 18 months back.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date (YYYY-MM-DD). Defaults to today.
$start_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$end_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers

try {
    $result = $apiInstance->getGoogleBusinessPerformance($account_id, $metrics, $from_date, $to_date, $start_date, $end_date);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getGoogleBusinessPerformance: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the Google Business Profile account. | |
| **metrics** | **string**| Comma-separated metric names. Defaults to all available metrics. Valid values: BUSINESS_IMPRESSIONS_DESKTOP_MAPS, BUSINESS_IMPRESSIONS_DESKTOP_SEARCH, BUSINESS_IMPRESSIONS_MOBILE_MAPS, BUSINESS_IMPRESSIONS_MOBILE_SEARCH, BUSINESS_CONVERSATIONS, BUSINESS_DIRECTION_REQUESTS, CALL_CLICKS, WEBSITE_CLICKS, BUSINESS_BOOKINGS, BUSINESS_FOOD_ORDERS, BUSINESS_FOOD_MENU_CLICKS | [optional] |
| **from_date** | **\DateTime**| Start date (YYYY-MM-DD). Defaults to 30 days ago. Max 18 months back. | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD). Defaults to today. | [optional] |
| **start_date** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **end_date** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |

### Return type

[**\Zernio\Model\GetGoogleBusinessPerformance200Response**](../Model/GetGoogleBusinessPerformance200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getGoogleBusinessSearchKeywords()`

```php
getGoogleBusinessSearchKeywords($account_id, $start_month, $end_month, $page_token): \Zernio\Model\GetGoogleBusinessSearchKeywords200Response
```

Get Google Business Profile search keywords

Returns search keywords that triggered impressions for a Google Business Profile location.  - Data is aggregated monthly. - Keywords Google reports only as below a threshold have `impressions` 0 and `impressionsThreshold` set to that threshold. - Max 18 months of historical data.  ### Paging  Returns up to 100 keywords per page. When `nextPageToken` is not null, pass it as `pageToken` with the same `startMonth` and `endMonth` to get the next page.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the Google Business Profile account.
$start_month = 'start_month_example'; // string | Start month (YYYY-MM). Defaults to 3 months ago.
$end_month = 'end_month_example'; // string | End month (YYYY-MM). Defaults to current month.
$page_token = 'page_token_example'; // string | The nextPageToken from the previous page. Valid only with the same startMonth and endMonth as the request that returned it.

try {
    $result = $apiInstance->getGoogleBusinessSearchKeywords($account_id, $start_month, $end_month, $page_token);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getGoogleBusinessSearchKeywords: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the Google Business Profile account. | |
| **start_month** | **string**| Start month (YYYY-MM). Defaults to 3 months ago. | [optional] |
| **end_month** | **string**| End month (YYYY-MM). Defaults to current month. | [optional] |
| **page_token** | **string**| The nextPageToken from the previous page. Valid only with the same startMonth and endMonth as the request that returned it. | [optional] |

### Return type

[**\Zernio\Model\GetGoogleBusinessSearchKeywords200Response**](../Model/GetGoogleBusinessSearchKeywords200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInstagramAccountInsights()`

```php
getInstagramAccountInsights($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type, $breakdown): \Zernio\Model\InstagramAccountInsightsResponse
```

Get Instagram insights

Returns account-level Instagram insights such as reach, views, accounts engaged, and total interactions.  These metrics reflect the entire account's performance across all content surfaces (feed, stories, explore, profile), and are fundamentally different from post-level metrics.  - Data may be delayed up to 48 hours. - Max 90 days (30 for accounts connected through Facebook Login), defaults to last 30 days.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the Instagram account
$metrics = 'metrics_example'; // string | Comma-separated list of metrics. Defaults to \"reach,views,accounts_engaged,total_interactions\".  Valid metrics: reach, views, accounts_engaged, total_interactions, comments, likes, saves, shares, replies, reposts, follows_and_unfollows, profile_links_taps, profile_views, website_clicks.  Only \"reach\" supports metricType=time_series. All other metrics (including follows_and_unfollows, profile_views and website_clicks) are total_value only. This is an Instagram Graph API limitation, not a Zernio one: the IG API returns no time-series data for these metrics.  For a daily running follower count, use /v1/analytics/instagram/follower-history instead.
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date (YYYY-MM-DD). Defaults to 30 days ago.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date (YYYY-MM-DD). Defaults to today.
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$until = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers
$metric_type = 'total_value'; // string | \"total_value\" (default) returns aggregated totals and supports breakdowns. \"time_series\" returns daily values but only works with the \"reach\" metric.
$breakdown = 'breakdown_example'; // string | Breakdown dimension (only valid with metricType=total_value). Valid values per metric: reach and views take follow_type or media_product_type; follows_and_unfollows takes follow_type; profile_links_taps takes contact_button_type; comments, likes, saves, shares and total_interactions take media_product_type.

try {
    $result = $apiInstance->getInstagramAccountInsights($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type, $breakdown);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getInstagramAccountInsights: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the Instagram account | |
| **metrics** | **string**| Comma-separated list of metrics. Defaults to \&quot;reach,views,accounts_engaged,total_interactions\&quot;.  Valid metrics: reach, views, accounts_engaged, total_interactions, comments, likes, saves, shares, replies, reposts, follows_and_unfollows, profile_links_taps, profile_views, website_clicks.  Only \&quot;reach\&quot; supports metricType&#x3D;time_series. All other metrics (including follows_and_unfollows, profile_views and website_clicks) are total_value only. This is an Instagram Graph API limitation, not a Zernio one: the IG API returns no time-series data for these metrics.  For a daily running follower count, use /v1/analytics/instagram/follower-history instead. | [optional] |
| **from_date** | **\DateTime**| Start date (YYYY-MM-DD). Defaults to 30 days ago. | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD). Defaults to today. | [optional] |
| **since** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **until** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |
| **metric_type** | **string**| \&quot;total_value\&quot; (default) returns aggregated totals and supports breakdowns. \&quot;time_series\&quot; returns daily values but only works with the \&quot;reach\&quot; metric. | [optional] [default to &#39;total_value&#39;] |
| **breakdown** | **string**| Breakdown dimension (only valid with metricType&#x3D;total_value). Valid values per metric: reach and views take follow_type or media_product_type; follows_and_unfollows takes follow_type; profile_links_taps takes contact_button_type; comments, likes, saves, shares and total_interactions take media_product_type. | [optional] |

### Return type

[**\Zernio\Model\InstagramAccountInsightsResponse**](../Model/InstagramAccountInsightsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInstagramDemographics()`

```php
getInstagramDemographics($account_id, $metric, $breakdown, $timeframe): \Zernio\Model\InstagramDemographicsResponse
```

Get Instagram demographics

Returns audience demographic insights for an Instagram account, broken down by age, city, country, and/or gender. Requires at least 100 followers. Returns top 45 entries per dimension. Data may be delayed up to 48 hours.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the Instagram account
$metric = 'follower_demographics'; // string | \"follower_demographics\" for follower audience data, or \"engaged_audience_demographics\" for engaged viewers.
$breakdown = 'breakdown_example'; // string | Comma-separated list of demographic dimensions: age, city, country, gender. Defaults to all four if omitted.
$timeframe = 'this_month'; // string | Time period for demographic data. Defaults to \"this_month\".

try {
    $result = $apiInstance->getInstagramDemographics($account_id, $metric, $breakdown, $timeframe);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getInstagramDemographics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the Instagram account | |
| **metric** | **string**| \&quot;follower_demographics\&quot; for follower audience data, or \&quot;engaged_audience_demographics\&quot; for engaged viewers. | [optional] [default to &#39;follower_demographics&#39;] |
| **breakdown** | **string**| Comma-separated list of demographic dimensions: age, city, country, gender. Defaults to all four if omitted. | [optional] |
| **timeframe** | **string**| Time period for demographic data. Defaults to \&quot;this_month\&quot;. | [optional] [default to &#39;this_month&#39;] |

### Return type

[**\Zernio\Model\InstagramDemographicsResponse**](../Model/InstagramDemographicsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInstagramFollowerHistory()`

```php
getInstagramFollowerHistory($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type): \Zernio\Model\InstagramAccountInsightsResponse
```

Get Instagram follower history

Returns a daily running Instagram follower count time series, served from Zernio's cross-platform daily snapshotter. Exists because Meta removed follower_count from the /insights endpoint in Graph API v22+ and never exposed a historical daily series via any public API.  Response envelope matches /v1/analytics/instagram/account-insights so the same client handling works. Max 89 days, defaults to last 30 days.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the Instagram account.
$metrics = 'metrics_example'; // string | Comma-separated list. Defaults to \"follower_count,followers_gained,followers_lost\".   - follower_count   : per-day raw follower count   - followers_gained : sum of positive daily deltas   - followers_lost   : sum of absolute negative daily deltas
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date (YYYY-MM-DD). Defaults to 30 days ago.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date (YYYY-MM-DD). Defaults to today.
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$until = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers
$metric_type = 'total_value'; // string | \"total_value\" returns aggregated totals (latest for follower_count, sum for gained/lost). \"time_series\" returns per-day values in the \"values\" array.

try {
    $result = $apiInstance->getInstagramFollowerHistory($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getInstagramFollowerHistory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the Instagram account. | |
| **metrics** | **string**| Comma-separated list. Defaults to \&quot;follower_count,followers_gained,followers_lost\&quot;.   - follower_count   : per-day raw follower count   - followers_gained : sum of positive daily deltas   - followers_lost   : sum of absolute negative daily deltas | [optional] |
| **from_date** | **\DateTime**| Start date (YYYY-MM-DD). Defaults to 30 days ago. | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD). Defaults to today. | [optional] |
| **since** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **until** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |
| **metric_type** | **string**| \&quot;total_value\&quot; returns aggregated totals (latest for follower_count, sum for gained/lost). \&quot;time_series\&quot; returns per-day values in the \&quot;values\&quot; array. | [optional] [default to &#39;total_value&#39;] |

### Return type

[**\Zernio\Model\InstagramAccountInsightsResponse**](../Model/InstagramAccountInsightsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInstagramOnlineFollowers()`

```php
getInstagramOnlineFollowers($account_id): \Zernio\Model\GetInstagramOnlineFollowers200Response
```

Get Instagram online followers

Returns how many of an Instagram account's followers were online in each hour, for every day of the last 30 days that Meta has data for.  - Hour keys are \"0\" to \"23\" as Meta returns them. Meta does not document the timezone of the hour keys. - endTime is the end_time Meta returns for that day. - Data is delayed up to 48 hours, so the most recent days are left out until Meta fills them. - Requires at least 100 followers; for smaller accounts days is empty.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the Instagram account

try {
    $result = $apiInstance->getInstagramOnlineFollowers($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getInstagramOnlineFollowers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the Instagram account | |

### Return type

[**\Zernio\Model\GetInstagramOnlineFollowers200Response**](../Model/GetInstagramOnlineFollowers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getLinkedInAggregateAnalytics()`

```php
getLinkedInAggregateAnalytics($account_id, $aggregation, $from_date, $to_date, $start_date, $end_date, $metrics): \Zernio\Model\GetLinkedInAggregateAnalytics200Response
```

Get LinkedIn aggregate stats

Returns aggregate analytics across all posts for a LinkedIn personal account. Requires r_member_postAnalytics scope.  Covers every post authored by the member, whether or not it was published through Zernio (LinkedIn aggregates by member, not by post). Org accounts should use /v1/analytics instead.  Saves (POST_SAVE) and sends (POST_SEND) are available for personal accounts. Organization pages always return 0 for these two metrics because LinkedIn does not expose them on the organization analytics endpoint.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of the LinkedIn personal account
$aggregation = 'TOTAL'; // string | TOTAL (default, lifetime totals) or DAILY (time series). MEMBERS_REACHED not available with DAILY.
$from_date = 2024-01-01; // \DateTime | Start date (YYYY-MM-DD). If omitted, returns lifetime analytics.
$to_date = 2024-01-31; // \DateTime | End date (YYYY-MM-DD, inclusive). Defaults to today if omitted.
$start_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$end_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers
$metrics = IMPRESSION,REACTION,COMMENT,POST_SAVE,POST_SEND; // string | Comma-separated metrics: IMPRESSION, MEMBERS_REACHED, REACTION, COMMENT, RESHARE, POST_SAVE, POST_SEND. Omit for all.

try {
    $result = $apiInstance->getLinkedInAggregateAnalytics($account_id, $aggregation, $from_date, $to_date, $start_date, $end_date, $metrics);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getLinkedInAggregateAnalytics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of the LinkedIn personal account | |
| **aggregation** | **string**| TOTAL (default, lifetime totals) or DAILY (time series). MEMBERS_REACHED not available with DAILY. | [optional] [default to &#39;TOTAL&#39;] |
| **from_date** | **\DateTime**| Start date (YYYY-MM-DD). If omitted, returns lifetime analytics. | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD, inclusive). Defaults to today if omitted. | [optional] |
| **start_date** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **end_date** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |
| **metrics** | **string**| Comma-separated metrics: IMPRESSION, MEMBERS_REACHED, REACTION, COMMENT, RESHARE, POST_SAVE, POST_SEND. Omit for all. | [optional] |

### Return type

[**\Zernio\Model\GetLinkedInAggregateAnalytics200Response**](../Model/GetLinkedInAggregateAnalytics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getLinkedInDemographics()`

```php
getLinkedInDemographics($account_id, $breakdown): \Zernio\Model\GetLinkedInDemographics200Response
```

Get LinkedIn organization follower demographics

Returns the lifetime follower breakdown of a connected LinkedIn organization page by job function, seniority, industry, company size, country and region. Without `breakdown` it returns function, seniority, industry and company size; country and region are returned only when requested.  ### Labels  - Function, seniority and industry are labelled with LinkedIn's standardized names (English) and keep the LinkedIn URN in `id`. - Company size is labelled as a range such as `2-10` or `10001+`. - Country and region are labelled with LinkedIn's geo names (English) and keep `urn:li:geo:*` in `id`. A region is a LinkedIn market area, for example New York City Metropolitan Area.  LinkedIn returns at most the top 100 values per breakdown and leaves out followers whose profile lacks that field, so a breakdown does not add up to the follower count.  ### Requirements  - Organization accounts only: a personal LinkedIn account answers 400 `personal_account_not_supported`. - Requires the r_organization_social, r_organization_followers and r_organization_admin scopes (412 otherwise). - Analytics access is included on usage-based plans; legacy plans need the Analytics add-on.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID of the LinkedIn organization account
$breakdown = 'breakdown_example'; // string | Comma-separated list of demographic dimensions: function, seniority, industry, company_size, country, region. Defaults to function, seniority, industry and company_size if omitted. Country and region are returned only when requested.

try {
    $result = $apiInstance->getLinkedInDemographics($account_id, $breakdown);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getLinkedInDemographics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID of the LinkedIn organization account | |
| **breakdown** | **string**| Comma-separated list of demographic dimensions: function, seniority, industry, company_size, country, region. Defaults to function, seniority, industry and company_size if omitted. Country and region are returned only when requested. | [optional] |

### Return type

[**\Zernio\Model\GetLinkedInDemographics200Response**](../Model/GetLinkedInDemographics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getLinkedInOrgAggregateAnalytics()`

```php
getLinkedInOrgAggregateAnalytics($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type): \Zernio\Model\InstagramAccountInsightsResponse
```

Get LinkedIn org analytics

Returns aggregate analytics for a LinkedIn organization page. Parallel to /v1/accounts/{id}/linkedin-aggregate-analytics (which handles personal accounts only). Backed by LinkedIn's organizationalEntityShareStatistics, organizationalEntityFollowerStatistics, and organizationPageStatistics endpoints.  Response shape matches /v1/analytics/instagram/account-insights. Max 365 days, fromDate no older than 365 days ago, defaults to last 30 days.  Scope requirements: r_organization_social, r_organization_followers, and r_organization_admin must all be present on the account. Accounts connected before these scopes were included in the OAuth flow will return 412 with a reauth hint.  Enforced by this endpoint:   - Page-view metrics accept only metricType=total_value (LinkedIn omits per-day     segmentation even when the API is called with DAY granularity, so a time-series     response would be meaningless).   - Date range capped at 365 days, starting no more than 365 days ago.  LinkedIn keeps about 13 months of follower stats, and they end 2 days before today.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the LinkedIn organization account.
$metrics = 'metrics_example'; // string | Comma-separated list. Defaults to \"impressions,clicks,engagement_rate,organic_followers_gained,followers_gained,followers_lost\".  Share statistics (support both total_value and time_series):   - impressions   - unique_impressions   - clicks   - likes   - comments   - shares   - engagement_rate       (0..1, LinkedIn-computed)  Follower-gain statistics (support total_value and time_series):   - organic_followers_gained   (per-day organic gains for time_series; sum of organic gains over the range for total_value)   - paid_followers_gained      (per-day paid gains for time_series; sum of paid gains over the range for total_value)  Page-view statistics (total_value ONLY - LinkedIn platform limit):   - page_views_total   - page_views_overview   - page_views_careers   - page_views_jobs   - page_views_life  Zernio-synthesized from daily follower snapshots:   - followers_gained   - followers_lost
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date (YYYY-MM-DD). Defaults to 30 days ago.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date (YYYY-MM-DD). Defaults to today.
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$until = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers
$metric_type = 'total_value'; // string

try {
    $result = $apiInstance->getLinkedInOrgAggregateAnalytics($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getLinkedInOrgAggregateAnalytics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the LinkedIn organization account. | |
| **metrics** | **string**| Comma-separated list. Defaults to \&quot;impressions,clicks,engagement_rate,organic_followers_gained,followers_gained,followers_lost\&quot;.  Share statistics (support both total_value and time_series):   - impressions   - unique_impressions   - clicks   - likes   - comments   - shares   - engagement_rate       (0..1, LinkedIn-computed)  Follower-gain statistics (support total_value and time_series):   - organic_followers_gained   (per-day organic gains for time_series; sum of organic gains over the range for total_value)   - paid_followers_gained      (per-day paid gains for time_series; sum of paid gains over the range for total_value)  Page-view statistics (total_value ONLY - LinkedIn platform limit):   - page_views_total   - page_views_overview   - page_views_careers   - page_views_jobs   - page_views_life  Zernio-synthesized from daily follower snapshots:   - followers_gained   - followers_lost | [optional] |
| **from_date** | **\DateTime**| Start date (YYYY-MM-DD). Defaults to 30 days ago. | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD). Defaults to today. | [optional] |
| **since** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **until** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |
| **metric_type** | **string**|  | [optional] [default to &#39;total_value&#39;] |

### Return type

[**\Zernio\Model\InstagramAccountInsightsResponse**](../Model/InstagramAccountInsightsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getLinkedInPostAnalytics()`

```php
getLinkedInPostAnalytics($account_id, $urn): \Zernio\Model\GetLinkedInPostAnalytics200Response
```

Get LinkedIn post stats

Returns analytics for a specific LinkedIn post by URN. Works for both personal and organization accounts. Saves, sends, profile views, follows and premium custom button clicks are only populated for personal accounts (LinkedIn does not expose these metrics on the organization analytics endpoint).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of the LinkedIn account
$urn = urn:li:share:7123456789012345678; // string | The LinkedIn post URN

try {
    $result = $apiInstance->getLinkedInPostAnalytics($account_id, $urn);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getLinkedInPostAnalytics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of the LinkedIn account | |
| **urn** | **string**| The LinkedIn post URN | |

### Return type

[**\Zernio\Model\GetLinkedInPostAnalytics200Response**](../Model/GetLinkedInPostAnalytics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getLinkedInPostReactions()`

```php
getLinkedInPostReactions($account_id, $urn, $limit, $cursor): \Zernio\Model\GetLinkedInPostReactions200Response
```

Get LinkedIn post reactions

Returns individual reactions for a specific LinkedIn post, including reactor profiles (name, headline/job title, profile picture, profile URL, reaction type). Only works for organization/company page accounts. LinkedIn restricts reaction data for personal profiles (r_member_social_feed is a closed permission).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of the LinkedIn organization account
$urn = urn:li:share:7123456789012345678; // string | The LinkedIn post URN
$limit = 25; // int | Maximum number of reactions to return per page
$cursor = 0; // int | Offset-based pagination start index

try {
    $result = $apiInstance->getLinkedInPostReactions($account_id, $urn, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getLinkedInPostReactions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of the LinkedIn organization account | |
| **urn** | **string**| The LinkedIn post URN | |
| **limit** | **int**| Maximum number of reactions to return per page | [optional] [default to 25] |
| **cursor** | **int**| Offset-based pagination start index | [optional] [default to 0] |

### Return type

[**\Zernio\Model\GetLinkedInPostReactions200Response**](../Model/GetLinkedInPostReactions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPinterestAccountInsights()`

```php
getPinterestAccountInsights($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type): \Zernio\Model\InstagramAccountInsightsResponse
```

Get Pinterest account-level insights

Returns account-level daily Pinterest metrics, read live from Pinterest's account analytics, plus the follower history from Zernio's daily snapshots.  These are account totals. They include every pin on the account, also pins published long before the account was connected to Zernio, which per-post analytics cannot cover.  - Response shape matches /v1/analytics/instagram/account-insights. - Defaults to the last 30 days. Pinterest serves at most the last 89 days, so a fromDate older than that returns 400. - Pinterest reports the latest 1-2 days as still processing. Those days are left out of values and totals until Pinterest settles them.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the Pinterest account.
$metrics = 'metrics_example'; // string | Comma-separated list. Defaults to \"impressions,engagements,follower_count\".  Live from Pinterest, one value per day:   - impressions   - engagements   - saves   - pin_clicks   - outbound_clicks  From Zernio daily snapshots:   - follower_count    (follower count per day; total is the latest)   - followers_gained  (sum of positive daily follower deltas)   - followers_lost    (sum of absolute negative daily deltas)
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date (YYYY-MM-DD). Defaults to 30 days ago. At most 89 days before today.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date (YYYY-MM-DD). Defaults to today.
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$until = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers
$metric_type = 'total_value'; // string | \"total_value\" returns one total per metric. \"time_series\" also returns the daily values.

try {
    $result = $apiInstance->getPinterestAccountInsights($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getPinterestAccountInsights: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the Pinterest account. | |
| **metrics** | **string**| Comma-separated list. Defaults to \&quot;impressions,engagements,follower_count\&quot;.  Live from Pinterest, one value per day:   - impressions   - engagements   - saves   - pin_clicks   - outbound_clicks  From Zernio daily snapshots:   - follower_count    (follower count per day; total is the latest)   - followers_gained  (sum of positive daily follower deltas)   - followers_lost    (sum of absolute negative daily deltas) | [optional] |
| **from_date** | **\DateTime**| Start date (YYYY-MM-DD). Defaults to 30 days ago. At most 89 days before today. | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD). Defaults to today. | [optional] |
| **since** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **until** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |
| **metric_type** | **string**| \&quot;total_value\&quot; returns one total per metric. \&quot;time_series\&quot; also returns the daily values. | [optional] [default to &#39;total_value&#39;] |

### Return type

[**\Zernio\Model\InstagramAccountInsightsResponse**](../Model/InstagramAccountInsightsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPostAuthenticity()`

```php
getPostAuthenticity($post_id): \Zernio\Model\PostAuthenticity
```

Get a post's authenticity score

Returns Zernio's authenticity score for a post: an integer from 0 to 100 where higher means the view pattern looks more like organic viewing.  The score is ours. It is computed only from the verified samples we fetched from the platform, never from anything the creator or caller reported.  - `reasons` lists each factor that lowered it with its weight in points. - `confidence` (0 to 1) says how much data the score rests on.  A stored score newer than 30 minutes is returned as is, otherwise it is recomputed. The `post.authenticity_changed` webhook fires when a score crosses 40.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string | An external post id, a platform post id or a Zernio post id.

try {
    $result = $apiInstance->getPostAuthenticity($post_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getPostAuthenticity: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**| An external post id, a platform post id or a Zernio post id. | |

### Return type

[**\Zernio\Model\PostAuthenticity**](../Model/PostAuthenticity.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPostSamples()`

```php
getPostSamples($post_id, $from_date, $to_date, $limit): \Zernio\Model\GetPostSamples200Response
```

Get post samples

Returns the raw readings behind a post's numbers, oldest first.  Each sample is one analytics sync: the views and engagement as the platform reported them at `syncedAt`. Zernio only stores what it fetched from the platform, so nothing here was self-reported.  ### Null values  - `shares` and `saves` are null on platforms that do not return that counter, which is different from a real zero. - `watchSeconds` and `completionRate` are null when the platform gives no watch signal.  The newer way to read this is `GET /v1/metrics/posts` with `include=samples`, for up to 10 posts in one request.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string | The post to read samples for. Accepts an external post id, a platform post id or a Zernio post id.
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Earliest sample to return (ISO 8601).
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Latest sample to return (ISO 8601).
$limit = 500; // int | Maximum number of samples.

try {
    $result = $apiInstance->getPostSamples($post_id, $from_date, $to_date, $limit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getPostSamples: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**| The post to read samples for. Accepts an external post id, a platform post id or a Zernio post id. | |
| **from_date** | **\DateTime**| Earliest sample to return (ISO 8601). | [optional] |
| **to_date** | **\DateTime**| Latest sample to return (ISO 8601). | [optional] |
| **limit** | **int**| Maximum number of samples. | [optional] [default to 500] |

### Return type

[**\Zernio\Model\GetPostSamples200Response**](../Model/GetPostSamples200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPostTimeline()`

```php
getPostTimeline($post_id, $from_date, $to_date): \Zernio\Model\GetPostTimeline200Response
```

Get post analytics timeline

Returns a daily timeline of analytics metrics for a specific post, showing how impressions, likes, and other metrics evolved day-by-day since publishing. Each row represents one day of data per platform. For multi-platform Zernio posts, returns separate rows for each platform.  The newer way to read this is `GET /v1/metrics/posts` with one `postId` and `granularity=day`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$post_id = 'post_id_example'; // string | The post to fetch timeline for. Accepts an ExternalPost ID, a platformPostId, or a Zernio Post ID.
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start of date range (ISO 8601). Defaults to 90 days ago.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End of date range (ISO 8601). Defaults to now.

try {
    $result = $apiInstance->getPostTimeline($post_id, $from_date, $to_date);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getPostTimeline: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **post_id** | **string**| The post to fetch timeline for. Accepts an ExternalPost ID, a platformPostId, or a Zernio Post ID. | |
| **from_date** | **\DateTime**| Start of date range (ISO 8601). Defaults to 90 days ago. | [optional] |
| **to_date** | **\DateTime**| End of date range (ISO 8601). Defaults to now. | [optional] |

### Return type

[**\Zernio\Model\GetPostTimeline200Response**](../Model/GetPostTimeline200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPostingFrequency()`

```php
getPostingFrequency($platform, $profile_id, $account_id, $source): \Zernio\Model\GetPostingFrequency200Response
```

Get frequency vs engagement

Returns the correlation between posting frequency (posts per week) and engagement rate, broken down by platform. Helps find the optimal posting cadence for each platform. Each row represents a specific (platform, posts_per_week) combination with the average engagement rate observed across all weeks matching that frequency.  The newer way to read this is `GET /v1/metrics/accounts` with `granularity=week`, `groupBy=platform` and `metrics=postCount,engagementRate`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string | Filter by platform (e.g. \"instagram\", \"tiktok\"). Omit for all platforms.
$profile_id = 'profile_id_example'; // string | Filter by profile ID. Omit for all profiles.
$account_id = 'account_id_example'; // string | Filter by account ID. Omit for all accounts.
$source = 'all'; // string | Filter by post origin. \"late\" for posts published via Zernio, \"external\" for posts imported from platforms.

try {
    $result = $apiInstance->getPostingFrequency($platform, $profile_id, $account_id, $source);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getPostingFrequency: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**| Filter by platform (e.g. \&quot;instagram\&quot;, \&quot;tiktok\&quot;). Omit for all platforms. | [optional] |
| **profile_id** | **string**| Filter by profile ID. Omit for all profiles. | [optional] |
| **account_id** | **string**| Filter by account ID. Omit for all accounts. | [optional] |
| **source** | **string**| Filter by post origin. \&quot;late\&quot; for posts published via Zernio, \&quot;external\&quot; for posts imported from platforms. | [optional] [default to &#39;all&#39;] |

### Return type

[**\Zernio\Model\GetPostingFrequency200Response**](../Model/GetPostingFrequency200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTikTokAccountInsights()`

```php
getTikTokAccountInsights($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type): \Zernio\Model\InstagramAccountInsightsResponse
```

Get TikTok account-level insights

Returns account-level TikTok insights: the lifetime profile counters (live, with historical time series joined from Zernio's daily snapshotter) and TikTok's own daily account figures (video views, likes, comments, shares, profile views).  - Response shape matches /v1/analytics/instagram/account-insights. - Max 89 days, defaults to last 30 days. - Requires the user.info.stats scope on the account, or user.insights on an account connected through Zernio's TikTok Business connection (412 if missing).  ### Daily account metrics  `video_views`, `likes`, `comments`, `shares` and `profile_views` are TikTok's daily figures for the whole account, read from the TikTok Business Accounts API. They count every video of the account, not only recent ones, so they differ from GET /v1/analytics/daily-metrics, which sums per-post analytics.  - With `metricType=time_series` each day is one entry in `values`. With `total_value` the total is the sum over the range. - The latest day available is yesterday, and TikTok can take 24-48 hours to settle a day. Days after the latest available one are left out of `values`. - They work for Business and personal TikTok accounts connected through Zernio's TikTok connection, with the user.insights scope. - Accounts on the original TikTok integration (or on your own TikTok app) cannot read them: each one is listed in `unavailableMetrics` with reason `unsupported_metric`, and reconnecting through Zernio's TikTok connection enables them. A grant without user.insights lists them with reason `permission_missing`. Either way the other requested metrics are still returned. - They are not in the default metric set: ask for them in `metrics`.  ### What is not exposed  This ACCOUNT-level endpoint does not return:  - account-level impressions / reach - follower inflow / outflow breakdown - account-level watch time  Follower age, gender, country and city are on GET /v1/analytics/tiktok/demographics.  ### Per-video metrics  PER-VIDEO is a different story on the Business lane. An account connected through the TikTok for Business app reports these per video on GET /v1/analytics?postId=...:  - profile views, website clicks, follows - full-watched rate, watch time - impression sources, viewer types and viewer countries  They arrive roughly 24-48h after publishing and only for posts active in the last 7 days.  Accounts on the original TikTok integration get the basic counters there (views, likes, comments, shares) and zeros for the rest. They must reconnect through the Business app.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the TikTok account.
$metrics = 'metrics_example'; // string | Comma-separated list. Defaults to \"follower_count,likes_count,video_count,followers_gained,followers_lost\".  Live profile counters (requires user.info.stats, or user.insights on a TikTok Business connection):   - follower_count  (cumulative; time series joined from AccountStats)   - following_count (cumulative; time series joined from AccountStats.metadata)   - likes_count     (cumulative; time series joined from AccountStats.metadata)   - video_count     (cumulative; time series joined from AccountStats.metadata)  Daily account figures from TikTok (requires user.insights scope and an account on Zernio's TikTok connection):   - video_views     (views of all the account's videos that day)   - likes           (likes received that day)   - comments        (comments received that day)   - shares          (shares that day)   - profile_views   (profile views that day)  Zernio-synthesized:   - followers_gained  (sum of positive daily follower deltas)   - followers_lost    (sum of absolute negative daily deltas)
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date (YYYY-MM-DD). Defaults to 30 days ago.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date (YYYY-MM-DD). Defaults to today.
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$until = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers
$metric_type = 'total_value'; // string | \"total_value\" returns the latest value of a cumulative counter, and the sum over the range for a daily account metric. \"time_series\" returns daily values: joined from AccountStats snapshots for the counters, TikTok's own daily figures for the daily account metrics.

try {
    $result = $apiInstance->getTikTokAccountInsights($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getTikTokAccountInsights: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the TikTok account. | |
| **metrics** | **string**| Comma-separated list. Defaults to \&quot;follower_count,likes_count,video_count,followers_gained,followers_lost\&quot;.  Live profile counters (requires user.info.stats, or user.insights on a TikTok Business connection):   - follower_count  (cumulative; time series joined from AccountStats)   - following_count (cumulative; time series joined from AccountStats.metadata)   - likes_count     (cumulative; time series joined from AccountStats.metadata)   - video_count     (cumulative; time series joined from AccountStats.metadata)  Daily account figures from TikTok (requires user.insights scope and an account on Zernio&#39;s TikTok connection):   - video_views     (views of all the account&#39;s videos that day)   - likes           (likes received that day)   - comments        (comments received that day)   - shares          (shares that day)   - profile_views   (profile views that day)  Zernio-synthesized:   - followers_gained  (sum of positive daily follower deltas)   - followers_lost    (sum of absolute negative daily deltas) | [optional] |
| **from_date** | **\DateTime**| Start date (YYYY-MM-DD). Defaults to 30 days ago. | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD). Defaults to today. | [optional] |
| **since** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **until** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |
| **metric_type** | **string**| \&quot;total_value\&quot; returns the latest value of a cumulative counter, and the sum over the range for a daily account metric. \&quot;time_series\&quot; returns daily values: joined from AccountStats snapshots for the counters, TikTok&#39;s own daily figures for the daily account metrics. | [optional] [default to &#39;total_value&#39;] |

### Return type

[**\Zernio\Model\InstagramAccountInsightsResponse**](../Model/InstagramAccountInsightsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTikTokDemographics()`

```php
getTikTokDemographics($account_id, $breakdown): \Zernio\Model\GetTikTokDemographics200Response
```

Get TikTok follower demographics

Returns the share of a TikTok account's followers by age, gender, country and city. Without `breakdown` it returns all four.  - Each value is a share of followers from 0 to 1, and each list is sorted largest first. It is not a follower count. - Age, gender and country lists add up to 1. The city list can add up to less, because TikTok does not place every follower in a listed city. - These are followers of the account, not the viewers of its videos. Viewer countries per video are on GET /v1/analytics?postId=... - TikTok updates this data every 24-48 hours.  ### Requirements  - The account needs at least 100 followers (400 `tiktok_insufficient_followers` otherwise). - The account owner must turn on Analytics in the TikTok app and have published at least one video. Until then an account with enough followers gets empty lists. - Requires the user.insights scope, which an account gets by connecting through the TikTok for Business app (412 `tiktok_insights_scope_missing` otherwise). Accounts on the original TikTok integration must reconnect. - Analytics access is included on usage-based plans; legacy plans need the Analytics add-on.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the TikTok account.
$breakdown = 'breakdown_example'; // string | Comma-separated list of demographic dimensions: age, gender, country, city. Defaults to all four.

try {
    $result = $apiInstance->getTikTokDemographics($account_id, $breakdown);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getTikTokDemographics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the TikTok account. | |
| **breakdown** | **string**| Comma-separated list of demographic dimensions: age, gender, country, city. Defaults to all four. | [optional] |

### Return type

[**\Zernio\Model\GetTikTokDemographics200Response**](../Model/GetTikTokDemographics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTrackingWindow()`

```php
getTrackingWindow($window_id): \Zernio\Model\TrackingWindowResponse
```

Get a tracking window

Returns one tracking window with the latest verified numbers we read from the platform. Once the window has completed, `finalReadAt` and `completionReason` say how it closed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$window_id = 'window_id_example'; // string

try {
    $result = $apiInstance->getTrackingWindow($window_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getTrackingWindow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **window_id** | **string**|  | |

### Return type

[**\Zernio\Model\TrackingWindowResponse**](../Model/TrackingWindowResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getYouTubeChannelInsights()`

```php
getYouTubeChannelInsights($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type): \Zernio\Model\InstagramAccountInsightsResponse
```

Get YouTube channel insights

Returns channel-scoped aggregate metrics from YouTube Analytics API v2. Saves you from looping /v1/analytics/youtube/daily-views over every video when you only need channel totals.  Response shape matches /v1/analytics/instagram/account-insights so the same client handling works. Requires yt-analytics.readonly scope (412 with reauthorizeUrl if missing). Data has a 2-3 day delay (endDate is clamped accordingly). Max 89 days, defaults to last 30 days.  NOT exposed: impressions (Studio thumbnail impressions) and impressionsClickThroughRate. YouTube Analytics API v2 does not expose these for any principal type, not channel owners, not Partner Program channels, not content owners with CMS access. The only way to get them is Studio CSV export. This is a Google-side limitation.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the YouTube account.
$metrics = 'metrics_example'; // string | Comma-separated list. Defaults to \"views,estimatedMinutesWatched,subscribersGained,subscribersLost\".  Live YouTube Analytics v2 metrics:   - views   - estimatedMinutesWatched   - averageViewDuration          (ratio - weighted mean computed across days)   - subscribersGained   - subscribersLost   - likes   - comments   - shares  Zernio-synthesized from daily follower snapshots (cross-platform parity):   - followers_gained   - followers_lost
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date (YYYY-MM-DD). Defaults to 30 days ago.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date (YYYY-MM-DD). Defaults to today. YouTube Analytics has a 2-3 day delay, so the fetch is internally clamped to 3 days ago; any requested range extending beyond that returns zero values for the tail days. The response's dateRange.until field reflects your requested value.
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$until = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers
$metric_type = 'total_value'; // string | \"total_value\" (default) returns aggregated totals. \"time_series\" returns per-day values in the \"values\" array.

try {
    $result = $apiInstance->getYouTubeChannelInsights($account_id, $metrics, $from_date, $to_date, $since, $until, $metric_type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getYouTubeChannelInsights: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the YouTube account. | |
| **metrics** | **string**| Comma-separated list. Defaults to \&quot;views,estimatedMinutesWatched,subscribersGained,subscribersLost\&quot;.  Live YouTube Analytics v2 metrics:   - views   - estimatedMinutesWatched   - averageViewDuration          (ratio - weighted mean computed across days)   - subscribersGained   - subscribersLost   - likes   - comments   - shares  Zernio-synthesized from daily follower snapshots (cross-platform parity):   - followers_gained   - followers_lost | [optional] |
| **from_date** | **\DateTime**| Start date (YYYY-MM-DD). Defaults to 30 days ago. | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD). Defaults to today. YouTube Analytics has a 2-3 day delay, so the fetch is internally clamped to 3 days ago; any requested range extending beyond that returns zero values for the tail days. The response&#39;s dateRange.until field reflects your requested value. | [optional] |
| **since** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **until** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |
| **metric_type** | **string**| \&quot;total_value\&quot; (default) returns aggregated totals. \&quot;time_series\&quot; returns per-day values in the \&quot;values\&quot; array. | [optional] [default to &#39;total_value&#39;] |

### Return type

[**\Zernio\Model\InstagramAccountInsightsResponse**](../Model/InstagramAccountInsightsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getYouTubeDailyViews()`

```php
getYouTubeDailyViews($video_id, $account_id, $from_date, $to_date, $start_date, $end_date): \Zernio\Model\YouTubeDailyViewsResponse
```

Get YouTube daily views

Returns daily view counts for a YouTube video including views, watch time, and subscriber changes. Requires yt-analytics.readonly scope (re-authorization may be needed).  - YouTube finalizes analytics with a ~3-day delay. By default only finalized days are returned; an explicit endDate can reach into the delay window (see the endDate parameter). - Max 90 days, defaults to last 30 days.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$video_id = 'video_id_example'; // string | The YouTube video ID (e.g., \"dQw4w9WgXcQ\")
$account_id = 'account_id_example'; // string | The Zernio account ID for the YouTube account
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date (YYYY-MM-DD). Defaults to 30 days ago.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date (YYYY-MM-DD). Defaults to 3 days ago, the newest fully finalized day (YouTube finalizes analytics with a ~3-day delay).  An explicit toDate is honored up to today. Days inside the delay window are provisional and may still be revised by YouTube (see provisionalSince in the response); days YouTube has not processed yet are omitted from dailyViews.
$start_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$end_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers

try {
    $result = $apiInstance->getYouTubeDailyViews($video_id, $account_id, $from_date, $to_date, $start_date, $end_date);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getYouTubeDailyViews: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **video_id** | **string**| The YouTube video ID (e.g., \&quot;dQw4w9WgXcQ\&quot;) | |
| **account_id** | **string**| The Zernio account ID for the YouTube account | |
| **from_date** | **\DateTime**| Start date (YYYY-MM-DD). Defaults to 30 days ago. | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD). Defaults to 3 days ago, the newest fully finalized day (YouTube finalizes analytics with a ~3-day delay).  An explicit toDate is honored up to today. Days inside the delay window are provisional and may still be revised by YouTube (see provisionalSince in the response); days YouTube has not processed yet are omitted from dailyViews. | [optional] |
| **start_date** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **end_date** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |

### Return type

[**\Zernio\Model\YouTubeDailyViewsResponse**](../Model/YouTubeDailyViewsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getYouTubeDemographics()`

```php
getYouTubeDemographics($account_id, $video_id, $breakdown, $from_date, $to_date, $start_date, $end_date): \Zernio\Model\YouTubeDemographicsResponse
```

Get YouTube demographics

Returns audience demographic insights for a YouTube channel, broken down by age, gender, and/or country. Pass videoId to get the audience profile of a single video instead of the whole channel.  - Age and gender values are viewer percentages (0-100). - Country values are view counts.  Data is based on signed-in viewers only, with a 2-3 day delay. YouTube suppresses demographics for videos with too few signed-in views, so low-traffic videos can return empty breakdowns.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The Zernio SocialAccount ID for the YouTube account
$video_id = 'video_id_example'; // string | YouTube video ID. When provided, demographics are scoped to this single video (must belong to the connected channel; otherwise 404 video_not_found).
$breakdown = 'breakdown_example'; // string | Comma-separated list of demographic dimensions: age, gender, country. Defaults to all three if omitted.
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date in YYYY-MM-DD format. Defaults to 90 days ago, or to the video's publish date (lifetime) when videoId is provided.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date (YYYY-MM-DD). Defaults to 3 days ago, the newest fully finalized day (YouTube finalizes analytics with a ~3-day delay). An explicit toDate is honored up to today: days inside the delay window are provisional and may still be revised by YouTube (see provisionalSince in the response).
$start_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$end_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers

try {
    $result = $apiInstance->getYouTubeDemographics($account_id, $video_id, $breakdown, $from_date, $to_date, $start_date, $end_date);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getYouTubeDemographics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The Zernio SocialAccount ID for the YouTube account | |
| **video_id** | **string**| YouTube video ID. When provided, demographics are scoped to this single video (must belong to the connected channel; otherwise 404 video_not_found). | [optional] |
| **breakdown** | **string**| Comma-separated list of demographic dimensions: age, gender, country. Defaults to all three if omitted. | [optional] |
| **from_date** | **\DateTime**| Start date in YYYY-MM-DD format. Defaults to 90 days ago, or to the video&#39;s publish date (lifetime) when videoId is provided. | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD). Defaults to 3 days ago, the newest fully finalized day (YouTube finalizes analytics with a ~3-day delay). An explicit toDate is honored up to today: days inside the delay window are provisional and may still be revised by YouTube (see provisionalSince in the response). | [optional] |
| **start_date** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **end_date** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |

### Return type

[**\Zernio\Model\YouTubeDemographicsResponse**](../Model/YouTubeDemographicsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getYouTubeVideoRetention()`

```php
getYouTubeVideoRetention($video_id, $account_id, $from_date, $to_date, $start_date, $end_date): \Zernio\Model\YouTubeVideoRetentionResponse
```

Get YouTube video retention curve

Returns the audience retention curve for a single YouTube video, plus the video's duration for rendering the curve on a time axis. Requires yt-analytics.readonly scope (re-authorization may be needed).  ### The curve  - Up to 100 points (elapsedVideoTimeRatio 0.01-1.0), aggregated over the whole date range. YouTube does not support per-day retention breakdowns. - audienceWatchRatio: the absolute share of viewers watching at that point in the video. It can exceed 1 (rewinds and looping, common on Shorts). - relativeRetentionPerformance: compares against videos of similar length (0 = worst, 0.5 = median, 1 = best). - Zernio returns exactly the buckets YouTube reports for the requested range and fills none in. A curve that ends before 1.0, or skips a position, means YouTube returned no row there for that range. - The range ends at toDate (default 3 days ago), so recent views are included only with a later toDate.  ### Empty curves  YouTube returns an empty curve for videos with very few views or before analytics processing completes (2-3 day delay).  ### startedWatching and stoppedWatching  YouTube does not return segment-level data for every video. Zernio then fetches the curve without it: `segmentMetricsAvailable` is `false` and both fields are `0` placeholders in every point. When it is `true`, a `0` is the value YouTube reported.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$video_id = 'video_id_example'; // string | The YouTube video ID (e.g., \"dQw4w9WgXcQ\")
$account_id = 'account_id_example'; // string | The Zernio account ID for the YouTube account
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date (YYYY-MM-DD). Defaults to the video's publish date (lifetime curve).
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date (YYYY-MM-DD). Defaults to 3 days ago, the newest fully finalized day (YouTube finalizes analytics with a ~3-day delay). An explicit toDate is honored up to today: days inside the delay window are provisional and may still be revised by YouTube (see provisionalSince in the response).
$start_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of fromDate, kept for existing callers
$end_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Alias of toDate, kept for existing callers

try {
    $result = $apiInstance->getYouTubeVideoRetention($video_id, $account_id, $from_date, $to_date, $start_date, $end_date);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->getYouTubeVideoRetention: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **video_id** | **string**| The YouTube video ID (e.g., \&quot;dQw4w9WgXcQ\&quot;) | |
| **account_id** | **string**| The Zernio account ID for the YouTube account | |
| **from_date** | **\DateTime**| Start date (YYYY-MM-DD). Defaults to the video&#39;s publish date (lifetime curve). | [optional] |
| **to_date** | **\DateTime**| End date (YYYY-MM-DD). Defaults to 3 days ago, the newest fully finalized day (YouTube finalizes analytics with a ~3-day delay). An explicit toDate is honored up to today: days inside the delay window are provisional and may still be revised by YouTube (see provisionalSince in the response). | [optional] |
| **start_date** | **\DateTime**| Alias of fromDate, kept for existing callers | [optional] |
| **end_date** | **\DateTime**| Alias of toDate, kept for existing callers | [optional] |

### Return type

[**\Zernio\Model\YouTubeVideoRetentionResponse**](../Model/YouTubeVideoRetentionResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `inspectGoogleSearchConsoleUrl()`

```php
inspectGoogleSearchConsoleUrl($inspect_google_search_console_url_request): \Zernio\Model\InspectGoogleSearchConsoleUrl200Response
```

Inspect a URL in Google Search Console

Google's index status for one URL of a connected site: whether it is indexed, its canonical, last crawl, robots and fetch state, mobile usability and rich results. Returns Google's `inspectionResult` as is.  The URL must belong to the connected site (any host under a Domain property, or starting with the URL prefix); any other URL returns 400 before Google is called. Google allows 2,000 inspections a day and 600 a minute per site; results are cached for one hour.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$inspect_google_search_console_url_request = new \Zernio\Model\InspectGoogleSearchConsoleUrlRequest(); // \Zernio\Model\InspectGoogleSearchConsoleUrlRequest

try {
    $result = $apiInstance->inspectGoogleSearchConsoleUrl($inspect_google_search_console_url_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->inspectGoogleSearchConsoleUrl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **inspect_google_search_console_url_request** | [**\Zernio\Model\InspectGoogleSearchConsoleUrlRequest**](../Model/InspectGoogleSearchConsoleUrlRequest.md)|  | |

### Return type

[**\Zernio\Model\InspectGoogleSearchConsoleUrl200Response**](../Model/InspectGoogleSearchConsoleUrl200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listExternalPosts()`

```php
listExternalPosts($account_id, $limit, $page): \Zernio\Model\ListExternalPosts200Response
```

List an account's synced posts

Lists the posts Zernio synced from one connected account, newest first, with each post's platform ids. Deleted posts are left out. About the last 12 months are kept per account.  Returned `_id` values are external-post record IDs (accepted by `GET /v1/analytics?postId=`, not by `GET /v1/posts/{postId}`, which returns `404` `post_not_found`). Use `POST /v1/posts/sync-external` to confirm or import a single post by `postId` or `url`.  Use `platformPostId` wherever an endpoint asks for the platform's post id, such as `platformPostId` on POST /v1/comment-automations. On Instagram it is the media id, not the code in an instagram.com link.  A post published a moment ago may not be listed yet: call POST /v1/posts/sync-external to fetch it on demand.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The connected account to list.
$limit = 50; // int | Page size. Values above 200 are treated as 200.
$page = 1; // int | 1-based page number.

try {
    $result = $apiInstance->listExternalPosts($account_id, $limit, $page);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->listExternalPosts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The connected account to list. | |
| **limit** | **int**| Page size. Values above 200 are treated as 200. | [optional] [default to 50] |
| **page** | **int**| 1-based page number. | [optional] [default to 1] |

### Return type

[**\Zernio\Model\ListExternalPosts200Response**](../Model/ListExternalPosts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listFacebookTaggedPosts()`

```php
listFacebookTaggedPosts($account_id, $limit, $cursor): \Zernio\Model\ListFacebookTaggedPosts200Response
```

List the posts a Facebook Page is tagged in

Returns the public posts where other people or Pages tagged the connected Facebook Page, as Meta returns them from the Page's `tagged` edge.  Cursor-paginated: pass `nextCursor` from the previous response as `cursor` to read the next page. `nextCursor` is null when there are no more pages. Meta does not say whether a page is the last one, so the final page can come back empty with `nextCursor` null.  Works for `facebook` accounts with a Page selected. Meta needs the `pages_read_user_content` permission on the connection: a connection made without it gets Meta's refusal back as `platform_api_error`, and reconnecting the account grants it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Facebook account.
$limit = 25; // int | Page size.
$cursor = 'cursor_example'; // string | The `nextCursor` of the previous page.

try {
    $result = $apiInstance->listFacebookTaggedPosts($account_id, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->listFacebookTaggedPosts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Facebook account. | |
| **limit** | **int**| Page size. | [optional] [default to 25] |
| **cursor** | **string**| The &#x60;nextCursor&#x60; of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListFacebookTaggedPosts200Response**](../Model/ListFacebookTaggedPosts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listFacebookVisitorPosts()`

```php
listFacebookVisitorPosts($account_id, $limit, $cursor): \Zernio\Model\ListFacebookVisitorPosts200Response
```

List visitor posts on a Facebook Page

Returns the posts other people published on the connected Facebook Page, newest first. A Page without visitor posts returns an empty `data` array.  ### What is returned  Zernio reads the Page feed (Graph `/{page-id}/feed`, which works on New Pages Experience Pages, unlike the deprecated `visitor_posts` edge). It drops:  - the posts the Page published itself - the posts other people published on their own timeline that only tag the Page  ### Pagination  Cursor-paginated: pass `nextCursor` from the previous response as `cursor` to read the next page.  `limit` sets how many feed entries are scanned, so a page can hold fewer posts than `limit`, or none, while `nextCursor` is not null. `nextCursor` is null when there are no more pages, and the final page can come back empty.  ### Requirements  Works on `facebook` accounts with a Page selected. Meta requires the `pages_read_user_content` permission, which Zernio requests with the comments scope. An account connected without it receives Meta's refusal as `platform_api_error`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Facebook Page account.
$limit = 25; // int | Number of Page feed entries to scan. The Page's own posts are dropped from them.
$cursor = 'cursor_example'; // string | The `nextCursor` of the previous page.

try {
    $result = $apiInstance->listFacebookVisitorPosts($account_id, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->listFacebookVisitorPosts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Facebook Page account. | |
| **limit** | **int**| Number of Page feed entries to scan. The Page&#39;s own posts are dropped from them. | [optional] [default to 25] |
| **cursor** | **string**| The &#x60;nextCursor&#x60; of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListFacebookVisitorPosts200Response**](../Model/ListFacebookVisitorPosts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listGoogleSearchConsoleSitemaps()`

```php
listGoogleSearchConsoleSitemaps($account_id): \Zernio\Model\ListGoogleSearchConsoleSitemaps200Response
```

List Google Search Console sitemaps

The sitemaps submitted for a connected Search Console site, with when Google last read them, their errors and warnings and how many URLs each holds. Cached for 10 minutes.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio account ID of the Google Search Console connection.

try {
    $result = $apiInstance->listGoogleSearchConsoleSitemaps($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->listGoogleSearchConsoleSitemaps: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio account ID of the Google Search Console connection. | |

### Return type

[**\Zernio\Model\ListGoogleSearchConsoleSitemaps200Response**](../Model/ListGoogleSearchConsoleSitemaps200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPostAuthenticity()`

```php
listPostAuthenticity($account_id, $min_score, $max_score, $from, $to, $limit, $skip): \Zernio\Model\ListPostAuthenticity200Response
```

List authenticity scores

Lists the stored authenticity scores for one connected account, newest first. Analytics access is included on usage-based plans; legacy plans need the Analytics add-on.  Scores are 0 to 100 and come from Zernio's own model over verified platform samples.  ### Filters  - `minScore` and `maxScore`: find posts that look inflated. - `from` and `to`: bound when the score was computed.  The newer way to read scores is `GET /v1/metrics/posts` with `metrics=authenticityScore` or `include=authenticity`. This route keeps the score filters (`minScore`, `maxScore`, `from`, `to`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The connected account to list scores for.
$min_score = 56; // int | Only scores at or above this value.
$max_score = 56; // int | Only scores at or below this value.
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Only scores computed at or after this time (ISO 8601).
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Only scores computed at or before this time (ISO 8601).
$limit = 50; // int | Page size.
$skip = 0; // int | Number of scores to skip.

try {
    $result = $apiInstance->listPostAuthenticity($account_id, $min_score, $max_score, $from, $to, $limit, $skip);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->listPostAuthenticity: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The connected account to list scores for. | |
| **min_score** | **int**| Only scores at or above this value. | [optional] |
| **max_score** | **int**| Only scores at or below this value. | [optional] |
| **from** | **\DateTime**| Only scores computed at or after this time (ISO 8601). | [optional] |
| **to** | **\DateTime**| Only scores computed at or before this time (ISO 8601). | [optional] |
| **limit** | **int**| Page size. | [optional] [default to 50] |
| **skip** | **int**| Number of scores to skip. | [optional] [default to 0] |

### Return type

[**\Zernio\Model\ListPostAuthenticity200Response**](../Model/ListPostAuthenticity200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTrackingWindows()`

```php
listTrackingWindows($account_id, $status, $limit, $skip): \Zernio\Model\ListTrackingWindows200Response
```

List tracking windows

Lists the tracking windows you can see, newest first. Each window carries the latest verified numbers we read from the platform.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Only windows for this connected account.
$status = 'status_example'; // string | Only windows in this status.
$limit = 50; // int | Page size.
$skip = 0; // int | Number of windows to skip.

try {
    $result = $apiInstance->listTrackingWindows($account_id, $status, $limit, $skip);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->listTrackingWindows: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Only windows for this connected account. | [optional] |
| **status** | **string**| Only windows in this status. | [optional] |
| **limit** | **int**| Page size. | [optional] [default to 50] |
| **skip** | **int**| Number of windows to skip. | [optional] [default to 0] |

### Return type

[**\Zernio\Model\ListTrackingWindows200Response**](../Model/ListTrackingWindows200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `openTrackingWindow()`

```php
openTrackingWindow($open_tracking_window_request): \Zernio\Model\TrackingWindowResponse
```

Open a tracking window

Starts watching a post's views and engagement.  Zernio fetches the numbers from the platform itself on its regular analytics sync, so every reading is verified. It is a value we read from the platform, never one the creator or the caller reported.  ### The window  - Runs for `trackingDays` (30 by default, 90 at most). - Ends with one final read, after which the `post.tracking_completed` webhook fires.  ### Identifying the post  Send either `postId` (an external post id from Zernio), or `accountId` together with the post's `url`.  ### Responses  - `201`: a new window was opened. - `200`: the post is already tracked; the existing window is returned.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$open_tracking_window_request = {"accountId":"6507a1b2c3d4e5f6a7b8c9d0","url":"https://www.tiktok.com/@creator/video/7685731010461371662","trackingDays":30}; // \Zernio\Model\OpenTrackingWindowRequest

try {
    $result = $apiInstance->openTrackingWindow($open_tracking_window_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->openTrackingWindow: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **open_tracking_window_request** | [**\Zernio\Model\OpenTrackingWindowRequest**](../Model/OpenTrackingWindowRequest.md)|  | |

### Return type

[**\Zernio\Model\TrackingWindowResponse**](../Model/TrackingWindowResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `queryGoogleSearchConsoleSearchAnalytics()`

```php
queryGoogleSearchConsoleSearchAnalytics($query_google_search_console_search_analytics_request): \Zernio\Model\QueryGoogleSearchConsoleSearchAnalytics200Response
```

Query Google Search Console search analytics

Clicks, impressions, CTR and average position from Google Search for a connected Search Console site, through Google's `searchAnalytics.query`.  Group by any of `date`, `hour`, `query`, `page`, `country`, `device`, `searchAppearance` and `brandedClassification`, and filter with Google's own filter groups. With no dimensions you get one row with the site's totals.  The newer way to read clicks, impressions, ctr and position is `GET /v1/metrics/insights` with a Search Console `accountId`, grouped by any of `query`, `page`, `country` and `device`. This route keeps Google's filters, `type`, `aggregationType`, the `hour` dimension and `dataState`.  ### Branded queries  `brandedClassification` splits searches into `BRANDED` and `NON_BRANDED`. Google has it from February 21, 2026, and only for sites with enough search volume. As a filter it takes `equals` only and cannot be combined with a `query` filter.  ### Dates  Dates are `YYYY-MM-DD` in Pacific time. `toDate` defaults to yesterday and `fromDate` to 27 days before `toDate`, the window every report takes. Unknown fields answer 400. Google keeps 16 months, and the last two or three days are still filling in unless you pass `dataState: all`.  ### Caching and quota  Identical requests on the same site are cached for 10 minutes. Google limits each site to 1,200 queries a minute; past it the request returns 429.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$query_google_search_console_search_analytics_request = {"accountId":"6650f1c2a1b2c3d4e5f60789","fromDate":"2026-10-01","toDate":"2026-10-31","dimensions":["query"],"rowLimit":50}; // \Zernio\Model\QueryGoogleSearchConsoleSearchAnalyticsRequest

try {
    $result = $apiInstance->queryGoogleSearchConsoleSearchAnalytics($query_google_search_console_search_analytics_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->queryGoogleSearchConsoleSearchAnalytics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **query_google_search_console_search_analytics_request** | [**\Zernio\Model\QueryGoogleSearchConsoleSearchAnalyticsRequest**](../Model/QueryGoogleSearchConsoleSearchAnalyticsRequest.md)|  | |

### Return type

[**\Zernio\Model\QueryGoogleSearchConsoleSearchAnalytics200Response**](../Model/QueryGoogleSearchConsoleSearchAnalytics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `runGoogleAnalyticsRealtimeReport()`

```php
runGoogleAnalyticsRealtimeReport($run_google_analytics_realtime_report_request): \Zernio\Model\GoogleAnalyticsReport
```

Run a Google Analytics (GA4) realtime report

Activity on a connected GA4 property in the last 30 minutes (up to 60 for Analytics 360), through Google's `runRealtimeReport`. Not cached. Only realtime dimensions and metrics are accepted, e.g. `country`, `unifiedScreenName` with `activeUsers`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$run_google_analytics_realtime_report_request = {"accountId":"6650f1c2a1b2c3d4e5f60789","dimensions":["country"],"metrics":["activeUsers"]}; // \Zernio\Model\RunGoogleAnalyticsRealtimeReportRequest

try {
    $result = $apiInstance->runGoogleAnalyticsRealtimeReport($run_google_analytics_realtime_report_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->runGoogleAnalyticsRealtimeReport: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_google_analytics_realtime_report_request** | [**\Zernio\Model\RunGoogleAnalyticsRealtimeReportRequest**](../Model/RunGoogleAnalyticsRealtimeReportRequest.md)|  | |

### Return type

[**\Zernio\Model\GoogleAnalyticsReport**](../Model/GoogleAnalyticsReport.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `runGoogleAnalyticsReport()`

```php
runGoogleAnalyticsReport($run_google_analytics_report_request): \Zernio\Model\GoogleAnalyticsReport
```

Run a Google Analytics (GA4) report

Runs a report on a connected GA4 property through Google's Data API (`runReport`).  Pick any GA4 dimensions and metrics; filters and ordering use Google's own shapes.  ### Caching and quota  Identical requests on the same property are cached for 10 minutes.  Google meters each property by quota tokens. When it is used up the request returns 429 until Google refills it (hourly quotas within the hour, daily ones at midnight Pacific time).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$run_google_analytics_report_request = {"accountId":"6650f1c2a1b2c3d4e5f60789","dateRanges":[{"startDate":"30daysAgo","endDate":"yesterday"}],"dimensions":["sessionDefaultChannelGroup"],"metrics":["sessions","activeUsers","keyEvents"],"orderBys":[{"metric":{"metricName":"sessions"},"desc":true}]}; // \Zernio\Model\RunGoogleAnalyticsReportRequest

try {
    $result = $apiInstance->runGoogleAnalyticsReport($run_google_analytics_report_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->runGoogleAnalyticsReport: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **run_google_analytics_report_request** | [**\Zernio\Model\RunGoogleAnalyticsReportRequest**](../Model/RunGoogleAnalyticsReportRequest.md)|  | |

### Return type

[**\Zernio\Model\GoogleAnalyticsReport**](../Model/GoogleAnalyticsReport.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `syncExternalPosts()`

```php
syncExternalPosts($sync_external_posts_request): \Zernio\Model\SyncExternalPosts200Response
```

Sync an external post

Fetch an account's latest external posts (published directly on the platform, not through Zernio) on demand. A newly published post is then retrievable within seconds instead of waiting for the background sync, which refreshes each account at most every ~90 minutes.  Primary use case: verifying a submitted post. When a user publishes on the platform and immediately pastes the post URL into your app, call this with `accountId` plus `url` (or `postId`) to confirm the post exists and return its metadata.  ### Behavior  - Account access and connection state are checked before any platform call, including requests inside the debounce window. - Inactive accounts or accounts marked `needsReconnection` return `409` with code `ads_connection_required`. Stop scheduled retries for that account until it is reconnected, then read `GET /v1/accounts` for its current account ID. - For connected accounts, we fetch the latest posts live from the platform, then match and return the submitted post. - Requests are debounced per account (~15s): if the account was synced inside that window, the live fetch is skipped.  ### Account and platforms  `accountId` is required, because a post URL or id alone cannot be resolved to an account. The account must be connected to Zernio (we use its token to read the platform).  Supported for every platform with a listing API: Instagram, Facebook, TikTok, YouTube, X, Threads, Pinterest, Reddit, Bluesky, Google Business Profile, and LinkedIn organization accounts.  ### Locating the post  `url` accepts any format the platform uses, for example:  - `instagram.com/p/…`, `instagram.com/reel/…` - `youtu.be/…`, `youtube.com/shorts/…` - `tiktok.com/@user/video/…`, `vm.tiktok.com` short links - `pinterest.com/pin/…` on any regional domain, and `pin.it` short links  Pass `postId` (the platform media/video/pin id) as an alternative locator.  ### LinkedIn personal profiles  LinkedIn restricts `r_member_social`, so personal profiles have no listing API. Calling without `url` or `postId` returns `200` with only stored posts (no external discovery). API v2 (`POST /v2/accounts/{accountId}/external-posts/syncs`) also returns `result.warning.code = \"personal_account_not_supported\"`.  Pass a LinkedIn post link (`linkedin.com/posts/…`, `linkedin.com/feed/update/urn:li:activity:…`, `lnkd.in/…`) in `url`, or a `urn:li:share:…` / `urn:li:ugcPost:…` / `urn:li:activity:…` URN in `url` or `postId` to import that post. Posts published through Zernio are tracked automatically.  It works for posts published outside Zernio and before the account was connected, at any age. The post must be authored by the connected member.  Imported posts return full analytics (impressions, reach, reactions, comments, reshares, saves) and keep refreshing on the background analytics cycle. They carry no content/media, since LinkedIn does not expose them for personal profiles.  `publishedAt` comes from the post id:  - An activity URL (`linkedin.com/feed/update/urn:li:activity:…`) carries the publication time. - A `urn:li:share:…` / `urn:li:ugcPost:…` URN only carries the creation time, which is earlier for a post scheduled in another tool.  Pass the activity URL for the exact publication date. Importing it again for a post already imported by its URN corrects `publishedAt` on the same record.  Right after an import, the per-post `GET /v1/analytics?postId=` read can show zeros for a few minutes while the metrics are ingested. This endpoint's response carries the fetched values immediately.  ### TikTok Business accounts  A `postId` or TikTok `url` that the listing has not stored is fetched from TikTok and imported as an external post, at any age, with its current metrics.  ### Instagram accounts  An Instagram post or reel `url` that the listing has not stored is looked up by the date its link carries and imported, at any age within the 10,000 most recent posts Instagram lists for the account.  ### Analytics delay  This endpoint confirms the post exists and returns its metadata, not its metrics: read those from `GET /v1/analytics`, where post-level insights (reach, impressions) still carry the platform's own delay (e.g. ~24h on Instagram). Only a post imported by this call returns the metrics it fetched.  `synced.postsSynced` counts the stored records this call wrote:  - Most platforms: new posts and posts whose metadata changed. `postsFound: 10` with `postsSynced: 0` means the live fetch ran and every post was already up to date. - LinkedIn personal profiles, and X when the timeline read falls back to Zernio-published posts: a post whose metrics were refreshed is counted too. - A post imported by `url`/`postId` is reported through `found` and `post`. Do not rely on `postsSynced` for it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AnalyticsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$sync_external_posts_request = new \Zernio\Model\SyncExternalPostsRequest(); // \Zernio\Model\SyncExternalPostsRequest

try {
    $result = $apiInstance->syncExternalPosts($sync_external_posts_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AnalyticsApi->syncExternalPosts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **sync_external_posts_request** | [**\Zernio\Model\SyncExternalPostsRequest**](../Model/SyncExternalPostsRequest.md)|  | |

### Return type

[**\Zernio\Model\SyncExternalPosts200Response**](../Model/SyncExternalPosts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
