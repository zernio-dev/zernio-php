# Zernio\AdCampaignResultsApi



All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteCampaignResultMetric()**](AdCampaignResultsApi.md#deleteCampaignResultMetric) | **DELETE** /v1/ads/campaign-results/metrics/{key} | Delete a formula |
| [**getCampaignResultEvents()**](AdCampaignResultsApi.md#getCampaignResultEvents) | **GET** /v1/ads/campaign-results/events | List the events that count as campaign results |
| [**getCampaignResultProfit()**](AdCampaignResultsApi.md#getCampaignResultProfit) | **GET** /v1/ads/campaign-results/profit | Get your profit setting |
| [**getCampaignResultsTotals()**](AdCampaignResultsApi.md#getCampaignResultsTotals) | **GET** /v1/ads/campaign-results/totals | Get your results totals |
| [**getCampaignResultsUpload()**](AdCampaignResultsApi.md#getCampaignResultsUpload) | **GET** /v1/ads/campaign-results/uploads/{uploadId} | Check a results upload |
| [**getTagNewAds()**](AdCampaignResultsApi.md#getTagNewAds) | **GET** /v1/ads/campaign-results/tag-new-ads | Get the Tag new ads setting |
| [**listCampaignResultConversionActions()**](AdCampaignResultsApi.md#listCampaignResultConversionActions) | **GET** /v1/ads/campaign-results/conversion-actions | List Google conversion actions for formulas |
| [**listCampaignResultMetrics()**](AdCampaignResultsApi.md#listCampaignResultMetrics) | **GET** /v1/ads/campaign-results/metrics | List your result metrics |
| [**listCampaignResults()**](AdCampaignResultsApi.md#listCampaignResults) | **GET** /v1/ads/campaign-results | List your results per campaign |
| [**setCampaignResultEvents()**](AdCampaignResultsApi.md#setCampaignResultEvents) | **PUT** /v1/ads/campaign-results/events | Choose the events that count as campaign results |
| [**setCampaignResultMetric()**](AdCampaignResultsApi.md#setCampaignResultMetric) | **PUT** /v1/ads/campaign-results/metrics/{key} | Name a result metric or define a formula |
| [**setCampaignResultProfit()**](AdCampaignResultsApi.md#setCampaignResultProfit) | **PUT** /v1/ads/campaign-results/profit | Set your margin and cost per order |
| [**setTagNewAds()**](AdCampaignResultsApi.md#setTagNewAds) | **PUT** /v1/ads/campaign-results/tag-new-ads | Turn Tag new ads on or off |
| [**uploadCampaignResults()**](AdCampaignResultsApi.md#uploadCampaignResults) | **POST** /v1/ads/campaign-results | Upload your results per campaign |


## `deleteCampaignResultMetric()`

```php
deleteCampaignResultMetric($key)
```

Delete a formula

Deletes a formula your team defined with `PUT /v1/ads/campaign-results/metrics/{key}`. It leaves the Campaigns table, reports and `GET /v1/ads/campaign-results`. Ad rules that read it get no value.  If the key is a built-in formula's (such as `cost_per_sale`), the built-in comes back with its default formula.  A metric you send is not a formula and answers 404: its next upload would create it again.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$key = 'key_example'; // string

try {
    $apiInstance->deleteCampaignResultMetric($key);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->deleteCampaignResultMetric: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **key** | **string**|  | |

### Return type

void (empty response body)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCampaignResultEvents()`

```php
getCampaignResultEvents(): \Zernio\Model\GetCampaignResultEvents200Response
```

List the events that count as campaign results

The names of the events sent to `POST /v1/events` that your team counts as campaign results. Only these are tied to a campaign when they arrive. Until you choose, they are `Purchase`, `Lead` and `QualifiedLead`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getCampaignResultEvents();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->getCampaignResultEvents: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\GetCampaignResultEvents200Response**](../Model/GetCampaignResultEvents200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCampaignResultProfit()`

```php
getCampaignResultProfit(): \Zernio\Model\CampaignResultProfit
```

Get your profit setting

The margin and cost per order your team's profit metrics use. Both are `null` until you set them.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getCampaignResultProfit();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->getCampaignResultProfit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\CampaignResultProfit**](../Model/CampaignResultProfit.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCampaignResultsTotals()`

```php
getCampaignResultsTotals($from_date, $to_date, $model, $ad_account_ids): \Zernio\Model\GetCampaignResultsTotals200Response
```

Get your results totals

Each metric you send summed over a date range across every campaign of the ad accounts your key can see, or of the ones you name. Each day counts its newest uploaded value only, plus the events sent to `POST /v1/events` that are tied to a campaign.  Google Ads accounts also add the `google_*` conversion keys your formulas read, and only those, once Zernio has synced every day of the range for every Google account in scope (see `PUT /v1/ads/campaign-results/metrics/{key}`).  An event counts here up to 15 minutes after it arrives.  Formulas are not computed here, since they also read the platform's numbers: apply one to these totals and the account's spend for the same range, or read it per campaign from `GET /v1/ads/tree?results=true`.  The newer way to read this is `GET /v1/metrics/ad-accounts`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive. At most 400 days after `fromDate`.
$model = 'last_click'; // string | Attribution model your stored sales and leads count under. `last_click` (default) counts each event whole for the campaign it matched. The others split it across the campaigns of its earlier touches, so counts and revenue can be fractional. Uploads read the same under every model.
$ad_account_ids = 'ad_account_ids_example'; // string | Comma-separated platform ad account ids, at most 100. Omit for every ad account your key can see.

try {
    $result = $apiInstance->getCampaignResultsTotals($from_date, $to_date, $model, $ad_account_ids);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->getCampaignResultsTotals: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from_date** | **\DateTime**|  | |
| **to_date** | **\DateTime**| Inclusive. At most 400 days after &#x60;fromDate&#x60;. | |
| **model** | **string**| Attribution model your stored sales and leads count under. &#x60;last_click&#x60; (default) counts each event whole for the campaign it matched. The others split it across the campaigns of its earlier touches, so counts and revenue can be fractional. Uploads read the same under every model. | [optional] [default to &#39;last_click&#39;] |
| **ad_account_ids** | **string**| Comma-separated platform ad account ids, at most 100. Omit for every ad account your key can see. | [optional] |

### Return type

[**\Zernio\Model\GetCampaignResultsTotals200Response**](../Model/GetCampaignResultsTotals200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCampaignResultsUpload()`

```php
getCampaignResultsUpload($upload_id): \Zernio\Model\GetCampaignResultsUpload200Response
```

Check a results upload

How an upload was matched: rows matched and unmatched, and up to 100 unmatched rows with why (`no_campaign` or `ambiguous`).  `status` turns `done` once every row is processed, usually within seconds. Uploads are kept for 30 days.  A `failed` upload says why in `failureReason`. Send it again: re-sending a day replaces it, so nothing is counted twice.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$upload_id = 'upload_id_example'; // string

try {
    $result = $apiInstance->getCampaignResultsUpload($upload_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->getCampaignResultsUpload: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **upload_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetCampaignResultsUpload200Response**](../Model/GetCampaignResultsUpload200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTagNewAds()`

```php
getTagNewAds(): \Zernio\Model\GetTagNewAds200Response
```

Get the Tag new ads setting

Whether new Meta and Google ads created through Zernio carry the Zernio ad tag (`zrn=<platform ad id>` on the landing URL) when the create request does not set `tracking.zernioTag`. Off until you turn it on.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getTagNewAds();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->getTagNewAds: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\GetTagNewAds200Response**](../Model/GetTagNewAds200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCampaignResultConversionActions()`

```php
listCampaignResultConversionActions(): \Zernio\Model\ListCampaignResultConversionActions200Response
```

List Google conversion actions for formulas

The Google Ads conversion actions on the ad accounts your key can see, sorted by name: each account's enabled actions, plus any action whose conversions Zernio already synced. Each `id` is the one in the `google_*_<id>` keys a formula reads (see `PUT /v1/ads/campaign-results/metrics/{key}`).  Current actions are read from Google for at most 50 ad accounts and kept for up to 10 minutes. An account Google refuses is skipped. A formula shows an action's values after the account's next sync.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listCampaignResultConversionActions();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->listCampaignResultConversionActions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\ListCampaignResultConversionActions200Response**](../Model/ListCampaignResultConversionActions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCampaignResultMetrics()`

```php
listCampaignResultMetrics(): \Zernio\Model\ListCampaignResultMetrics200Response
```

List your result metrics

The metric keys your team has sent, with their label and kind, then the formulas: your own and the built-in ones (`cac_percent`, `cost_per_sale`, `cost_per_lead`, `cost_per_qualified_lead`, `lead_to_sale`, `qualified_rate`, `zernio_roas`).  Once you set a margin with `PUT /v1/ads/campaign-results/profit`, the built-ins add `profit`, `poas` and `profit_after_ads`. A new key appears as a `count` labelled from the key; name it, or define a formula, with `PUT /v1/ads/campaign-results/metrics/{key}`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listCampaignResultMetrics();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->listCampaignResultMetrics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\ListCampaignResultMetrics200Response**](../Model/ListCampaignResultMetrics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCampaignResults()`

```php
listCampaignResults($from_date, $to_date, $model, $campaign_ids, $limit, $cursor): \Zernio\Model\ListCampaignResults200Response
```

List your results per campaign

Your results summed per campaign over a date range, one entry per campaign with every metric it has, for the ad accounts your key can see. Each day counts its newest uploaded value only, plus the events sent to `POST /v1/events` that are tied to the campaign (`sales`, `revenue`, `leads`, `qualified_leads`).  Google Ads campaigns also carry the `google_*` conversion keys your formulas read, and only those (see `PUT /v1/ads/campaign-results/metrics/{key}`). They appear once Zernio has synced every day of the range; a key with no conversions is then 0.  An event counts here up to 15 minutes after it arrives.  Paginated by campaign: pass `nextCursor` back as `cursor` until it is null.  The newer way to read this is `GET /v1/metrics/campaigns`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive. At most 400 days after `fromDate`.
$model = 'last_click'; // string | Attribution model your stored sales and leads count under. `last_click` (default) counts each event whole for the campaign it matched. The others split it across the campaigns of its earlier touches, so counts and revenue can be fractional. Uploads read the same under every model.
$campaign_ids = 'campaign_ids_example'; // string | Comma-separated platform campaign ids, at most 500. Omit for all campaigns.
$limit = 100; // int | Campaigns per page.
$cursor = 'cursor_example'; // string | `nextCursor` from the previous page.

try {
    $result = $apiInstance->listCampaignResults($from_date, $to_date, $model, $campaign_ids, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->listCampaignResults: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from_date** | **\DateTime**|  | |
| **to_date** | **\DateTime**| Inclusive. At most 400 days after &#x60;fromDate&#x60;. | |
| **model** | **string**| Attribution model your stored sales and leads count under. &#x60;last_click&#x60; (default) counts each event whole for the campaign it matched. The others split it across the campaigns of its earlier touches, so counts and revenue can be fractional. Uploads read the same under every model. | [optional] [default to &#39;last_click&#39;] |
| **campaign_ids** | **string**| Comma-separated platform campaign ids, at most 500. Omit for all campaigns. | [optional] |
| **limit** | **int**| Campaigns per page. | [optional] [default to 100] |
| **cursor** | **string**| &#x60;nextCursor&#x60; from the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListCampaignResults200Response**](../Model/ListCampaignResults200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setCampaignResultEvents()`

```php
setCampaignResultEvents($set_campaign_result_events_request): \Zernio\Model\SetCampaignResultEvents200Response
```

Choose the events that count as campaign results

Sets which stored events are tied to a campaign when they arrive and add to its results.  `Purchase` adds `sales` and `revenue`, `Lead` adds `leads` and `QualifiedLead` adds `qualified_leads`. Any other event adds 1 per event to a metric keyed `event_` plus its name in lowercase, e.g. `event_completeregistration`, which formulas and rules can read.  Events stored before the change keep how they were counted. Send `null` to go back to `Purchase`, `Lead` and `QualifiedLead`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$set_campaign_result_events_request = new \Zernio\Model\SetCampaignResultEventsRequest(); // \Zernio\Model\SetCampaignResultEventsRequest

try {
    $result = $apiInstance->setCampaignResultEvents($set_campaign_result_events_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->setCampaignResultEvents: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **set_campaign_result_events_request** | [**\Zernio\Model\SetCampaignResultEventsRequest**](../Model/SetCampaignResultEventsRequest.md)|  | |

### Return type

[**\Zernio\Model\SetCampaignResultEvents200Response**](../Model/SetCampaignResultEvents200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setCampaignResultMetric()`

```php
setCampaignResultMetric($key, $set_campaign_result_metric_request): \Zernio\Model\SetCampaignResultMetric200Response
```

Name a result metric or define a formula

Sets a metric key's label and kind: `count` for things you count (leads, sales), `money` with its currency (revenue), `percent` or `ratio`.  Send `formula` to make it a computed metric: `+ - * /` and parentheses over `spend`, `impressions`, `clicks`, `conversions`, `purchase_value` and the metrics you send, at most 200 characters. A formula cannot read another formula.  On Google Ads campaigns a formula can also read Google's conversions per conversion action: `google_conv_<id>`, `google_conv_value_<id>`, `google_all_conv_<id>` and `google_all_conv_value_<id>`, with the ids from `GET /v1/ads/campaign-results/conversion-actions`, and all conversions over every action as `google_all_conv` and `google_all_conv_value`. Keys starting with these names are taken.  It is computed per campaign over the summed values of the range, and has no value when an input is missing or a division is by zero.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$key = 'key_example'; // string
$set_campaign_result_metric_request = new \Zernio\Model\SetCampaignResultMetricRequest(); // \Zernio\Model\SetCampaignResultMetricRequest

try {
    $result = $apiInstance->setCampaignResultMetric($key, $set_campaign_result_metric_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->setCampaignResultMetric: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **key** | **string**|  | |
| **set_campaign_result_metric_request** | [**\Zernio\Model\SetCampaignResultMetricRequest**](../Model/SetCampaignResultMetricRequest.md)|  | |

### Return type

[**\Zernio\Model\SetCampaignResultMetric200Response**](../Model/SetCampaignResultMetric200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setCampaignResultProfit()`

```php
setCampaignResultProfit($set_campaign_result_profit_request): \Zernio\Model\CampaignResultProfit
```

Set your margin and cost per order

With a `marginPercent`, your team gets three built-in formulas, listed in `GET /v1/ads/campaign-results/metrics` and readable in `GET /v1/ads/campaign-results`, the Campaigns table and ad rules (`result:profit`), under every attribution model:  - `profit` = `revenue * marginPercent / 100 - sales * costPerOrder` - `poas` = `profit / spend` (profit on ad spend) - `profit_after_ads` = `profit - spend`  `revenue` and `sales` are the values counted from `Purchase` events or the ones you upload. `costPerOrder` is in each ad account's currency, the one its revenue is counted in. Values are rounded to 2 decimals. Send `marginPercent: null` to remove the profit metrics.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$set_campaign_result_profit_request = new \Zernio\Model\SetCampaignResultProfitRequest(); // \Zernio\Model\SetCampaignResultProfitRequest

try {
    $result = $apiInstance->setCampaignResultProfit($set_campaign_result_profit_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->setCampaignResultProfit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **set_campaign_result_profit_request** | [**\Zernio\Model\SetCampaignResultProfitRequest**](../Model/SetCampaignResultProfitRequest.md)|  | |

### Return type

[**\Zernio\Model\CampaignResultProfit**](../Model/CampaignResultProfit.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setTagNewAds()`

```php
setTagNewAds($set_tag_new_ads_request): \Zernio\Model\SetTagNewAds200Response
```

Turn Tag new ads on or off

With `enabled: true`, every new Meta and Google ad created through `POST /v1/ads/create` carries `zrn=<platform ad id>` on its landing URL, so the conversions it brings are tied to its campaign. A request that sets `tracking.zernioTag` keeps its own choice.  The same rules as `tracking.zernioTag` apply: lead forms, call ads, existing creatives and app promotion are skipped, and a Google ad is tagged only when it inherits no final URL suffix. Existing ads are never changed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$set_tag_new_ads_request = new \Zernio\Model\SetTagNewAdsRequest(); // \Zernio\Model\SetTagNewAdsRequest

try {
    $result = $apiInstance->setTagNewAds($set_tag_new_ads_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->setTagNewAds: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **set_tag_new_ads_request** | [**\Zernio\Model\SetTagNewAdsRequest**](../Model/SetTagNewAdsRequest.md)|  | |

### Return type

[**\Zernio\Model\SetTagNewAds200Response**](../Model/SetTagNewAds200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `uploadCampaignResults()`

```php
uploadCampaignResults($upload_campaign_results_request, $idempotency_key): \Zernio\Model\UploadCampaignResults202Response
```

Upload your results per campaign

Sends your own daily numbers per campaign (qualified leads, sales, revenue...) so rules and reports can use them next to spend.  Name each row's campaign by `campaignId`, `utmCampaign` or `campaignName`. Rows are matched in the background: the `202` returns an `uploadId`, and `Location` points to `GET /v1/ads/campaign-results/uploads/{uploadId}`.  Re-sending a day replaces it. Send an `Idempotency-Key` to retry safely. Limits per team: 60 requests and 20,000 rows per hour, 512 KB per request.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdCampaignResultsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$upload_campaign_results_request = new \Zernio\Model\UploadCampaignResultsRequest(); // \Zernio\Model\UploadCampaignResultsRequest
$idempotency_key = 'idempotency_key_example'; // string | A retry with the same key and body replays the first response instead of uploading twice.

try {
    $result = $apiInstance->uploadCampaignResults($upload_campaign_results_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdCampaignResultsApi->uploadCampaignResults: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **upload_campaign_results_request** | [**\Zernio\Model\UploadCampaignResultsRequest**](../Model/UploadCampaignResultsRequest.md)|  | |
| **idempotency_key** | **string**| A retry with the same key and body replays the first response instead of uploading twice. | [optional] |

### Return type

[**\Zernio\Model\UploadCampaignResults202Response**](../Model/UploadCampaignResults202Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
