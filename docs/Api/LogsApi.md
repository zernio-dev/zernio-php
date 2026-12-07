# Zernio\LogsApi

Publishing logs for transparency and debugging. Each log includes the platform API endpoint, HTTP status code, request/response bodies, duration, and retry attempts. Logs are automatically deleted after 7 days.

All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**exportLogs()**](LogsApi.md#exportLogs) | **GET** /v1/logs/export | Export activity logs |
| [**getLogFacets()**](LogsApi.md#getLogFacets) | **GET** /v1/logs/facets | Count activity logs by field value |
| [**getLogHistogram()**](LogsApi.md#getLogHistogram) | **GET** /v1/logs/histogram | Count activity logs over time |
| [**listLogs()**](LogsApi.md#listLogs) | **GET** /v1/logs | List activity logs |


## `exportLogs()`

```php
exportLogs($format, $type, $status, $platform, $search, $days, $from, $to, $route, $error, $account_id, $status_code, $api_key_id, $include_read_receipts): string
```

Export activity logs

Downloads the logs matching the filters as one file, up to 5,000 rows, newest first. `format` picks NDJSON (one JSON log per line, the default), CSV or a JSON array. The response carries `Content-Disposition: attachment` with a `logs-<timestamp>.<ext>` filename.  Rows have the fields of `GET /v1/logs` items. CSV columns are the fields that hold a value in at least one row; object values are written as JSON.  Filters take the values of `GET /v1/logs`. `type`, `status` and `platform` also take a comma-separated list, and a value prefixed with `!` excludes it (`!messaging`). A restricted API key only exports the log types its resource groups allow.  Unknown query parameters are rejected with 400. Legacy aliases remain accepted: `account_id`, `status_code`, `api_key_id` and `include_read_receipts`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\LogsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$format = 'ndjson'; // string | File format
$type = 'all'; // string | Log category, as on `GET /v1/logs`. `all` exports every category.
$status = 'status_example'; // string | Filter by status
$platform = 'platform_example'; // string | Filter by platform
$search = 'search_example'; // string | Free-text search across log fields
$days = 7; // int | Number of days to look back (max 90)
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Precise start instant (ISO 8601); narrows within the day range
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Precise end instant (ISO 8601)
$route = 'route_example'; // string | Filter API request logs by route pattern (e.g. /v1/posts/{postId})
$error = 'error_example'; // string | Filter failed logs by error message
$account_id = 'account_id_example'; // string | Filter by connected account ID
$status_code = 'status_code_example'; // string | Filter by exact HTTP status code (api_request logs)
$api_key_id = 'api_key_id_example'; // string | Filter by the API key that made the request (api_request logs)
$include_read_receipts = false; // bool | Include message.read / message.delivered events (hidden by default for messaging logs)

try {
    $result = $apiInstance->exportLogs($format, $type, $status, $platform, $search, $days, $from, $to, $route, $error, $account_id, $status_code, $api_key_id, $include_read_receipts);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling LogsApi->exportLogs: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **format** | **string**| File format | [optional] [default to &#39;ndjson&#39;] |
| **type** | **string**| Log category, as on &#x60;GET /v1/logs&#x60;. &#x60;all&#x60; exports every category. | [optional] [default to &#39;all&#39;] |
| **status** | **string**| Filter by status | [optional] |
| **platform** | **string**| Filter by platform | [optional] |
| **search** | **string**| Free-text search across log fields | [optional] |
| **days** | **int**| Number of days to look back (max 90) | [optional] [default to 7] |
| **from** | **\DateTime**| Precise start instant (ISO 8601); narrows within the day range | [optional] |
| **to** | **\DateTime**| Precise end instant (ISO 8601) | [optional] |
| **route** | **string**| Filter API request logs by route pattern (e.g. /v1/posts/{postId}) | [optional] |
| **error** | **string**| Filter failed logs by error message | [optional] |
| **account_id** | **string**| Filter by connected account ID | [optional] |
| **status_code** | **string**| Filter by exact HTTP status code (api_request logs) | [optional] |
| **api_key_id** | **string**| Filter by the API key that made the request (api_request logs) | [optional] |
| **include_read_receipts** | **bool**| Include message.read / message.delivered events (hidden by default for messaging logs) | [optional] [default to false] |

### Return type

**string**

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/x-ndjson`, `text/csv`, `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getLogFacets()`

```php
getLogFacets($days, $from, $search, $include_read_receipts): \Zernio\Model\GetLogFacets200Response
```

Count activity logs by field value

Counts the logs of the last `days` days per value of each filter of `GET /v1/logs` (status, type, platform, route, account, error, status code, API key), across every log type, with readable names for the accounts and API keys counted. Use the values to build `GET /v1/logs` filters.  Route, account, error and API key list the most frequent values only; their `*Total` field says how many distinct values the window holds. A restricted API key only counts the log types its resource groups allow.  Unknown query parameters are rejected with 400.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\LogsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$days = 7; // int | Number of days to look back (max 90)
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Precise start instant (ISO 8601); narrows within the day range
$search = 'search_example'; // string | Free-text search across log fields
$include_read_receipts = false; // bool | Include message.read / message.delivered events (hidden by default for messaging logs)

try {
    $result = $apiInstance->getLogFacets($days, $from, $search, $include_read_receipts);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling LogsApi->getLogFacets: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **days** | **int**| Number of days to look back (max 90) | [optional] [default to 7] |
| **from** | **\DateTime**| Precise start instant (ISO 8601); narrows within the day range | [optional] |
| **search** | **string**| Free-text search across log fields | [optional] |
| **include_read_receipts** | **bool**| Include message.read / message.delivered events (hidden by default for messaging logs) | [optional] [default to false] |

### Return type

[**\Zernio\Model\GetLogFacets200Response**](../Model/GetLogFacets200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getLogHistogram()`

```php
getLogHistogram($type, $status, $platform, $days, $bucket_seconds, $from, $to, $route, $error, $account_id, $status_code, $api_key_id, $include_read_receipts): \Zernio\Model\GetWebhookLogHistogram200Response
```

Count activity logs over time

The logs matching the filters in time buckets of `bucketSeconds`, oldest first, with how many failed.  Filters take the values of `GET /v1/logs`; `type`, `status` and `platform` also take a comma-separated list, and a value prefixed with `!` excludes it. A restricted API key only counts the log types its resource groups allow.  Unknown query parameters are rejected with 400. Legacy aliases remain accepted: `account_id`, `status_code`, `api_key_id`, `include_read_receipts` and `bucket_seconds`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\LogsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$type = 'all'; // string | Log category, as on `GET /v1/logs`. `all` counts every category.
$status = 'status_example'; // string | Filter by status
$platform = 'platform_example'; // string | Filter by platform
$days = 7; // int | Number of days to look back (max 90)
$bucket_seconds = 3600; // int | Bucket width in seconds (minimum 60; 3600 is hourly)
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Precise start instant (ISO 8601); narrows within the day range
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Precise end instant (ISO 8601)
$route = 'route_example'; // string | Filter API request logs by route pattern (e.g. /v1/posts/{postId})
$error = 'error_example'; // string | Filter failed logs by error message
$account_id = 'account_id_example'; // string | Filter by connected account ID
$status_code = 'status_code_example'; // string | Filter by exact HTTP status code (api_request logs)
$api_key_id = 'api_key_id_example'; // string | Filter by the API key that made the request (api_request logs)
$include_read_receipts = false; // bool | Include message.read / message.delivered events (hidden by default for messaging logs)

try {
    $result = $apiInstance->getLogHistogram($type, $status, $platform, $days, $bucket_seconds, $from, $to, $route, $error, $account_id, $status_code, $api_key_id, $include_read_receipts);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling LogsApi->getLogHistogram: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **type** | **string**| Log category, as on &#x60;GET /v1/logs&#x60;. &#x60;all&#x60; counts every category. | [optional] [default to &#39;all&#39;] |
| **status** | **string**| Filter by status | [optional] |
| **platform** | **string**| Filter by platform | [optional] |
| **days** | **int**| Number of days to look back (max 90) | [optional] [default to 7] |
| **bucket_seconds** | **int**| Bucket width in seconds (minimum 60; 3600 is hourly) | [optional] [default to 3600] |
| **from** | **\DateTime**| Precise start instant (ISO 8601); narrows within the day range | [optional] |
| **to** | **\DateTime**| Precise end instant (ISO 8601) | [optional] |
| **route** | **string**| Filter API request logs by route pattern (e.g. /v1/posts/{postId}) | [optional] |
| **error** | **string**| Filter failed logs by error message | [optional] |
| **account_id** | **string**| Filter by connected account ID | [optional] |
| **status_code** | **string**| Filter by exact HTTP status code (api_request logs) | [optional] |
| **api_key_id** | **string**| Filter by the API key that made the request (api_request logs) | [optional] |
| **include_read_receipts** | **bool**| Include message.read / message.delivered events (hidden by default for messaging logs) | [optional] [default to false] |

### Return type

[**\Zernio\Model\GetWebhookLogHistogram200Response**](../Model/GetWebhookLogHistogram200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listLogs()`

```php
listLogs($type, $status, $platform, $action, $search, $days, $limit, $skip, $account_id, $event, $request_id, $from, $to, $status_code, $api_key_id, $profile_id, $include_read_receipts): \Zernio\Model\ListLogs200Response
```

List activity logs

Unified logs endpoint. Returns logs for publishing, connections, webhooks, and messaging. Filter by type, platform, status, and time range. Logs are retained for 90 days. Legacy query aliases remain accepted: `account_id` for `accountId`, `request_id` for `requestId`, `status_code` for `statusCode`, `api_key_id` for `apiKeyId`, and `include_read_receipts` for `includeReadReceipts`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\LogsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$type = 'publishing'; // string | Log category to query. Use `all` for the unified view across every category, or `api_request` for your API request logs (method, path, status, latency).
$status = 'status_example'; // string | Filter by status
$platform = 'platform_example'; // string | Filter by platform
$action = 'action_example'; // string | Filter by action (e.g., post.published, message.sent, message.media_download_failed, account.connected, webhook.delivered)
$search = 'search_example'; // string | Free-text search across log fields
$days = 90; // int | Number of days to look back (max 90)
$limit = 50; // int | Maximum number of logs to return (max 100)
$skip = 0; // int | Number of logs to skip (for pagination)
$account_id = 'account_id_example'; // string | Filter by connected account ID
$event = 'event_example'; // string | Filter webhook logs by event (e.g. post.published, message.received)
$request_id = 'request_id_example'; // string | Correlation ID. Returns every log spawned by a single API request
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Precise start instant (ISO 8601); narrows within the day range
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Precise end instant (ISO 8601)
$status_code = 56; // int | Filter by exact HTTP status code (api_request logs)
$api_key_id = 'api_key_id_example'; // string | Filter by the API key that made the request (api_request logs)
$profile_id = 'profile_id_example'; // string | Filter by profile: every log type carries the profile it belongs to, and an API request log carries the profileId the call named
$include_read_receipts = false; // bool | Include message.read / message.delivered events (hidden by default for messaging logs)

try {
    $result = $apiInstance->listLogs($type, $status, $platform, $action, $search, $days, $limit, $skip, $account_id, $event, $request_id, $from, $to, $status_code, $api_key_id, $profile_id, $include_read_receipts);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling LogsApi->listLogs: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **type** | **string**| Log category to query. Use &#x60;all&#x60; for the unified view across every category, or &#x60;api_request&#x60; for your API request logs (method, path, status, latency). | [optional] [default to &#39;publishing&#39;] |
| **status** | **string**| Filter by status | [optional] |
| **platform** | **string**| Filter by platform | [optional] |
| **action** | **string**| Filter by action (e.g., post.published, message.sent, message.media_download_failed, account.connected, webhook.delivered) | [optional] |
| **search** | **string**| Free-text search across log fields | [optional] |
| **days** | **int**| Number of days to look back (max 90) | [optional] [default to 90] |
| **limit** | **int**| Maximum number of logs to return (max 100) | [optional] [default to 50] |
| **skip** | **int**| Number of logs to skip (for pagination) | [optional] [default to 0] |
| **account_id** | **string**| Filter by connected account ID | [optional] |
| **event** | **string**| Filter webhook logs by event (e.g. post.published, message.received) | [optional] |
| **request_id** | **string**| Correlation ID. Returns every log spawned by a single API request | [optional] |
| **from** | **\DateTime**| Precise start instant (ISO 8601); narrows within the day range | [optional] |
| **to** | **\DateTime**| Precise end instant (ISO 8601) | [optional] |
| **status_code** | **int**| Filter by exact HTTP status code (api_request logs) | [optional] |
| **api_key_id** | **string**| Filter by the API key that made the request (api_request logs) | [optional] |
| **profile_id** | **string**| Filter by profile: every log type carries the profile it belongs to, and an API request log carries the profileId the call named | [optional] |
| **include_read_receipts** | **bool**| Include message.read / message.delivered events (hidden by default for messaging logs) | [optional] [default to false] |

### Return type

[**\Zernio\Model\ListLogs200Response**](../Model/ListLogs200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
