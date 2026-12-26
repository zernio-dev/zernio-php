# Zernio\ConversionsApi

Server-side Conversions API: send + adjust conversion events (with hashed matching and consent/LDU forwarding), read Event Match Quality, and manage conversion destinations (pixels/datasets) and their ad-account associations. Supported on Meta, Google, TikTok, LinkedIn, Pinterest, OpenAI Ads and Reddit (badges show per operation).  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**addAdConversionAssociations()**](ConversionsApi.md#addAdConversionAssociations) | **POST** /v1/ads/conversions/destinations/{destinationId}/associations | Associate campaigns |
| [**addConversionAssociations()**](ConversionsApi.md#addConversionAssociations) | **POST** /v1/accounts/{accountId}/conversion-destinations/{destinationId}/associations | Associate campaigns |
| [**adjustConversions()**](ConversionsApi.md#adjustConversions) | **POST** /v1/ads/conversions/adjustments | Adjust uploaded conversions |
| [**checkTrackingSiteHostname()**](ConversionsApi.md#checkTrackingSiteHostname) | **POST** /v1/tracking-sites/{siteId}/hostname-check | Check a tracking site&#39;s custom subdomain now |
| [**checkTrackingSiteProxy()**](ConversionsApi.md#checkTrackingSiteProxy) | **POST** /v1/tracking-sites/{siteId}/proxy-check | Check a tracking site&#39;s own-domain path |
| [**checkTrackingSiteTag()**](ConversionsApi.md#checkTrackingSiteTag) | **POST** /v1/tracking-sites/{siteId}/tag-check | Check the tag on a tracking site&#39;s homepage |
| [**createAdConversionDestination()**](ConversionsApi.md#createAdConversionDestination) | **POST** /v1/ads/conversions/destinations | Create a conversion destination |
| [**createAdCustomConversion()**](ConversionsApi.md#createAdCustomConversion) | **POST** /v1/ads/conversions/custom-conversions | Create custom conversion |
| [**createConversionAction()**](ConversionsApi.md#createConversionAction) | **POST** /v1/ads/conversions/actions | Create conversion action |
| [**createConversionDestination()**](ConversionsApi.md#createConversionDestination) | **POST** /v1/accounts/{accountId}/conversion-destinations | Create a conversion destination |
| [**createCustomConversionGoal()**](ConversionsApi.md#createCustomConversionGoal) | **POST** /v1/ads/conversions/custom-goals | Create a custom conversion goal |
| [**createEventDestination()**](ConversionsApi.md#createEventDestination) | **POST** /v1/events/destinations | Add an event destination |
| [**createFacebookDataset()**](ConversionsApi.md#createFacebookDataset) | **POST** /v1/facebook/dataset | Get the Page dataset for Messenger events |
| [**createForwardingRule()**](ConversionsApi.md#createForwardingRule) | **POST** /v1/events/forwarding-rules | Add a forwarding rule |
| [**createTrackingSite()**](ConversionsApi.md#createTrackingSite) | **POST** /v1/tracking-sites | Turn on server-side tracking for a website |
| [**deleteAdConversionDestination()**](ConversionsApi.md#deleteAdConversionDestination) | **DELETE** /v1/ads/conversions/destinations/{destinationId} | Delete a conversion destination |
| [**deleteConversionDestination()**](ConversionsApi.md#deleteConversionDestination) | **DELETE** /v1/accounts/{accountId}/conversion-destinations/{destinationId} | Delete a conversion destination |
| [**deleteEventDestination()**](ConversionsApi.md#deleteEventDestination) | **DELETE** /v1/events/destinations/{destinationId} | Remove an event destination |
| [**deleteForwardingRule()**](ConversionsApi.md#deleteForwardingRule) | **DELETE** /v1/events/forwarding-rules/{ruleId} | Remove a forwarding rule |
| [**deleteTrackingSite()**](ConversionsApi.md#deleteTrackingSite) | **DELETE** /v1/tracking-sites/{siteId} | Delete a tracking site |
| [**getAdConversionDestination()**](ConversionsApi.md#getAdConversionDestination) | **GET** /v1/ads/conversions/destinations/{destinationId} | Get a conversion destination |
| [**getAdConversionMetrics()**](ConversionsApi.md#getAdConversionMetrics) | **GET** /v1/ads/conversions/destinations/{destinationId}/metrics | Get attribution metrics |
| [**getConversionDestination()**](ConversionsApi.md#getConversionDestination) | **GET** /v1/accounts/{accountId}/conversion-destinations/{destinationId} | Get a conversion destination |
| [**getConversionMetrics()**](ConversionsApi.md#getConversionMetrics) | **GET** /v1/accounts/{accountId}/conversion-destinations/{destinationId}/metrics | Get attribution metrics |
| [**getConversionPaths()**](ConversionsApi.md#getConversionPaths) | **GET** /v1/events/paths | List the touch paths that lead to conversions |
| [**getConversionsQuality()**](ConversionsApi.md#getConversionsQuality) | **GET** /v1/ads/conversions/quality | Get Event Match Quality |
| [**getEvent()**](ConversionsApi.md#getEvent) | **GET** /v1/events/{eventId} | Get one stored event and its deliveries |
| [**getEventsAccuracy()**](ConversionsApi.md#getEventsAccuracy) | **GET** /v1/events/accuracy | Get delivery accuracy per destination |
| [**getEventsOverview()**](ConversionsApi.md#getEventsOverview) | **GET** /v1/events/overview | Get today&#39;s tracking overview |
| [**getEventsOverviewDaily()**](ConversionsApi.md#getEventsOverviewDaily) | **GET** /v1/events/overview/daily | Get daily tracking figures |
| [**getLtvCohorts()**](ConversionsApi.md#getLtvCohorts) | **GET** /v1/events/ltv | Get buyer cohorts by first purchase month and first channel |
| [**getSurveyAnswers()**](ConversionsApi.md#getSurveyAnswers) | **GET** /v1/events/survey | Get post-purchase survey answers |
| [**getTrackingSite()**](ConversionsApi.md#getTrackingSite) | **GET** /v1/tracking-sites/{siteId} | Get a tracking site |
| [**getTrackingSiteDnsSetup()**](ConversionsApi.md#getTrackingSiteDnsSetup) | **GET** /v1/tracking-sites/{siteId}/dns-setup | Get a one-click DNS setup link for a tracking site |
| [**installTrackingSiteWithTagManager()**](ConversionsApi.md#installTrackingSiteWithTagManager) | **POST** /v1/tracking-sites/{siteId}/tag-manager | Install a tracking site&#39;s tag through Google Tag Manager |
| [**linkTrackingSiteAdAccount()**](ConversionsApi.md#linkTrackingSiteAdAccount) | **POST** /v1/tracking-sites/ad-accounts/link | Send a profile&#39;s conversions to an ad account |
| [**listAdConversionAssociations()**](ConversionsApi.md#listAdConversionAssociations) | **GET** /v1/ads/conversions/destinations/{destinationId}/associations | List associated campaigns |
| [**listAdConversionDestinations()**](ConversionsApi.md#listAdConversionDestinations) | **GET** /v1/ads/conversions/destinations | List conversion destinations |
| [**listAdConversionGoals()**](ConversionsApi.md#listAdConversionGoals) | **GET** /v1/ads/conversions/goals | List account conversion goals |
| [**listAdCustomConversions()**](ConversionsApi.md#listAdCustomConversions) | **GET** /v1/ads/conversions/custom-conversions | List custom conversions |
| [**listConversionActions()**](ConversionsApi.md#listConversionActions) | **GET** /v1/ads/conversions/actions | List conversion actions |
| [**listConversionAssociations()**](ConversionsApi.md#listConversionAssociations) | **GET** /v1/accounts/{accountId}/conversion-destinations/{destinationId}/associations | List associated campaigns |
| [**listConversionDestinations()**](ConversionsApi.md#listConversionDestinations) | **GET** /v1/accounts/{accountId}/conversion-destinations | List conversion destinations |
| [**listCustomConversionGoals()**](ConversionsApi.md#listCustomConversionGoals) | **GET** /v1/ads/conversions/custom-goals | List custom conversion goals |
| [**listEventDestinations()**](ConversionsApi.md#listEventDestinations) | **GET** /v1/events/destinations | List event destinations |
| [**listEventNames()**](ConversionsApi.md#listEventNames) | **GET** /v1/events/names | List stored event names |
| [**listEvents()**](ConversionsApi.md#listEvents) | **GET** /v1/events | List stored events |
| [**listForwardingRules()**](ConversionsApi.md#listForwardingRules) | **GET** /v1/events/forwarding-rules | List forwarding rules |
| [**listTagManagerContainers()**](ConversionsApi.md#listTagManagerContainers) | **GET** /v1/tracking-sites/tag-manager-containers | List Google Tag Manager containers |
| [**listTrackingSiteAdAccounts()**](ConversionsApi.md#listTrackingSiteAdAccounts) | **GET** /v1/tracking-sites/ad-accounts | List a profile&#39;s ad accounts that can receive conversions |
| [**listTrackingSiteAdClicks()**](ConversionsApi.md#listTrackingSiteAdClicks) | **GET** /v1/tracking-sites/{siteId}/ad-clicks | List a tracking site&#39;s ad clicks by platform |
| [**listTrackingSiteRecentHits()**](ConversionsApi.md#listTrackingSiteRecentHits) | **GET** /v1/tracking-sites/{siteId}/recent-hits | List a tracking site&#39;s latest hits |
| [**listTrackingSiteSeenEvents()**](ConversionsApi.md#listTrackingSiteSeenEvents) | **GET** /v1/tracking-sites/{siteId}/seen-events | List unmapped events seen on a tracking site |
| [**listTrackingSites()**](ConversionsApi.md#listTrackingSites) | **GET** /v1/tracking-sites | List tracking sites |
| [**removeAdConversionAssociations()**](ConversionsApi.md#removeAdConversionAssociations) | **DELETE** /v1/ads/conversions/destinations/{destinationId}/associations | Remove associated campaigns |
| [**removeConversionAssociations()**](ConversionsApi.md#removeConversionAssociations) | **DELETE** /v1/accounts/{accountId}/conversion-destinations/{destinationId}/associations | Remove associated campaigns |
| [**removeCustomConversionGoal()**](ConversionsApi.md#removeCustomConversionGoal) | **DELETE** /v1/ads/conversions/custom-goals/{goalId} | Remove a custom conversion goal |
| [**restateEvent()**](ConversionsApi.md#restateEvent) | **PATCH** /v1/events/{eventId} | Change a stored event&#39;s value |
| [**retractEvent()**](ConversionsApi.md#retractEvent) | **DELETE** /v1/events/{eventId} | Retract a stored event |
| [**retryTrackingSiteInstall()**](ConversionsApi.md#retryTrackingSiteInstall) | **POST** /v1/tracking-sites/{siteId}/retry-install | Retry a tracking site&#39;s tag install |
| [**rotateTrackingSiteKey()**](ConversionsApi.md#rotateTrackingSiteKey) | **POST** /v1/tracking-sites/{siteId}/rotate-key | Rotate a tracking site&#39;s key |
| [**sendConversions()**](ConversionsApi.md#sendConversions) | **POST** /v1/ads/conversions | Send conversion events to one destination (legacy) |
| [**sendEvents()**](ConversionsApi.md#sendEvents) | **POST** /v1/events | Send events to every destination |
| [**sendTrackingSiteInstallEmail()**](ConversionsApi.md#sendTrackingSiteInstallEmail) | **POST** /v1/tracking-sites/{siteId}/install-email | Email a tracking site&#39;s install line |
| [**testCustomEndpoint()**](ConversionsApi.md#testCustomEndpoint) | **POST** /v1/accounts/{accountId}/custom-endpoint/test | Send a test event to a custom endpoint |
| [**updateAdConversionDestination()**](ConversionsApi.md#updateAdConversionDestination) | **PATCH** /v1/ads/conversions/destinations/{destinationId} | Update a conversion destination |
| [**updateAdConversionGoals()**](ConversionsApi.md#updateAdConversionGoals) | **PATCH** /v1/ads/conversions/goals | Update account conversion goals |
| [**updateConversionAction()**](ConversionsApi.md#updateConversionAction) | **PATCH** /v1/ads/conversions/actions/{actionId} | Update a conversion action&#39;s settings |
| [**updateConversionDestination()**](ConversionsApi.md#updateConversionDestination) | **PATCH** /v1/accounts/{accountId}/conversion-destinations/{destinationId} | Update a conversion destination |
| [**updateCustomConversionGoal()**](ConversionsApi.md#updateCustomConversionGoal) | **PATCH** /v1/ads/conversions/custom-goals/{goalId} | Update a custom conversion goal |
| [**updateForwardingRule()**](ConversionsApi.md#updateForwardingRule) | **PATCH** /v1/events/forwarding-rules/{ruleId} | Update a forwarding rule |
| [**updateTrackingSite()**](ConversionsApi.md#updateTrackingSite) | **PATCH** /v1/tracking-sites/{siteId} | Update a tracking site |


## `addAdConversionAssociations()`

```php
addAdConversionAssociations($destination_id, $add_ad_conversion_associations_request): \Zernio\Model\AddAdConversionAssociations200Response
```

Associate campaigns

Links campaigns to a LinkedIn conversion rule so they track it, reporting which links succeeded or failed.  Returns a per-campaign success/failure result so callers can retry only the rows that failed (e.g. wrong campaign type for the rule's objective).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$destination_id = 'destination_id_example'; // string
$add_ad_conversion_associations_request = new \Zernio\Model\AddAdConversionAssociationsRequest(); // \Zernio\Model\AddAdConversionAssociationsRequest

try {
    $result = $apiInstance->addAdConversionAssociations($destination_id, $add_ad_conversion_associations_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->addAdConversionAssociations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **destination_id** | **string**|  | |
| **add_ad_conversion_associations_request** | [**\Zernio\Model\AddAdConversionAssociationsRequest**](../Model/AddAdConversionAssociationsRequest.md)|  | |

### Return type

[**\Zernio\Model\AddAdConversionAssociations200Response**](../Model/AddAdConversionAssociations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `addConversionAssociations()`

```php
addConversionAssociations($account_id, $destination_id, $add_conversion_associations_request): \Zernio\Model\AddAdConversionAssociations200Response
```

Associate campaigns

The first path of `POST /v1/ads/conversions/destinations/{destinationId}/associations` (`addAdConversionAssociations`), which does the same with `accountId` as a parameter. It keeps working.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$destination_id = 'destination_id_example'; // string
$add_conversion_associations_request = new \Zernio\Model\AddConversionAssociationsRequest(); // \Zernio\Model\AddConversionAssociationsRequest

try {
    $result = $apiInstance->addConversionAssociations($account_id, $destination_id, $add_conversion_associations_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->addConversionAssociations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **destination_id** | **string**|  | |
| **add_conversion_associations_request** | [**\Zernio\Model\AddConversionAssociationsRequest**](../Model/AddConversionAssociationsRequest.md)|  | |

### Return type

[**\Zernio\Model\AddAdConversionAssociations200Response**](../Model/AddAdConversionAssociations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `adjustConversions()`

```php
adjustConversions($adjust_conversions_request): \Zernio\Model\AdjustConversions200Response
```

Adjust uploaded conversions

Retracts, restates the value of, or enhances conversions you already sent to Google Ads, Impact or a Microsoft Ads offline conversion goal, for refunds or late customer data. To change Zernio's stored event too, and every platform at once, use `PATCH` or `DELETE /v1/events/{eventId}`.  It adjusts conversions previously uploaded via `POST /v1/ads/conversions`: retract them, restate their value, or enhance them with first-party data.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.  ### Google Ads, Impact and Microsoft Ads only  Google handles adjustments through the classic Google Ads API (`ConversionAdjustmentUploadService`). The Data Manager `ingestEvents` path used for sending conversions is ingest-only.  On Impact, the partner's commission follows the refund:  - `RETRACTION` reverses the action and `RESTATEMENT` sets its sale amount. Impact has no `ENHANCEMENT`. - The action is found by the `destinationId` event type and `orderId`: the `platformData.order_id` the conversion was sent with, or its `eventId` when it had none. - Impact applies changes asynchronously and refuses them on its side past the action's locking date.  On Microsoft Ads (`ApplyOfflineConversionAdjustments`), only offline conversion goals take changes; a UET tag refuses them:  - `RETRACTION` retracts the conversion and `RESTATEMENT` sets its new value. Microsoft has no `ENHANCEMENT`. - Microsoft has no order id: send `msclkid` and `conversionTime`, the click id and time the conversion was sent with.  Other platforms have no equivalent, so this endpoint returns `405` for them.  ### Adjustment types  - `RETRACTION`: remove the conversion entirely (refund, chargeback, cancelled order, churn). - `RESTATEMENT`: change the conversion's value (upgrade / downgrade / partial refund). Send the corrected **total** value in `restatementValue` (not a delta). - `ENHANCEMENT`: attach first-party identifiers (hashed email / phone) to an existing conversion (enhanced conversions applied after the fact).  ### Identifying the original conversion  Per adjustment, send one of:  - `orderId`: the transaction ID you sent as `eventId` on the original conversion. Recommended, and **required** for `ENHANCEMENT`. - `gclid` + `conversionTime`: the click ID and the original conversion's time (unix seconds). Not available for `ENHANCEMENT`. - `msclkid` + `conversionTime`: the only key on Microsoft Ads.  ### Other fields  - `destinationId` is the same value you send to `POST /v1/ads/conversions`: the conversion action resource name on Google, e.g. `customers/1234567890/conversionActions/987654321`, `<program id>:<event type id>` on Impact, and `accounts/{adAccountId}/conversionGoals/{goalId}` on Microsoft Ads. - PII in `user` is hashed with SHA-256 server-side (Gmail-specific normalization included). Send plaintext. - Times are unix seconds; we convert to Google's required `yyyy-MM-dd HH:mm:ss+00:00` format.  ### Limits  Up to 2000 adjustments per request. Partial failure is supported (inspect `adjustmentsFailed` / `failures[]`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$adjust_conversions_request = new \Zernio\Model\AdjustConversionsRequest(); // \Zernio\Model\AdjustConversionsRequest

try {
    $result = $apiInstance->adjustConversions($adjust_conversions_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->adjustConversions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **adjust_conversions_request** | [**\Zernio\Model\AdjustConversionsRequest**](../Model/AdjustConversionsRequest.md)|  | |

### Return type

[**\Zernio\Model\AdjustConversions200Response**](../Model/AdjustConversions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `checkTrackingSiteHostname()`

```php
checkTrackingSiteHostname($site_id): \Zernio\Model\CreateTrackingSite201Response
```

Check a tracking site's custom subdomain now

Runs the hourly check of the site's `customHostname` at once, so a DNS record just added shows without the wait. When the hostname is pending and its record is now in place, it becomes `active`. Otherwise the site is returned as it is.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string

try {
    $result = $apiInstance->checkTrackingSiteHostname($site_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->checkTrackingSiteHostname: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |

### Return type

[**\Zernio\Model\CreateTrackingSite201Response**](../Model/CreateTrackingSite201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `checkTrackingSiteProxy()`

```php
checkTrackingSiteProxy($site_id): \Zernio\Model\CreateTrackingSite201Response
```

Check a tracking site's own-domain path

Loads `https://<first domain><proxyPath>/z.js` from Zernio's servers and records whether your proxy serves the tag, signed, in `proxy.status`. Once `verified`, cookies come from your own domain and Safari keeps them; a connected Tag Manager container moves to the path. Also runs after `proxyPath` changes.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string

try {
    $result = $apiInstance->checkTrackingSiteProxy($site_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->checkTrackingSiteProxy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |

### Return type

[**\Zernio\Model\CreateTrackingSite201Response**](../Model/CreateTrackingSite201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `checkTrackingSiteTag()`

```php
checkTrackingSiteTag($site_id): \Zernio\Model\CheckTrackingSiteTag200Response
```

Check the tag on a tracking site's homepage

Loads `https://<first domain>/` from Zernio's servers and says whether the site's tag is on it, before any visit arrives.  The load stops after 8 seconds and reads the first 2 MB. Redirects are followed only within the site's domains. A site is loaded at most once every 10 seconds: a call within that window gets the last answer.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string

try {
    $result = $apiInstance->checkTrackingSiteTag($site_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->checkTrackingSiteTag: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |

### Return type

[**\Zernio\Model\CheckTrackingSiteTag200Response**](../Model/CheckTrackingSiteTag200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createAdConversionDestination()`

```php
createAdConversionDestination($create_ad_conversion_destination_request): \Zernio\Model\CreateAdConversionDestination201Response
```

Create a conversion destination

Creates a new place to send conversion events: a Google Ads conversion action or a LinkedIn conversion rule.  Supported for LinkedIn (conversion rule) and Google Ads (conversion action). It returns 405 for:  - Meta and OpenAI Ads: their pixels are created via their own tracking-tags flow instead (`POST /v1/accounts/{accountId}/tracking-tags`) - Reddit: create Reddit pixels in Reddit Ads Manager  ### LinkedIn  Creation is NOT idempotent. A retry creates a second destination. Deduplicate before retrying.  The rule is created with `conversionMethod=CONVERSIONS_API` and (by default) auto-associated with all of the ad account's campaigns via `autoAssociationType=ALL_CAMPAIGNS`. Pass `autoAssociationType: NONE` to opt out and manage associations explicitly via the associations endpoints below.  365-day attribution windows are only valid for these rule types; the API rejects other combinations locally:  - `SUBMIT_APPLICATION` - `PURCHASE` - `ADD_TO_CART` - `QUALIFIED_LEAD` - `LEAD`  ### Google Ads  Calling with a name that already exists reuses the existing conversion action transparently (the response is identical to a fresh create).  Calling with the same name but a different category, or a name already used by a website (`WEBPAGE`) action, returns a typed `IDEMPOTENCY_CONFLICT` (409) rather than silently returning the mismatched action.  The conversion action is created with `type=UPLOAD_CLICKS` (required for API-uploaded offline conversions, immutable after creation).  The `type` field carries the Google `ConversionActionCategory` enum value, e.g. `PURCHASE`, `SUBSCRIBE_PAID`, `SIGNUP`, `IMPORTED_LEAD`, `BOOK_APPOINTMENT`. Unified standard event names (e.g. `Purchase`, `Subscribe`, `CompleteRegistration`, `Lead`, `Schedule`) are resolved to their Google category equivalents automatically.  The action defaults to secondary (non-primary) to avoid immediately steering Smart Bidding; pass `primaryForGoal: true` to opt in.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_ad_conversion_destination_request = new \Zernio\Model\CreateAdConversionDestinationRequest(); // \Zernio\Model\CreateAdConversionDestinationRequest

try {
    $result = $apiInstance->createAdConversionDestination($create_ad_conversion_destination_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->createAdConversionDestination: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_ad_conversion_destination_request** | [**\Zernio\Model\CreateAdConversionDestinationRequest**](../Model/CreateAdConversionDestinationRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateAdConversionDestination201Response**](../Model/CreateAdConversionDestination201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createAdCustomConversion()`

```php
createAdCustomConversion($create_ad_custom_conversion_request): \Zernio\Model\CustomConversionResult
```

Create custom conversion

Creates a Meta custom conversion for ads to optimise toward, reusing an existing one with the same name and pixel.  It provisions the Meta custom conversion an ads flow optimises toward, and hands back the `customConversionId` for `promotedObject.customConversionId` on POST /v1/ads/create. This removes the manual \"create it in Ads Manager first\" step.  ### Reuse is ours, not Meta's  Meta's create is not idempotent, so a retried request would otherwise mint a duplicate carrying none of the original's optimisation history.  A non-archived conversion with the same `name` on the same `pixelId` is returned instead of created, with `reused: true` and a 200 rather than a 201.  ### Rule  `rule` is forwarded verbatim in Meta's own grammar (e.g. `{\"url\": {\"i_contains\": \"thank-you\"}}`). Meta validates it and rejects a malformed one with \"A conversion rule is required at creation time\".

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_ad_custom_conversion_request = new \Zernio\Model\CreateAdCustomConversionRequest(); // \Zernio\Model\CreateAdCustomConversionRequest

try {
    $result = $apiInstance->createAdCustomConversion($create_ad_custom_conversion_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->createAdCustomConversion: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_ad_custom_conversion_request** | [**\Zernio\Model\CreateAdCustomConversionRequest**](../Model/CreateAdCustomConversionRequest.md)|  | |

### Return type

[**\Zernio\Model\CustomConversionResult**](../Model/CustomConversionResult.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createConversionAction()`

```php
createConversionAction($create_conversion_action_request): \Zernio\Model\CreateConversionAction201Response
```

Create conversion action

Creates a Google Ads conversion action: a website one counted by a tag on your site, or one counted from the conversions you send to Zernio.  - `type: WEBPAGE` creates a website action and returns it with the tag snippets to install, read back after creation since Google never returns them on the create response itself. - `type: UPLOAD_CLICKS` creates an action for the conversions sent with `POST /v1/events`, the same action `POST /v1/ads/conversions/destinations` creates. It is secondary unless `primaryForGoal: true`.  The category defaults to `DEFAULT`. A name already used by another action returns Google's error.  Clears the cached list that `GET` on this resource would otherwise keep serving. Google-only; other platforms return `501`.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_conversion_action_request = new \Zernio\Model\CreateConversionActionRequest(); // \Zernio\Model\CreateConversionActionRequest

try {
    $result = $apiInstance->createConversionAction($create_conversion_action_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->createConversionAction: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_conversion_action_request** | [**\Zernio\Model\CreateConversionActionRequest**](../Model/CreateConversionActionRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateConversionAction201Response**](../Model/CreateConversionAction201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createConversionDestination()`

```php
createConversionDestination($account_id, $create_conversion_destination_request): \Zernio\Model\CreateAdConversionDestination201Response
```

Create a conversion destination

The first path of `POST /v1/ads/conversions/destinations` (`createAdConversionDestination`), which does the same with `accountId` as a parameter. It keeps working.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | SocialAccount ID (linkedinads or googleads).
$create_conversion_destination_request = new \Zernio\Model\CreateConversionDestinationRequest(); // \Zernio\Model\CreateConversionDestinationRequest

try {
    $result = $apiInstance->createConversionDestination($account_id, $create_conversion_destination_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->createConversionDestination: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| SocialAccount ID (linkedinads or googleads). | |
| **create_conversion_destination_request** | [**\Zernio\Model\CreateConversionDestinationRequest**](../Model/CreateConversionDestinationRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateAdConversionDestination201Response**](../Model/CreateAdConversionDestination201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createCustomConversionGoal()`

```php
createCustomConversionGoal($create_custom_conversion_goal_request): \Zernio\Model\CreateSharedBudget201ResponseBudget
```

Create a custom conversion goal

Creates a Google Ads custom conversion goal from a set of conversion actions, so a campaign can bid on just those.  Creates a custom conversion goal from conversion action ids. Point a campaign at it with `PATCH /v1/ads/campaigns/{campaignId}/conversion-goals`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_custom_conversion_goal_request = new \Zernio\Model\CreateCustomConversionGoalRequest(); // \Zernio\Model\CreateCustomConversionGoalRequest

try {
    $result = $apiInstance->createCustomConversionGoal($create_custom_conversion_goal_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->createCustomConversionGoal: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_custom_conversion_goal_request** | [**\Zernio\Model\CreateCustomConversionGoalRequest**](../Model/CreateCustomConversionGoalRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateSharedBudget201ResponseBudget**](../Model/CreateSharedBudget201ResponseBudget.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createEventDestination()`

```php
createEventDestination($create_event_destination_request): \Zernio\Model\CreateEventDestination201Response
```

Add an event destination

The first name of `POST /v1/events/forwarding-rules`, which saves the same rule. It keeps working and answers under `destination`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_event_destination_request = new \Zernio\Model\CreateEventDestinationRequest(); // \Zernio\Model\CreateEventDestinationRequest

try {
    $result = $apiInstance->createEventDestination($create_event_destination_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->createEventDestination: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_event_destination_request** | [**\Zernio\Model\CreateEventDestinationRequest**](../Model/CreateEventDestinationRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateEventDestination201Response**](../Model/CreateEventDestination201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createFacebookDataset()`

```php
createFacebookDataset($create_facebook_dataset_request): \Zernio\Model\CreateFacebookDataset200Response
```

Get the Page dataset for Messenger events

Returns the dataset of a connected Facebook Page (Meta creates it the first time, a Page has one). Messenger conversion events count only on this dataset: send them with `POST /v1/ads/conversions` using the Facebook Page `accountId`, this `datasetId` as `destinationId`, `actionSource` `business_messaging` and `messaging.channel` `messenger`.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.  The Page must be connected, or reconnected, so it grants the `page_events` permission. Without it the endpoint returns 422 asking the user to reconnect the Page.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_facebook_dataset_request = new \Zernio\Model\CreateFacebookDatasetRequest(); // \Zernio\Model\CreateFacebookDatasetRequest

try {
    $result = $apiInstance->createFacebookDataset($create_facebook_dataset_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->createFacebookDataset: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_facebook_dataset_request** | [**\Zernio\Model\CreateFacebookDatasetRequest**](../Model/CreateFacebookDatasetRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateFacebookDataset200Response**](../Model/CreateFacebookDataset200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createForwardingRule()`

```php
createForwardingRule($create_forwarding_rule_request): \Zernio\Model\CreateForwardingRule201Response
```

Add a forwarding rule

Saves where a profile's events go: every event sent to `POST /v1/events` for that profile is then forwarded to this destination.  Pick `destinationId` from `GET /v1/ads/conversions/destinations`. Set `eventNames` to forward only those events, such as only `Purchase`; leave it out to forward every event.  - `eventNameMap` renames events for this destination (send your `Lead` as its `Purchase`). - `valueOverride` changes the value it gets (a fixed amount or a percent of the event's value). - `valueCondition` forwards only events above, below or equal to a value. - `eventValues` sets the value of each event name (a `Lead` worth 20 EUR, a `QualifiedLead` worth 150 EUR) and wins over `valueOverride` for the names it lists. - `agentPolicy` decides what happens to conversions an AI agent made itself: sent as usual, renamed, sent alone, or left out.  Each applies to this rule only: the event is stored, and sent to other rules, as received.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_forwarding_rule_request = new \Zernio\Model\CreateForwardingRuleRequest(); // \Zernio\Model\CreateForwardingRuleRequest

try {
    $result = $apiInstance->createForwardingRule($create_forwarding_rule_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->createForwardingRule: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_forwarding_rule_request** | [**\Zernio\Model\CreateForwardingRuleRequest**](../Model/CreateForwardingRuleRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateForwardingRule201Response**](../Model/CreateForwardingRule201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTrackingSite()`

```php
createTrackingSite($idempotency_key, $create_tracking_site_request): \Zernio\Model\CreateTrackingSite201Response
```

Turn on server-side tracking for a website

Creates a tracking site. With `storeAccountId`, Zernio installs its tag on the connected Shopify, WordPress, Wix or Webflow site. A WordPress site needs no WooCommerce.  With only `url`, paste the returned `install.snippet` into the site. Adding a `url` the profile already tracks returns that site and its snippet instead of creating a second one.  Without `adAccounts`, the ad accounts you picked for each connection get a forwarding rule, so website conversions reach them at once. With `adAccounts`, the site sends its conversions to those ad accounts only:  - Each one is checked before the site is created, so a refused one creates nothing. - The site's `destinationsMode` is `manual`, so no other ad account is linked to it. - A destination the profile already sends to keeps its rule and filters, and the new site joins it. - Adding a `url` the profile already tracks links the ad accounts to that site.  `checks` shows each step; `setup.status` turns `ready` when all have passed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | A unique key per site you create, such as a UUID. A retry with the same key and body returns the same site.
$create_tracking_site_request = {"profileId":"64f0c2a1b2c3d4e5f6a7b8c9","url":"https://brand.com","adAccounts":[{"accountId":"64f0c2a1b2c3d4e5f6a7b8d0","adAccountId":"act_1234567890","destinationId":"1122334455667788"}]}; // \Zernio\Model\CreateTrackingSiteRequest

try {
    $result = $apiInstance->createTrackingSite($idempotency_key, $create_tracking_site_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->createTrackingSite: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| A unique key per site you create, such as a UUID. A retry with the same key and body returns the same site. | |
| **create_tracking_site_request** | [**\Zernio\Model\CreateTrackingSiteRequest**](../Model/CreateTrackingSiteRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateTrackingSite201Response**](../Model/CreateTrackingSite201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteAdConversionDestination()`

```php
deleteAdConversionDestination($account_id, $destination_id, $ad_account_id)
```

Delete a conversion destination

Disables a LinkedIn conversion rule, which is how LinkedIn deletes it; the rule can still be read afterwards.  LinkedIn-only today. LinkedIn does not expose hard-delete on conversion rules; what their UI calls \"delete\" is the same `enabled: false` flip we apply here. The rule remains fetchable via GET with `status: 'inactive'`; the unified discovery endpoint hides it by default.  `adAccountId` may be passed as a query parameter (recommended) or as a JSON body field for clients that can send DELETE bodies.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The connected ads account (SocialAccount ID).
$destination_id = 'destination_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string | Required as query OR in JSON body.

try {
    $apiInstance->deleteAdConversionDestination($account_id, $destination_id, $ad_account_id);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->deleteAdConversionDestination: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The connected ads account (SocialAccount ID). | |
| **destination_id** | **string**|  | |
| **ad_account_id** | **string**| Required as query OR in JSON body. | [optional] |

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

## `deleteConversionDestination()`

```php
deleteConversionDestination($account_id, $destination_id, $ad_account_id)
```

Delete a conversion destination

The first path of `DELETE /v1/ads/conversions/destinations/{destinationId}` (`deleteAdConversionDestination`), which does the same with `accountId` as a parameter. It keeps working.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$destination_id = 'destination_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string | Required as query OR in JSON body.

try {
    $apiInstance->deleteConversionDestination($account_id, $destination_id, $ad_account_id);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->deleteConversionDestination: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **destination_id** | **string**|  | |
| **ad_account_id** | **string**| Required as query OR in JSON body. | [optional] |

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

## `deleteEventDestination()`

```php
deleteEventDestination($destination_id): \Zernio\Model\DeleteSmsSenderId200Response
```

Remove an event destination

The first name of `DELETE /v1/events/forwarding-rules/{ruleId}`. `destinationId` here is the rule `id`, not the platform destination.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$destination_id = 'destination_id_example'; // string

try {
    $result = $apiInstance->deleteEventDestination($destination_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->deleteEventDestination: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **destination_id** | **string**|  | |

### Return type

[**\Zernio\Model\DeleteSmsSenderId200Response**](../Model/DeleteSmsSenderId200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteForwardingRule()`

```php
deleteForwardingRule($rule_id): \Zernio\Model\DeleteSmsSenderId200Response
```

Remove a forwarding rule

Stops forwarding events to this rule's destination. Events already sent are not affected.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$rule_id = 'rule_id_example'; // string | The rule `id`.

try {
    $result = $apiInstance->deleteForwardingRule($rule_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->deleteForwardingRule: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **rule_id** | **string**| The rule &#x60;id&#x60;. | |

### Return type

[**\Zernio\Model\DeleteSmsSenderId200Response**](../Model/DeleteSmsSenderId200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteTrackingSite()`

```php
deleteTrackingSite($site_id)
```

Delete a tracking site

Stops collecting at once, removes the tag from the connected store and releases the custom subdomain. Events already stored are kept.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string

try {
    $apiInstance->deleteTrackingSite($site_id);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->deleteTrackingSite: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |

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

## `getAdConversionDestination()`

```php
getAdConversionDestination($account_id, $destination_id, $ad_account_id): \Zernio\Model\GetAdConversionDestination200Response
```

Get a conversion destination

Shows one LinkedIn conversion rule with its full settings.  LinkedIn-only today. Returns the full destination record for one conversion rule. The `adAccountId` query parameter is required because LinkedIn rules are scoped to a sponsored ad account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The connected ads account (SocialAccount ID).
$destination_id = 'destination_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string | Numeric ID or full `urn:li:sponsoredAccount:{id}` URN.

try {
    $result = $apiInstance->getAdConversionDestination($account_id, $destination_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getAdConversionDestination: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The connected ads account (SocialAccount ID). | |
| **destination_id** | **string**|  | |
| **ad_account_id** | **string**| Numeric ID or full &#x60;urn:li:sponsoredAccount:{id}&#x60; URN. | |

### Return type

[**\Zernio\Model\GetAdConversionDestination200Response**](../Model/GetAdConversionDestination200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAdConversionMetrics()`

```php
getAdConversionMetrics($account_id, $destination_id, $ad_account_id, $start_date, $end_date, $granularity): \Zernio\Model\GetAdConversionMetrics200Response
```

Get attribution metrics

Shows the conversions an ad network credited to a destination over time, bucketed by date.  **LinkedIn** (a conversion rule): `externalWebsiteConversions`, `externalWebsitePostClickConversions`, `externalWebsitePostViewConversions`, `conversionValueInLocalCurrency`, `qualifiedLeads`, `costInLocalCurrency`.  **Google Ads** (a conversion action, `destinationId` as `customers/{customerId}/conversionActions/{id}` or the bare id; `adAccountId` is the customer id): `conversions`, `conversionsValue`, `allConversions`, `allConversionsValue`. Dates are in the Google Ads account's time zone, days with no conversions have no row, and month and year buckets are cut to the asked range.  Other platforms answer 405.  Date-range constraints on LinkedIn: - `granularity=DAILY` is retained for ~6 months only - `granularity=ALL` with a range > 6 months auto-rounds to month boundaries - `granularity=MONTHLY`/`YEARLY` retains 24 months  Throttle: LinkedIn caps adAnalytics at 45M metric values per 5-minute window across the calling token. Single-rule queries are well within that limit; surfaces as 429 if hit.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The connected ads account (SocialAccount ID).
$destination_id = 'destination_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string
$start_date = 'start_date_example'; // string
$end_date = 'end_date_example'; // string
$granularity = 'DAILY'; // string

try {
    $result = $apiInstance->getAdConversionMetrics($account_id, $destination_id, $ad_account_id, $start_date, $end_date, $granularity);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getAdConversionMetrics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The connected ads account (SocialAccount ID). | |
| **destination_id** | **string**|  | |
| **ad_account_id** | **string**|  | |
| **start_date** | **string**|  | |
| **end_date** | **string**|  | [optional] |
| **granularity** | **string**|  | [optional] [default to &#39;DAILY&#39;] |

### Return type

[**\Zernio\Model\GetAdConversionMetrics200Response**](../Model/GetAdConversionMetrics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getConversionDestination()`

```php
getConversionDestination($account_id, $destination_id, $ad_account_id): \Zernio\Model\GetAdConversionDestination200Response
```

Get a conversion destination

The first path of `GET /v1/ads/conversions/destinations/{destinationId}` (`getAdConversionDestination`), which does the same with `accountId` as a parameter. It keeps working.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$destination_id = 'destination_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string | Numeric ID or full `urn:li:sponsoredAccount:{id}` URN.

try {
    $result = $apiInstance->getConversionDestination($account_id, $destination_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getConversionDestination: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **destination_id** | **string**|  | |
| **ad_account_id** | **string**| Numeric ID or full &#x60;urn:li:sponsoredAccount:{id}&#x60; URN. | |

### Return type

[**\Zernio\Model\GetAdConversionDestination200Response**](../Model/GetAdConversionDestination200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getConversionMetrics()`

```php
getConversionMetrics($account_id, $destination_id, $ad_account_id, $start_date, $end_date, $granularity): \Zernio\Model\GetAdConversionMetrics200Response
```

Get attribution metrics

The first path of `GET /v1/ads/conversions/destinations/{destinationId}/metrics` (`getAdConversionMetrics`), which does the same with `accountId` as a parameter. It keeps working.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$destination_id = 'destination_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string
$start_date = 'start_date_example'; // string
$end_date = 'end_date_example'; // string
$granularity = 'DAILY'; // string

try {
    $result = $apiInstance->getConversionMetrics($account_id, $destination_id, $ad_account_id, $start_date, $end_date, $granularity);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getConversionMetrics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **destination_id** | **string**|  | |
| **ad_account_id** | **string**|  | |
| **start_date** | **string**|  | |
| **end_date** | **string**|  | [optional] |
| **granularity** | **string**|  | [optional] [default to &#39;DAILY&#39;] |

### Return type

[**\Zernio\Model\GetAdConversionMetrics200Response**](../Model/GetAdConversionMetrics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getConversionPaths()`

```php
getConversionPaths($from_date, $to_date, $profile_id, $limit): \Zernio\Model\GetConversionPaths200Response
```

List the touch paths that lead to conversions

The most frequent sequences of touches people made before a conversion (sale, lead or another counted event) whose time falls in the range: ad clicks, tagged visits, search, referrals and earlier lead forms, oldest first.  Only conversions with more than one touch have a path. Without `profileId` it covers every profile you can access.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive. At most 400 days after `fromDate`.
$profile_id = 'profile_id_example'; // string | The profile to read. Omit for every profile you can access.
$limit = 10; // int

try {
    $result = $apiInstance->getConversionPaths($from_date, $to_date, $profile_id, $limit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getConversionPaths: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from_date** | **\DateTime**|  | |
| **to_date** | **\DateTime**| Inclusive. At most 400 days after &#x60;fromDate&#x60;. | |
| **profile_id** | **string**| The profile to read. Omit for every profile you can access. | [optional] |
| **limit** | **int**|  | [optional] [default to 10] |

### Return type

[**\Zernio\Model\GetConversionPaths200Response**](../Model/GetConversionPaths200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getConversionsQuality()`

```php
getConversionsQuality($account_id, $destination_id): \Zernio\Model\GetConversionsQuality200Response
```

Get Event Match Quality

Shows how well your server-side conversion events match users, with event match quality and coverage for Meta or Pinterest.  Reads Meta Event Match Quality (EMQ) and pixel↔CAPI event coverage for a pixel/dataset, live from Meta's Dataset Quality API. Web events only (a Meta limitation). Other platforms return 405, except Pinterest.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.  Pinterest (`pinterestads`): `destinationId` is the numeric ad account id. Rows come from Pinterest's Event Quality Score for Conversions API web events over the last 14 days, one per event name, with each identifier's coverage in `matchKeys` and `eventCoveragePercentage` set to the tag/API `event_id` overlap. No `compositeScore`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | SocialAccount _id (a metaads or pinterestads account).
$destination_id = 'destination_id_example'; // string | Meta pixel/dataset ID, or the numeric Pinterest ad account id.

try {
    $result = $apiInstance->getConversionsQuality($account_id, $destination_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getConversionsQuality: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| SocialAccount _id (a metaads or pinterestads account). | |
| **destination_id** | **string**| Meta pixel/dataset ID, or the numeric Pinterest ad account id. | |

### Return type

[**\Zernio\Model\GetConversionsQuality200Response**](../Model/GetConversionsQuality200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getEvent()`

```php
getEvent($event_id, $profile_id): \Zernio\Model\GetEvent200Response
```

Get one stored event and its deliveries

Returns one stored event of a profile (the latest copy of it) and, for each destination it was forwarded to, the newest send: `sent`, `retrying` (failed for now and queued again), `failed` (final) or `dropped` (left out on purpose, `errorCode` says why).  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$event_id = 'event_id_example'; // string | The `eventId` the event was sent with.
$profile_id = 'profile_id_example'; // string | Profile the event belongs to.

try {
    $result = $apiInstance->getEvent($event_id, $profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getEvent: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **event_id** | **string**| The &#x60;eventId&#x60; the event was sent with. | |
| **profile_id** | **string**| Profile the event belongs to. | |

### Return type

[**\Zernio\Model\GetEvent200Response**](../Model/GetEvent200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getEventsAccuracy()`

```php
getEventsAccuracy($profile_id, $period): \Zernio\Model\GetEventsAccuracy200Response
```

Get delivery accuracy per destination

For each forwarding rule of a profile: what its destination received over a period, and how many of the profile's real sales reached it.  `deliveries` counts every event sent to the destination in the period, whatever its source, by the latest outcome of each. `accuracy` compares only sales: Shopify and WooCommerce orders and Stripe payments, as Elevar's Channel Accuracy does. Sales a rule leaves out by choice do not count against it.  Without `profileId` it covers every profile you can access.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | The profile to read. Omit to cover every profile you can access.
$period = '7d'; // string | The window, ending now: `today` (since 00:00 UTC), or the last 7, 30 or 90 days.

try {
    $result = $apiInstance->getEventsAccuracy($profile_id, $period);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getEventsAccuracy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| The profile to read. Omit to cover every profile you can access. | [optional] |
| **period** | **string**| The window, ending now: &#x60;today&#x60; (since 00:00 UTC), or the last 7, 30 or 90 days. | [optional] [default to &#39;7d&#39;] |

### Return type

[**\Zernio\Model\GetEventsAccuracy200Response**](../Model/GetEventsAccuracy200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getEventsOverview()`

```php
getEventsOverview($profile_id): \Zernio\Model\GetEventsOverview200Response
```

Get today's tracking overview

How a profile's conversion tracking is doing today (UTC day): events stored, how many reached the ad platforms, each forwarding rule's destination, each event source and, when the profile has a tracking site, the site's funnel.  Without `profileId` it covers every profile you can access, summed across them.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | The profile to read. Omit to cover every profile you can access, summed across them.

try {
    $result = $apiInstance->getEventsOverview($profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getEventsOverview: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| The profile to read. Omit to cover every profile you can access, summed across them. | [optional] |

### Return type

[**\Zernio\Model\GetEventsOverview200Response**](../Model/GetEventsOverview200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getEventsOverviewDaily()`

```php
getEventsOverviewDaily($profile_id, $period, $event_name, $sources, $platform): \Zernio\Model\GetEventsOverviewDaily200Response
```

Get daily tracking figures

The tracking figures of a period, day by day (UTC): events stored per event name, events sent to each ad platform and how many it accepted, the period's totals in the same shape as the overview's `today`, and how many website conversions each platform's browser pixel missed.  An event sent to a destination counts once, on the day of its first send, by its latest outcome. Without `profileId` it covers every profile you can access. `eventName`, `sources` and `platform` narrow every figure.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | The profile to read. Omit to cover every profile you can access, summed across them.
$period = '7d'; // string | The days to cover, each ending today (UTC): `today`, the last 7, 30 or 90 days.
$event_name = 'event_name_example'; // string | Only events of this name, such as `Purchase`.
$sources = 'sources_example'; // string | Comma-separated sources (`web`, `shopify`, `stripe`, `api`...). Only events from them.
$platform = 'platform_example'; // string | Only sends to this platform (`metaads`, `googleads`...), and only the events sent to it.

try {
    $result = $apiInstance->getEventsOverviewDaily($profile_id, $period, $event_name, $sources, $platform);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getEventsOverviewDaily: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| The profile to read. Omit to cover every profile you can access, summed across them. | [optional] |
| **period** | **string**| The days to cover, each ending today (UTC): &#x60;today&#x60;, the last 7, 30 or 90 days. | [optional] [default to &#39;7d&#39;] |
| **event_name** | **string**| Only events of this name, such as &#x60;Purchase&#x60;. | [optional] |
| **sources** | **string**| Comma-separated sources (&#x60;web&#x60;, &#x60;shopify&#x60;, &#x60;stripe&#x60;, &#x60;api&#x60;...). Only events from them. | [optional] |
| **platform** | **string**| Only sends to this platform (&#x60;metaads&#x60;, &#x60;googleads&#x60;...), and only the events sent to it. | [optional] |

### Return type

[**\Zernio\Model\GetEventsOverviewDaily200Response**](../Model/GetEventsOverviewDaily200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getLtvCohorts()`

```php
getLtvCohorts($from_month, $to_month, $profile_id): \Zernio\Model\GetLtvCohorts200Response
```

Get buyer cohorts by first purchase month and first channel

Buyers grouped by the month of their first purchase and the platform that first brought them, with their purchases added up over the year after (months 0, 1, 3, 6 and 12).  A buyer is a hashed email, else external id, else phone. The first channel is the first touch's platform, else the first purchase's own campaign, else `none`. Values stay in each purchase's currency, one row per currency.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from_month = 2026-01; // string
$to_month = 2026-11; // string
$profile_id = 'profile_id_example'; // string | The profile to read. Omit for every profile you can access.

try {
    $result = $apiInstance->getLtvCohorts($from_month, $to_month, $profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getLtvCohorts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from_month** | **string**|  | |
| **to_month** | **string**|  | |
| **profile_id** | **string**| The profile to read. Omit for every profile you can access. | [optional] |

### Return type

[**\Zernio\Model\GetLtvCohorts200Response**](../Model/GetLtvCohorts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getSurveyAnswers()`

```php
getSurveyAnswers($from_date, $to_date, $profile_id, $limit): \Zernio\Model\GetSurveyAnswers200Response
```

Get post-purchase survey answers

How buyers said they heard about the store, from the \"How did you hear about us?\" block on the Shopify thank-you page. Each answer comes with its orders and their revenue.  Every answer comes back by default. With `limit`, the most given answers up to `limit` come one by one in `answers` and any past them are added up in `other`.  Revenue is what the orders are worth now (refunds taken off), summed across currencies as sent. Without `profileId` it covers every profile you can access.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | First day an answer was given.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive. At most 400 days after `fromDate`.
$profile_id = 'profile_id_example'; // string | The profile to read. Omit for every profile you can access.
$limit = 56; // int | Name at most this many answers, most given first, and add up the rest in `other`. Omit for every answer.

try {
    $result = $apiInstance->getSurveyAnswers($from_date, $to_date, $profile_id, $limit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getSurveyAnswers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **from_date** | **\DateTime**| First day an answer was given. | |
| **to_date** | **\DateTime**| Inclusive. At most 400 days after &#x60;fromDate&#x60;. | |
| **profile_id** | **string**| The profile to read. Omit for every profile you can access. | [optional] |
| **limit** | **int**| Name at most this many answers, most given first, and add up the rest in &#x60;other&#x60;. Omit for every answer. | [optional] |

### Return type

[**\Zernio\Model\GetSurveyAnswers200Response**](../Model/GetSurveyAnswers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTrackingSite()`

```php
getTrackingSite($site_id): \Zernio\Model\CreateTrackingSite201Response
```

Get a tracking site

One site, with its snippet, its custom subdomain and the latest result of each setup check.  To wait for the tag, subscribe to the `tracking_site.ready` webhook. If you poll, read the site at most every 10 seconds and stop once `setup.status` is `ready` or `failed`: a pasted tag stays `pending` until the first visit.  A 429 carries `Retry-After` and `details.retryAfterSeconds`: wait that long before the next read.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string

try {
    $result = $apiInstance->getTrackingSite($site_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getTrackingSite: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |

### Return type

[**\Zernio\Model\CreateTrackingSite201Response**](../Model/CreateTrackingSite201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTrackingSiteDnsSetup()`

```php
getTrackingSiteDnsSetup($site_id): \Zernio\Model\GetTrackingSiteDnsSetup200Response
```

Get a one-click DNS setup link for a tracking site

Where the site's owner approves the `customHostname` DNS record at their DNS provider in one click (Domain Connect), instead of adding it by hand.  `supported` is false when the site has no `customHostname`, the hostname is already `active`, or the DNS provider does not offer Domain Connect for Zernio's record. Then add the record shown on the site by hand.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string

try {
    $result = $apiInstance->getTrackingSiteDnsSetup($site_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->getTrackingSiteDnsSetup: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetTrackingSiteDnsSetup200Response**](../Model/GetTrackingSiteDnsSetup200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `installTrackingSiteWithTagManager()`

```php
installTrackingSiteWithTagManager($site_id, $install_tracking_site_with_tag_manager_request): \Zernio\Model\CreateTrackingSite201Response
```

Install a tracking site's tag through Google Tag Manager

Moves a site whose line is pasted by hand onto a Google Tag Manager container, which then publishes the site's tag. The site keeps its `siteKey`, its forwarding rules and its settings.  `storeAccountId` is a Google Tag Manager connection on the site's profile. List the containers it can edit with `GET /v1/tracking-sites/tag-manager-containers`. The install runs in the background: read the site's `checks` for its result, and call `POST /v1/tracking-sites/{siteId}/retry-install` if it failed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string
$install_tracking_site_with_tag_manager_request = {"storeAccountId":"6650a1b2c3d4e5f6a7b8c9d0","tagManagerContainer":"accounts/6001234567/containers/198765432"}; // \Zernio\Model\InstallTrackingSiteWithTagManagerRequest

try {
    $result = $apiInstance->installTrackingSiteWithTagManager($site_id, $install_tracking_site_with_tag_manager_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->installTrackingSiteWithTagManager: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |
| **install_tracking_site_with_tag_manager_request** | [**\Zernio\Model\InstallTrackingSiteWithTagManagerRequest**](../Model/InstallTrackingSiteWithTagManagerRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateTrackingSite201Response**](../Model/CreateTrackingSite201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `linkTrackingSiteAdAccount()`

```php
linkTrackingSiteAdAccount($link_tracking_site_ad_account_request): \Zernio\Model\LinkTrackingSiteAdAccount201Response
```

Send a profile's conversions to an ad account

Creates a forwarding rule that sends the profile's conversions to one ad account: to `destinationId` when given, else its purchase destination, else a purchase destination Zernio creates for it (always created with `newDestination: true`).  Linking a destination already linked returns its rule with its filters set to the ones given. With `replaceRuleId` the new rule is written before that one is removed, so an account moving to another destination never stops receiving.  A new Meta rule that forwards the website also forwards its `PageView`s unless `webEventNames` says otherwise.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$link_tracking_site_ad_account_request = {"profileId":"6650a1b2c3d4e5f6a7b8c9d0","accountId":"6650a1b2c3d4e5f6a7b8c9d1","adAccountId":"act_1234567890"}; // \Zernio\Model\LinkTrackingSiteAdAccountRequest

try {
    $result = $apiInstance->linkTrackingSiteAdAccount($link_tracking_site_ad_account_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->linkTrackingSiteAdAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **link_tracking_site_ad_account_request** | [**\Zernio\Model\LinkTrackingSiteAdAccountRequest**](../Model/LinkTrackingSiteAdAccountRequest.md)|  | |

### Return type

[**\Zernio\Model\LinkTrackingSiteAdAccount201Response**](../Model/LinkTrackingSiteAdAccount201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdConversionAssociations()`

```php
listAdConversionAssociations($account_id, $destination_id, $ad_account_id): \Zernio\Model\ListAdConversionAssociations200Response
```

List associated campaigns

Lists the LinkedIn campaigns that track a conversion rule, so you can spot newer campaigns that still need linking.  LinkedIn-only today. Returns the campaigns currently associated with this conversion rule. Auto-association on rule creation runs once at create time; campaigns created after the rule still need explicit association.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The connected ads account (SocialAccount ID).
$destination_id = 'destination_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string

try {
    $result = $apiInstance->listAdConversionAssociations($account_id, $destination_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listAdConversionAssociations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The connected ads account (SocialAccount ID). | |
| **destination_id** | **string**|  | |
| **ad_account_id** | **string**|  | |

### Return type

[**\Zernio\Model\ListAdConversionAssociations200Response**](../Model/ListAdConversionAssociations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdConversionDestinations()`

```php
listAdConversionDestinations($account_id): \Zernio\Model\ListAdConversionDestinations200Response
```

List conversion destinations

Lists where an ad account can receive conversion events (pixels, conversion actions or rules), so you know where to send them.  Returns the list of pixels (Meta), conversion actions (Google), conversion rules (LinkedIn), pixels (OpenAI Ads, Reddit) or ad accounts (Pinterest) accessible to the connected ads account. Save the returned `id` as a destination with `POST /v1/events/forwarding-rules` (or pass it in `destinations` on `POST /v1/events`).  For Google and LinkedIn, each destination's `type` reflects the conversion type (PURCHASE, LEAD, SIGN_UP, etc.), and the event type is locked to the destination. For Meta, OpenAI Ads and Reddit, `type` is absent: pixels accept any event name per request.  For Reddit, the pixels of every ad account the connection reaches (only the scoped ones when the connection has an ad-account scope), each with the `adAccountId` that owns it. Reddit pixels are created in Reddit Ads Manager, not through Zernio.  For LinkedIn, destinations are returned across every sponsored ad account the connected token can access; the `adAccountId` field on each destination identifies the parent ad account and is required for subsequent CRUD calls (update, delete, associations, metrics).  For Campaign Manager 360, the Floodlight activities of every advertiser the connected profile reaches, each listed once with one advertiser of its Floodlight configuration as `adAccountId`. Each advertiser's `floodlightConfigurationId`, also for an advertiser with no activities Zernio can read, is in `GET /v2/tracking/destinations` with the connection as `accountId`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | SocialAccount ID (metaads, googleads, linkedinads, tiktokads, openaiads, pinterestads, or redditads).

try {
    $result = $apiInstance->listAdConversionDestinations($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listAdConversionDestinations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| SocialAccount ID (metaads, googleads, linkedinads, tiktokads, openaiads, pinterestads, or redditads). | |

### Return type

[**\Zernio\Model\ListAdConversionDestinations200Response**](../Model/ListAdConversionDestinations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdConversionGoals()`

```php
listAdConversionGoals($account_id, $ad_account_id, $customer_id): \Zernio\Model\ListAdConversionGoals200Response
```

List account conversion goals

Lists a Google Ads account's default conversion goals, which ones are used for bidding, and the conversion actions in each.  These are Google Ads account-default conversion goals (CustomerConversionGoal), one per category and origin. Each goal carries:  - `biddable`: whether the goal is used for bidding and reported in the Conversions column. - The conversion actions that belong to it, each flagged `primaryForGoal` (primary) or not (secondary).  ### Caching  Reads are cached for 10 minutes. When the shared Google quota is exhausted, the last successful result is served with `stale: true`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (Google Ads)
$ad_account_id = 'ad_account_id_example'; // string | Google customer id. Required when the connection has multiple customers.
$customer_id = 'customer_id_example'; // string | Alias of adAccountId

try {
    $result = $apiInstance->listAdConversionGoals($account_id, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listAdConversionGoals: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (Google Ads) | |
| **ad_account_id** | **string**| Google customer id. Required when the connection has multiple customers. | [optional] |
| **customer_id** | **string**| Alias of adAccountId | [optional] |

### Return type

[**\Zernio\Model\ListAdConversionGoals200Response**](../Model/ListAdConversionGoals200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAdCustomConversions()`

```php
listAdCustomConversions($account_id, $ad_account_id): \Zernio\Model\ListAdCustomConversions200Response
```

List custom conversions

Lists a Meta ad account's custom conversions, including archived ones.  The ad account's Meta custom conversions, including archived ones (`isArchived`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Meta ads SocialAccount id.
$ad_account_id = 'ad_account_id_example'; // string | Meta ad account id (act_<n>).

try {
    $result = $apiInstance->listAdCustomConversions($account_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listAdCustomConversions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Meta ads SocialAccount id. | |
| **ad_account_id** | **string**| Meta ad account id (act_&lt;n&gt;). | |

### Return type

[**\Zernio\Model\ListAdCustomConversions200Response**](../Model/ListAdCustomConversions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listConversionActions()`

```php
listConversionActions($account_id, $ad_account_id, $customer_id, $type): \Zernio\Model\ListConversionActions200Response
```

List conversion actions

Lists the conversion actions in a Google Ads account, with the website tag snippets to install where available.  Lists Google Ads conversion actions on the resolved customer, all types by default. Each action's `tagSnippets` (global site tag + event snippet) is included when Google has them for that action's type, e.g. `WEBPAGE`. Google-only; other platforms return `501`.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.  `adAccountId` (alias `customerId`) is optional: when omitted, it is resolved from the connection's accessible Google Ads customers, and the call fails with `400` when more than one is accessible (pass `adAccountId` to disambiguate).  The list itself is cached for the quota window (1 hour fresh, up to 7 days last-good; the cache key does not vary on `type`). The response carries `cachedAt` and `stale`, set when a quota-exhausted call falls back to the last-good copy instead of a live read.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | SocialAccount _id (must be a googleads account).
$ad_account_id = 'ad_account_id_example'; // string | Platform ad account ID (Google customer ID, digits only). Resolved automatically when the connection has exactly one accessible customer.
$customer_id = 'customer_id_example'; // string | Alias of adAccountId, kept for existing callers
$type = 'type_example'; // string | Filter by Google's ConversionActionType enum (e.g. WEBPAGE, UPLOAD_CLICKS).

try {
    $result = $apiInstance->listConversionActions($account_id, $ad_account_id, $customer_id, $type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listConversionActions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| SocialAccount _id (must be a googleads account). | |
| **ad_account_id** | **string**| Platform ad account ID (Google customer ID, digits only). Resolved automatically when the connection has exactly one accessible customer. | [optional] |
| **customer_id** | **string**| Alias of adAccountId, kept for existing callers | [optional] |
| **type** | **string**| Filter by Google&#39;s ConversionActionType enum (e.g. WEBPAGE, UPLOAD_CLICKS). | [optional] |

### Return type

[**\Zernio\Model\ListConversionActions200Response**](../Model/ListConversionActions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listConversionAssociations()`

```php
listConversionAssociations($account_id, $destination_id, $ad_account_id): \Zernio\Model\ListAdConversionAssociations200Response
```

List associated campaigns

The first path of `GET /v1/ads/conversions/destinations/{destinationId}/associations` (`listAdConversionAssociations`), which does the same with `accountId` as a parameter. It keeps working.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$destination_id = 'destination_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string

try {
    $result = $apiInstance->listConversionAssociations($account_id, $destination_id, $ad_account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listConversionAssociations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **destination_id** | **string**|  | |
| **ad_account_id** | **string**|  | |

### Return type

[**\Zernio\Model\ListAdConversionAssociations200Response**](../Model/ListAdConversionAssociations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listConversionDestinations()`

```php
listConversionDestinations($account_id): \Zernio\Model\ListConversionDestinations200Response
```

List conversion destinations

The first path of `GET /v1/ads/conversions/destinations` (`listAdConversionDestinations`), which does the same with `accountId` as a parameter. It keeps working.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | SocialAccount ID (metaads, googleads, linkedinads, tiktokads, openaiads, pinterestads, or redditads).

try {
    $result = $apiInstance->listConversionDestinations($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listConversionDestinations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| SocialAccount ID (metaads, googleads, linkedinads, tiktokads, openaiads, pinterestads, or redditads). | |

### Return type

[**\Zernio\Model\ListConversionDestinations200Response**](../Model/ListConversionDestinations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCustomConversionGoals()`

```php
listCustomConversionGoals($account_id, $ad_account_id, $customer_id): \Zernio\Model\ListCustomConversionGoals200Response
```

List custom conversion goals

Lists the custom conversion goals in a Google Ads account, each a named set of conversion actions a campaign can bid on.  Google Ads custom conversion goals (a named set of conversion actions a campaign can bid on). Removed goals are excluded. Cached like the other Google reads.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (Google Ads)
$ad_account_id = 'ad_account_id_example'; // string | Google customer id. Required when the connection has multiple customers.
$customer_id = 'customer_id_example'; // string | Alias of adAccountId

try {
    $result = $apiInstance->listCustomConversionGoals($account_id, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listCustomConversionGoals: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id (Google Ads) | |
| **ad_account_id** | **string**| Google customer id. Required when the connection has multiple customers. | [optional] |
| **customer_id** | **string**| Alias of adAccountId | [optional] |

### Return type

[**\Zernio\Model\ListCustomConversionGoals200Response**](../Model/ListCustomConversionGoals200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listEventDestinations()`

```php
listEventDestinations($profile_id): \Zernio\Model\ListEventDestinations200Response
```

List event destinations

The first name of `GET /v1/events/forwarding-rules`, which lists the same rules. It keeps working and answers under `destinations`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string

try {
    $result = $apiInstance->listEventDestinations($profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listEventDestinations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**|  | [optional] |

### Return type

[**\Zernio\Model\ListEventDestinations200Response**](../Model/ListEventDestinations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listEventNames()`

```php
listEventNames($profile_id): \Zernio\Model\ListEventNames200Response
```

List stored event names

The event names stored for a profile in the last 30 days, with how many events carry each, most used first. It includes custom names, such as a site's own events, so you can filter `GET /v1/events` by `eventName`.  Without `profileId` it covers every profile you can access. Retracted events are left out.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | The profile to read. Omit to cover every profile you can access.

try {
    $result = $apiInstance->listEventNames($profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listEventNames: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| The profile to read. Omit to cover every profile you can access. | [optional] |

### Return type

[**\Zernio\Model\ListEventNames200Response**](../Model/ListEventNames200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listEvents()`

```php
listEvents($profile_id, $limit, $from, $to, $event_name, $source, $platform, $delivery_status, $from_ad, $campaign_id, $cursor): \Zernio\Model\ListEvents200Response
```

List stored events

Lists the conversion events stored by `POST /v1/events`, newest first: for one profile, or for every profile you can access when `profileId` is omitted.  Personal data is never returned: `hasEmail`, `hasPhone` and `hasExternalId` only say whether the event carried that identifier. Events sent with `testCode` are not stored, so they never appear here.  Paginate with `cursor`: pass the `nextCursor` of the previous page until it comes back `null`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | The profile to list. Omit to cover every profile you can access.
$limit = 50; // int
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Only events at or after this time (ISO 8601, on the event time).
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Only events before this time (ISO 8601, on the event time).
$event_name = 'event_name_example'; // string | Only events with this name, such as `Purchase`.
$source = 'source_example'; // string | Only events from this source, such as `stripe` for the payments of a connected Stripe account.
$platform = 'platform_example'; // string | Only events sent to this ad platform, such as `metaads` or `googleads`.
$delivery_status = 'delivery_status_example'; // string | Only events whose latest send to a destination (of `platform`, when given) was accepted (`sent`) or was not (`failed`: failed or still retrying).
$from_ad = True; // bool | `true`: only events carrying an ad click or a campaign (a gclid, gbraid or wbraid, a `zrn`, or a matched campaign). `false`: only the others.
$campaign_id = 'campaign_id_example'; // string | Only events of this ad platform campaign id: matched to it, or behind a Google click of it.
$cursor = 'cursor_example'; // string | `nextCursor` from the previous page.

try {
    $result = $apiInstance->listEvents($profile_id, $limit, $from, $to, $event_name, $source, $platform, $delivery_status, $from_ad, $campaign_id, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listEvents: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| The profile to list. Omit to cover every profile you can access. | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **from** | **\DateTime**| Only events at or after this time (ISO 8601, on the event time). | [optional] |
| **to** | **\DateTime**| Only events before this time (ISO 8601, on the event time). | [optional] |
| **event_name** | **string**| Only events with this name, such as &#x60;Purchase&#x60;. | [optional] |
| **source** | **string**| Only events from this source, such as &#x60;stripe&#x60; for the payments of a connected Stripe account. | [optional] |
| **platform** | **string**| Only events sent to this ad platform, such as &#x60;metaads&#x60; or &#x60;googleads&#x60;. | [optional] |
| **delivery_status** | **string**| Only events whose latest send to a destination (of &#x60;platform&#x60;, when given) was accepted (&#x60;sent&#x60;) or was not (&#x60;failed&#x60;: failed or still retrying). | [optional] |
| **from_ad** | **bool**| &#x60;true&#x60;: only events carrying an ad click or a campaign (a gclid, gbraid or wbraid, a &#x60;zrn&#x60;, or a matched campaign). &#x60;false&#x60;: only the others. | [optional] |
| **campaign_id** | **string**| Only events of this ad platform campaign id: matched to it, or behind a Google click of it. | [optional] |
| **cursor** | **string**| &#x60;nextCursor&#x60; from the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListEvents200Response**](../Model/ListEvents200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listForwardingRules()`

```php
listForwardingRules($profile_id): \Zernio\Model\ListForwardingRules200Response
```

List forwarding rules

Lists the forwarding rules of one profile, or of every profile you can access. A rule sends a profile's events to one ad platform destination.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string

try {
    $result = $apiInstance->listForwardingRules($profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listForwardingRules: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**|  | [optional] |

### Return type

[**\Zernio\Model\ListForwardingRules200Response**](../Model/ListForwardingRules200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTagManagerContainers()`

```php
listTagManagerContainers($profile_id, $account_id): \Zernio\Model\ListTagManagerContainers200Response
```

List Google Tag Manager containers

The web containers a Google Tag Manager connection on the profile can edit, to choose where a site's tag goes (`tagManagerContainer` on `POST /v1/tracking-sites` or `POST /v1/tracking-sites/{siteId}/tag-manager`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string
$account_id = 'account_id_example'; // string | A Google Tag Manager account connected to the profile.

try {
    $result = $apiInstance->listTagManagerContainers($profile_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listTagManagerContainers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**|  | |
| **account_id** | **string**| A Google Tag Manager account connected to the profile. | |

### Return type

[**\Zernio\Model\ListTagManagerContainers200Response**](../Model/ListTagManagerContainers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTrackingSiteAdAccounts()`

```php
listTrackingSiteAdAccounts($profile_id): \Zernio\Model\ListTrackingSiteAdAccounts200Response
```

List a profile's ad accounts that can receive conversions

Every ad account on the profile's connected ad platforms that can receive conversions, with the destinations (pixels, conversion actions, event sets) it can send to and the forwarding rules that already link it.  Link one with `POST /v1/tracking-sites/ad-accounts/link`. An account whose destinations could not be read carries `error`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string

try {
    $result = $apiInstance->listTrackingSiteAdAccounts($profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listTrackingSiteAdAccounts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**|  | |

### Return type

[**\Zernio\Model\ListTrackingSiteAdAccounts200Response**](../Model/ListTrackingSiteAdAccounts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTrackingSiteAdClicks()`

```php
listTrackingSiteAdClicks($site_id): \Zernio\Model\ListTrackingSiteAdClicks200Response
```

List a tracking site's ad clicks by platform

Landings on the site from ad clicks in the last 7 days, by the platform the click id names (an ad platform such as `google` or `meta`, or an affiliate network such as `impact`), most first.  A landing whose URL carries click ids of two platforms counts for both. The call scans the week's page views: read it when you show a site, not in a poll.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string

try {
    $result = $apiInstance->listTrackingSiteAdClicks($site_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listTrackingSiteAdClicks: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |

### Return type

[**\Zernio\Model\ListTrackingSiteAdClicks200Response**](../Model/ListTrackingSiteAdClicks200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTrackingSiteRecentHits()`

```php
listTrackingSiteRecentHits($site_id): \Zernio\Model\ListTrackingSiteRecentHits200Response
```

List a tracking site's latest hits

The latest 50 hits the site sent in the last 30 minutes, newest first: a live view to confirm the tag works and which events and pixels fire.  It never returns the visitor, the URL's query, the IP address or the user agent.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string

try {
    $result = $apiInstance->listTrackingSiteRecentHits($site_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listTrackingSiteRecentHits: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |

### Return type

[**\Zernio\Model\ListTrackingSiteRecentHits200Response**](../Model/ListTrackingSiteRecentHits200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTrackingSiteSeenEvents()`

```php
listTrackingSiteSeenEvents($site_id): \Zernio\Model\ListTrackingSiteSeenEvents200Response
```

List unmapped events seen on a tracking site

Event names the site sent in the last 7 days that are not mapped to a conversion, such as dataLayer events a Tag Manager setup pushes: up to 100, most hits first, bots left out. Names already in the site's `customEvents` are left out.  Add one to `customEvents` with `PATCH /v1/tracking-sites/{siteId}` to record it, and with `conversion: true` to forward it. Only hits after that change count.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string

try {
    $result = $apiInstance->listTrackingSiteSeenEvents($site_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listTrackingSiteSeenEvents: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |

### Return type

[**\Zernio\Model\ListTrackingSiteSeenEvents200Response**](../Model/ListTrackingSiteSeenEvents200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTrackingSites()`

```php
listTrackingSites($profile_id, $tracking_status, $limit, $cursor): \Zernio\Model\ListTrackingSites200Response
```

List tracking sites

The websites whose visits and conversions Zernio collects, newest first. Pass `profileId` to list one profile's sites.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string
$tracking_status = 'tracking_status_example'; // string | Only the sites with this `trackingStatus`, for example `no_ad_account_linked` or `choose_ad_account` to find the sites that need action. A site Zernio has not evaluated yet matches none but `tag_not_installed`.
$limit = 50; // int
$cursor = 'cursor_example'; // string | `pagination.nextCursor` from the previous page.

try {
    $result = $apiInstance->listTrackingSites($profile_id, $tracking_status, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->listTrackingSites: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**|  | [optional] |
| **tracking_status** | **string**| Only the sites with this &#x60;trackingStatus&#x60;, for example &#x60;no_ad_account_linked&#x60; or &#x60;choose_ad_account&#x60; to find the sites that need action. A site Zernio has not evaluated yet matches none but &#x60;tag_not_installed&#x60;. | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **cursor** | **string**| &#x60;pagination.nextCursor&#x60; from the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListTrackingSites200Response**](../Model/ListTrackingSites200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeAdConversionAssociations()`

```php
removeAdConversionAssociations($account_id, $destination_id, $ad_account_id, $campaign_ids): \Zernio\Model\RemoveAdConversionAssociations200Response
```

Remove associated campaigns

Unlinks campaigns from a LinkedIn conversion rule so they stop tracking it.  Pass `adAccountId` and `campaignIds` as query parameters (`campaignIds` is comma-separated).  The route also accepts a JSON body with the same fields, for clients that prefer DELETE-with-body. The documented surface is query-only because some SDK code generators (e.g. Python) collapse query + body parameters with the same name into a single kwarg.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The connected ads account (SocialAccount ID).
$destination_id = 'destination_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string
$campaign_ids = 'campaign_ids_example'; // string | Comma-separated list of campaign IDs.

try {
    $result = $apiInstance->removeAdConversionAssociations($account_id, $destination_id, $ad_account_id, $campaign_ids);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->removeAdConversionAssociations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The connected ads account (SocialAccount ID). | |
| **destination_id** | **string**|  | |
| **ad_account_id** | **string**|  | |
| **campaign_ids** | **string**| Comma-separated list of campaign IDs. | |

### Return type

[**\Zernio\Model\RemoveAdConversionAssociations200Response**](../Model/RemoveAdConversionAssociations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeConversionAssociations()`

```php
removeConversionAssociations($account_id, $destination_id, $ad_account_id, $campaign_ids): \Zernio\Model\RemoveAdConversionAssociations200Response
```

Remove associated campaigns

The first path of `DELETE /v1/ads/conversions/destinations/{destinationId}/associations` (`removeAdConversionAssociations`), which does the same with `accountId` as a parameter. It keeps working.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$destination_id = 'destination_id_example'; // string
$ad_account_id = 'ad_account_id_example'; // string
$campaign_ids = 'campaign_ids_example'; // string | Comma-separated list of campaign IDs.

try {
    $result = $apiInstance->removeConversionAssociations($account_id, $destination_id, $ad_account_id, $campaign_ids);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->removeConversionAssociations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **destination_id** | **string**|  | |
| **ad_account_id** | **string**|  | |
| **campaign_ids** | **string**| Comma-separated list of campaign IDs. | |

### Return type

[**\Zernio\Model\RemoveAdConversionAssociations200Response**](../Model/RemoveAdConversionAssociations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeCustomConversionGoal()`

```php
removeCustomConversionGoal($goal_id, $account_id, $stage, $ad_account_id, $customer_id): \Zernio\Model\RemoveCustomConversionGoal200Response
```

Remove a custom conversion goal

Deletes a Google Ads custom conversion goal; switch any campaigns using it to another goal first.  Google refuses (400) while any campaign still uses it: switch those campaigns to another goal first.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$goal_id = 'goal_id_example'; // string | Google custom conversion goal id
$account_id = 'account_id_example'; // string | Zernio SocialAccount id (Google Ads)
$stage = True; // bool | Send true to store this write as a staged change instead of applying it. The response is `202` with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later.
$ad_account_id = 'ad_account_id_example'; // string | Google customer id. Required when the connection has multiple customers.
$customer_id = 'customer_id_example'; // string | Alias of adAccountId

try {
    $result = $apiInstance->removeCustomConversionGoal($goal_id, $account_id, $stage, $ad_account_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->removeCustomConversionGoal: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **goal_id** | **string**| Google custom conversion goal id | |
| **account_id** | **string**| Zernio SocialAccount id (Google Ads) | |
| **stage** | **bool**| Send true to store this write as a staged change instead of applying it. The response is &#x60;202&#x60; with the change, and POST /v1/ads/changes/{changeId}/confirm applies it later. | [optional] |
| **ad_account_id** | **string**| Google customer id. Required when the connection has multiple customers. | [optional] |
| **customer_id** | **string**| Alias of adAccountId | [optional] |

### Return type

[**\Zernio\Model\RemoveCustomConversionGoal200Response**](../Model/RemoveCustomConversionGoal200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `restateEvent()`

```php
restateEvent($event_id, $restate_event_request): \Zernio\Model\RestateEvent200Response
```

Change a stored event's value

Changes the value of an event you already sent, for a partial refund or an upgrade. Send the corrected total, not a difference.  Zernio stores a new version of the event, so campaign results count the new value at once. It then passes the change to each destination the event reached: Google Ads restates the conversion, and platforms without a correction API report `not_supported` and keep their count.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$event_id = 'event_id_example'; // string | The `eventId` the event was sent with.
$restate_event_request = new \Zernio\Model\RestateEventRequest(); // \Zernio\Model\RestateEventRequest

try {
    $result = $apiInstance->restateEvent($event_id, $restate_event_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->restateEvent: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **event_id** | **string**| The &#x60;eventId&#x60; the event was sent with. | |
| **restate_event_request** | [**\Zernio\Model\RestateEventRequest**](../Model/RestateEventRequest.md)|  | |

### Return type

[**\Zernio\Model\RestateEvent200Response**](../Model/RestateEvent200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `retractEvent()`

```php
retractEvent($event_id, $profile_id): \Zernio\Model\RetractEvent200Response
```

Retract a stored event

Retracts an event you already sent, for a refund, a cancelled order or a lost deal. It stops counting in campaign results and ad rules.  Each destination the event reached is told where the platform allows it: Google Ads retracts the conversion, and the other platforms report `not_supported` and keep their count. Sending the same `eventId` again stores it anew.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$event_id = 'event_id_example'; // string | The `eventId` the event was sent with.
$profile_id = 'profile_id_example'; // string | Profile the event belongs to.

try {
    $result = $apiInstance->retractEvent($event_id, $profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->retractEvent: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **event_id** | **string**| The &#x60;eventId&#x60; the event was sent with. | |
| **profile_id** | **string**| Profile the event belongs to. | |

### Return type

[**\Zernio\Model\RetractEvent200Response**](../Model/RetractEvent200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `retryTrackingSiteInstall()`

```php
retryTrackingSiteInstall($site_id): \Zernio\Model\CreateTrackingSite201Response
```

Retry a tracking site's tag install

Runs again the install of a store's or a Google Tag Manager container's tag when it failed, or when it has been pending for over 10 minutes without a result. A site whose install is fine or still running is returned as it is, so a repeated call is safe.  Sites whose line is pasted by hand have no install to retry (409).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string

try {
    $result = $apiInstance->retryTrackingSiteInstall($site_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->retryTrackingSiteInstall: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |

### Return type

[**\Zernio\Model\CreateTrackingSite201Response**](../Model/CreateTrackingSite201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `rotateTrackingSiteKey()`

```php
rotateTrackingSiteKey($site_id, $idempotency_key): \Zernio\Model\CreateTrackingSite201Response
```

Rotate a tracking site's key

Issues a new `siteKey`. The old key keeps working for 7 days, so update the snippet on your site within that time.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | A unique key per rotation, such as a UUID.

try {
    $result = $apiInstance->rotateTrackingSiteKey($site_id, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->rotateTrackingSiteKey: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |
| **idempotency_key** | **string**| A unique key per rotation, such as a UUID. | |

### Return type

[**\Zernio\Model\CreateTrackingSite201Response**](../Model/CreateTrackingSite201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendConversions()`

```php
sendConversions($send_conversions_request): \Zernio\Model\SendConversions200Response
```

Send conversion events to one destination (legacy)

Deprecated: use [`POST /v1/events`](https://docs.zernio.com/conversions/send-events) instead. It sends each event once to every saved destination or to the `destinations` you name, retries failures, stores the event and reports what each platform answered. [Move from the old Conversions API](https://docs.zernio.com/products/conversions-api/migrate-to-events) maps every field.  This endpoint keeps working for existing integrations. Every response carries `Deprecation: true` and a `Link` header (`rel=\"deprecation\"`) to that guide.  Sends conversion events, such as purchases or leads, from your server to one ad platform destination so it can attribute and optimize ads.  Relays one or more events to the target ad platform's native Conversions API. The platform is inferred from the provided `accountId`.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.  ### Supported platforms  - Meta (`metaads`) via Graph API - Google Ads (`googleads`) via Data Manager API `ingestEvents` - LinkedIn (`linkedinads`) via `/rest/conversionEvents` - TikTok (`tiktokads`) via the Offline Events API `/offline/batch/` (OFFLINE conversions only) - OpenAI Ads (`openaiads`) via its Conversions API (a separate host, `bzr.openai.com`) - Pinterest (`pinterestads`) via `POST /v5/ad_accounts/{id}/events` - Reddit (`redditads`) via the Reddit Conversions API (`POST /api/v3/pixels/{pixelId}/conversion_events`) - Microsoft Advertising (`microsoftads`) via offline conversion uploads (`ApplyOfflineConversions`) or the UET Conversions API (`POST https://capi.uet.microsoft.com/v1/{tagId}/events`) - X Ads (`xads`) via the X Conversion API (`POST /12/measurement/conversions/{pixelId}`) - Snapchat (`snapchatads`) via the Snapchat Conversions API (`POST https://tr.snapchat.com/v3/{pixelId}/events`) - Taboola (`taboolaads`) via its S2S postback (`GET https://trc.taboola.com/actions-handler/log/3/s2s-action`), one request per event - Outbrain (`outbrainads`) via its S2S pixel (`GET https://tr.outbrain.com/unifiedPixel`), one request per event - Criteo (`criteoads`) via its S2S website events endpoint (`POST https://widget.criteo.com/m/event`), one request per event - Spotify Ads (`spotifyads`) via the Spotify Conversions API (`POST https://capi.spotify.com/capi-direct/events/`), one request per event - Quora Ads (`quoraads`) via the Quora Conversion API (`POST https://api.quora.com/ads/v0/conversion`), one request per event - Nextdoor Ads (`nextdoorads`) via the Nextdoor Conversions API (`POST https://ads.nextdoor.com/v2/api/conversions/track`), one request per event - AdRoll (`adrollads`) via the AdRoll Conversions and Events API (`POST https://srv.adroll.com/api`), one request per event - Klaviyo (`klaviyo`) via the Events API (`POST https://a.klaviyo.com/api/events`) - Attentive (`attentive`) via the eCommerce and Custom Events APIs - Impact (`impact`) via the Conversions API (`POST /Advertisers/{AccountSID}/Conversions`) - Awin (`awin`) via the Conversion API (`POST /s2s/advertiser/{advertiserId}/orders`) - Campaign Manager 360 (`campaignmanager360`) via the Data Manager API `ingestEvents`, to a Floodlight activity - The Trade Desk (`tradedeskads`) via the Real-Time Conversions API (`POST https://insight.adsrvr.org/track/realtimeconversion`) - Amazon Ads (`amazonads`) via the Amazon Ads Conversions API (`POST /adsApi/v1/create/events`) - HubSpot (`hubspot`): the contact is found by email (created when new) and the conversion is logged as a note on it - Salesforce (`salesforce`): the Lead or Contact is found by email (a Lead is created when new) and the conversion is logged as a completed Task on it - Mailchimp (`mailchimp`): the email is added to the audience as a transactional contact (an existing member keeps its status), tagged with the event name, and the conversion is recorded as a contact event - Custom endpoint (`customendpoint`): your own https URL gets a signed JSON batch (Standard Webhooks signature) with identifiers SHA-256 hashed, connected with `POST /v1/connect/custom-endpoint/credentials`  ### `destinationId` per platform  - Meta: pixel (dataset) ID, e.g. `123456789012345` - Google: conversion action resource name, e.g. `customers/1234567890/conversionActions/987654321` - LinkedIn: conversion rule ID or URN, e.g. `104012` or `urn:lla:llaPartnerConversion:104012` - TikTok: Offline Event Set ID, e.g. `7057103914977558530`. An Offline Event Set has no test mode, so an event with `testCode` is not sent (code `TEST_MODE_UNSUPPORTED`). - OpenAI Ads: pixel wire id (numeric `pixel_id`, distinct from the internal pixel id), as returned by `GET /v1/ads/conversions/destinations` - Pinterest: numeric ad account id, e.g. `549755885175` (Pinterest attributes to the ad account, not to a tag) - Reddit: pixel id, e.g. `a2_abc123`, as returned by `GET /v1/ads/conversions/destinations` (any other shape returns 400) - Microsoft Advertising offline conversion goal, e.g. `accounts/123456789/conversionGoals/987654`. Each event needs `clickIds.msclkid`, an `email` or a `phone`; the goal decides the event type. - Microsoft Advertising UET tag, e.g. `accounts/123456789/uetTags/26012345`. Each event needs `clickIds.msclkid`, an `email` or a `phone`. `eventName` is the event action its goals match (a `PageView` with `sourceUrl` is a page load) and `eventId` dedups with the browser tag. - Microsoft has no test mode: with `testCode`, UET events are sent with ad storage denied, which Microsoft excludes from conversion attribution and retargeting. - X Ads: X Pixel event id, e.g. `tw-rbhhj-rcfms`. Each event needs `clickIds.twclid`, an `email`, a `phone`, or `ipAddress` plus `userAgent`; the event decides the type and `eventId` is sent as `conversion_id`. - Snapchat: the connection's Snap Pixel ID, e.g. `1a2b3c4d-5e6f-4a8b-9c0d-1e2f3a4b5c6d`. Each event needs an `email`, a `phone`, or `ipAddress` plus `userAgent`; website events also need `sourceUrl`. With `testCode`, events go to Snap's validate endpoint and are not recorded. - Taboola: the connection's numeric Taboola Account ID, e.g. `1234567`. Each event needs `clickIds.tblci`. `eventName` is sent as is and must equal the Event Name of a conversion rule in Realize (case-sensitive). Taboola has no test mode, so an event with `testCode` is not sent (code `TEST_MODE_UNSUPPORTED`). - Outbrain: the connection's Outbrain marketer id, e.g. `00f4b02153ee75f3c9dc4fc128ab0419ab`. Each event needs `clickIds.ob_click_id`. `eventName` is sent as is and must equal the name of an Event-Based Conversion in Amplify (case-sensitive). Outbrain has no test mode, so an event with `testCode` is not sent (code `TEST_MODE_UNSUPPORTED`). - Criteo: the connection's numeric Criteo partner ID, e.g. `12345`. Each event needs an `email` (sent SHA-256 hashed), `ipAddress` and `sourceUrl`. Criteo has no test mode, so an event with `testCode` is not sent (code `TEST_MODE_UNSUPPORTED`). - Criteo events: `Purchase` is `trackTransaction`, `AddToCart` `addToCart`, `InitiateCheckout` `beginCheckout`, `AddPaymentInfo` `addPaymentInfo`, `ViewContent` `viewItem`, `PageView` `viewPage`; any other name is refused. `Purchase`, `AddToCart` and `InitiateCheckout` need `items` with `id` and `price`. - Spotify Ads: the connection's Spotify connection ID, a UUID. Each event needs `ipAddress`, an `email` or a `phone` (sent SHA-256 hashed). Events older than 30 days are refused. - Spotify Ads dedup and tests: `eventId` is Spotify's `event_id`, so a server event and the same Spotify Pixel event count once. Spotify has no test mode, so an event with `testCode` is not sent (code `TEST_MODE_UNSUPPORTED`). - Spotify Ads events: `PageView` is `VIEW`, `ViewContent` `PRODUCT`, `AddToCart` `ADD_TO_CART`, `InitiateCheckout` `CHECK_OUT`, `Purchase` `PURCHASE`, `Lead` `LEAD`, `CompleteRegistration` `SIGN_UP`; Spotify's own names (`CUSTOM_EVENT_1` to `CUSTOM_EVENT_5`) pass through; any other name is refused. `Purchase` needs `value` other than 0 and `currency`. - Quora Ads: the connection's numeric Quora Ads Account ID, e.g. `1234567890`. Each event needs `clickIds.qclid`, the Quora click id. The email, phone and IP address are sent unhashed, as Quora takes them; `value` goes in the account's currency, with no currency. - Quora Ads dedup and tests: `eventId` is Quora's `event_id`, so a server event and the same Quora pixel event count once. Quora has no test mode, so an event with `testCode` is not sent (code `TEST_MODE_UNSUPPORTED`). - Quora Ads events: `Lead` is `GenerateLead`; `Purchase`, `CompleteRegistration`, `ViewContent`, `Search`, `AddToCart`, `AddToWishlist`, `InitiateCheckout` and `AddPaymentInfo` keep their names; Quora's own `Generic` and `AppInstall` pass through; any other name is refused. - Nextdoor Ads: the connection's Nextdoor pixel ID. Each event needs `clickIds.ndclid` (the Nextdoor click id), an `email` or a US `phone`. - Nextdoor Ads matching: the email, phone, name, birth date and address are sent SHA-256 hashed; the click id, IP address and user agent as they are. A website event without `sourceUrl` and `userAgent` goes as `other`. - Nextdoor Ads dedup and tests: `eventId` is Nextdoor's `event_id` and the pixel ID its `data_source_id`, so a server event and the same Nextdoor pixel event count once. An event with `testCode` is sent as a Nextdoor test event (`test_event`). - Nextdoor Ads events: `Purchase` is `purchase`, `Lead` `lead`, `CompleteRegistration` `sign_up`, `AddToCart` `add_to_cart`, `InitiateCheckout` `initiate_checkout`, `PageView` `page_view`, `Search` `search`, `ViewContent` `view_content`, `AddToWishlist` `add_to_wishlist`, `Subscribe` `subscribe`; Nextdoor's own names (`custom_conversion_1` to `custom_conversion_10`) pass through; any other name is refused. `Purchase` needs `value` and `currency`. - AdRoll: the connection's Advertisable EID, e.g. `JNMPRDBQL5CVBAIXDLO6JA`. Each event needs `clickIds.adct` (the AdRoll click id) or `clickIds.adroll_fpc` (the `__adroll_fpc` cookie), `ipAddress` and `sourceUrl`; the email is sent SHA-256 hashed. AdRoll has no dedup: send each event once, from the server or the AdRoll Pixel. - AdRoll events: `PageView` is `pageView`, `Search` `productSearch`, `AddToCart` `addToCart` (needs `items` with `id`), `Purchase` `purchase`; AdRoll's own names (`homeView`, `formFill`, `signupTrial` and the rest) pass through; any other name is refused. With `testCode`, events are sent as a dry run, validated and not recorded. - Klaviyo: the connection's Klaviyo account id. Each event needs an unhashed `email`, a `phone` with its country code, or an `externalId`; `eventId` is the `unique_id`. Klaviyo has no test mode, so an event with `testCode` is not sent (code `TEST_MODE_UNSUPPORTED`). - Klaviyo metrics: `Purchase` is `Placed Order`, `InitiateCheckout` `Started Checkout`, `ViewContent` `Viewed Product`, `AddToCart` `Added to Cart`; any other name is a metric of that name. - Attentive: the connection's Attentive company id. `Purchase`, `AddToCart` and `ViewContent` with priced `items` go to the eCommerce endpoints; every other event goes out as a custom event named `eventName`. Each event needs an unhashed `email`, a `phone` with its country code, or an `externalId`. A `testCode` is refused. - Impact: `<program id>:<event type id>`, e.g. `12345:67890`. Each event needs `clickIds.irclickid`, an `externalId` (sent as `CustomerId`) or `platformData.promo_code`; the email is sent SHA-256 hashed. Priced `items` are sent as item lines, otherwise `value` as the order subtotal. A `testCode` is refused: credit a test partner instead. - Awin: the connection's advertiser id. Each event needs `clickIds.awc` (or `platformData.voucher`), `value` and `currency`; `value` is the order amount on the `DEFAULT` commission group (`platformData.commission_group` overrides it). With `testCode`, orders are sent with `isTest` and not tracked. - Attentive and Impact have no test mode, so an event with `testCode` is not sent (code `TEST_MODE_UNSUPPORTED`). - Impact and Awin refuse browsing and funnel steps (`ViewContent`, `AddToCart`, `InitiateCheckout` and the like): they pay a partner for every conversion they get. - Campaign Manager 360: `<floodlightConfigurationId>:<floodlightActivityId>`, e.g. `1234567:7654321`. Each event needs `clickIds.gclid` or `clickIds.dclid` (a hashed email or phone only enhances it); `eventId` is the transaction id Google dedups on. With `testCode`, events are only validated (`validateOnly`) and not recorded. - The Trade Desk: the connection's tracking tag id, e.g. `abc1234`. Each event needs `clickIds.tdid`, `clickIds.uid2` or `clickIds.uid2Token`; `eventId` is sent as `order_id`. TTD has no test mode, so an event with `testCode` is not sent (code `TEST_MODE_UNSUPPORTED`). - Amazon Ads: `<region>:<profileId>:<accountId>:<country>`, e.g. `EU:42:ENTITY1ABC:DE`. Each event needs an `email` or a `phone` (sent hashed); `eventId` is Amazon's dedup key; standard event names keep their name and custom ones are sent as `Custom` (Amazon caps conversion definitions at 100). No test mode: an event with `testCode` is not sent. - HubSpot: the connection's portal id (hub id). Each event needs an unhashed `email`; a new contact also takes `firstName`, `lastName` and `phone`, an existing one is left as it is. - Salesforce: the connection's org id. Each event needs an unhashed `email`, searched among Contacts and unconverted Leads; a new person is created the way the connection creates people (a Lead by default). - HubSpot and Salesforce never get back events whose source they are, and have no test mode: an event with `testCode` is not sent. - Mailchimp: an audience id (`GET /v1/ads/conversions/destinations` lists the key's audiences). Each event needs an unhashed `email`. No test mode: an event with `testCode` is not sent. - Custom endpoint: the connection's endpoint id (`ep_...`). Any event is sent, with or without identifiers. With `testCode`, the batch is sent with `test: true` and `testCode` in its envelope. - Mailchimp event names keep letters, digits, `-` and `_` (anything else becomes `_`), cut to 30 characters, with `value`, `currency`, `source` and `event_id` as properties.  Callers can list valid destinations via `GET /v1/ads/conversions/destinations`.  ### Pinterest notes  - Each event needs an `email`, or `ipAddress` plus `userAgent`. Others are listed in `failures` with code `INVALID_EVENT` and the rest are still sent. - `clickIds.epik` (the `_epik` cookie) is sent as `click_id`. - `actionSource` `web` stays `web`, offline sources become `offline`, and app events need `platformData.action_source` `app_android` or `app_ios`. - Pinterest answers per event, so one bad event does not fail its chunk (failures carry code `PINTEREST_EVENT_FAILED`). - `consent.adUserData: DENIED` sets `opt_out`. - The connected user needs a Business Access role on the ad account (403 otherwise).  ### Reddit notes  - Each event needs a match key: `clickIds.rdt_cid`, `clickIds.rdt_uuid`, `email`, `phone`, `externalId`, or `ipAddress` plus `userAgent`. - Reddit accepts events up to 7 days old. `eventTime` is unix SECONDS (a value more than an hour in the future is refused as milliseconds). - Events failing these checks are listed in `failures` with code `INVALID_EVENT` and the rest are still sent. - Email (lowercased, dots and `+tags` stripped from the local part), phone (E.164 with the leading `+`) and `externalId` are SHA-256 hashed. IP and user agent go plaintext. - `consent.adUserData: DENIED` sends no user fields. - `actionSource` maps to WEBSITE (`web`), APP (`app`) or OTHER, overridable with `platformData.action_source`. `platformData.order_id` is forwarded. - `testCode` is sent as Reddit's `test_id`.  Reddit errors:  - 403 `reconnect_required`: the connection was authorized without the `adsconversions` permission (reconnect via GET /v1/connect/redditads/ads). - 403 `insufficient_permissions`: the Reddit user has no role on the ad account that owns the pixel. - `REDDIT_REJECTED`: Reddit throttling and other rejections, reported per chunk in `failures`.  ### TikTok notes  Two kinds of destination. A TikTok pixel (`destinationId` `pixel:<pixelCode>`, as listed by the destinations endpoint) takes website events through the Events API and honours `testCode`. An offline event set (its numeric id) takes in-store, CRM and call-center conversions; each of those events must carry an email or phone.  The connected TikTok ads account must have granted the Offline Events permission; older grants must reconnect.  ### OpenAI Ads notes  Requires a tracking tag (pixel) to already exist on the account. Returns 422 with code `TRACKING_TAG_REQUIRED` if `POST /v1/accounts/{accountId}/tracking-tags` hasn't been called yet.  ### Hashing  All PII (email, phone, names, external IDs) is hashed with SHA-256 server-side per each platform's normalization spec, including Google's Gmail-specific dot/plus-suffix stripping. Send plaintext.  LinkedIn `externalIds` are passed through as plaintext per LinkedIn's spec; only emails and phones are hashed.  For LinkedIn, the connected account must have been authorized after the Conversions API rollout (the OAuth grant must include `rw_conversions`). Older accounts must reconnect.  ### Batching  Batching is handled automatically. Per-platform caps:  - Meta: 1000 events per request; rejects the entire batch if any event is malformed. - Google: 2000. - LinkedIn: 5000, all-or-nothing per chunk. - OpenAI Ads: 1000 per request. Larger submissions are split into 1000-event chunks, each all-or-nothing (a malformed event fails every event in that chunk, not the whole request). - Reddit: works the same way as OpenAI Ads, in chunks of 1000. - TikTok: 1000. Microsoft: its offline conversion cap per request. X: 500. Other destinations are sent in their platform's own batch size or one event at a time. - An event a platform would refuse (too old, no usable identifier) is listed in `failures` and the rest of its chunk is still sent, except on Google Ads and OpenAI Ads.  ### Limits  - The request body is limited to 4 MB (413 `payload_too_large`), one event to 32 KB of JSON, 16 levels of nesting and 8,192 characters in any text field; `eventName` and `eventId` to 256 characters (400 with the event's index in `param`). - A 503 means Zernio could not take the events right now: send the same request again after `Retry-After`. Destinations skip an event id they already took, so a retry does not double count.  ### Dedup  Pass a stable `eventId` on every event:  - Meta and LinkedIn use it to dedupe against browser-side pixel/Insight Tag events. - Google maps it to `transactionId`. - Reddit receives it as `conversion_id`, its dedup key against Reddit Pixel events.  ### `eventName` per platform  - Meta: free-form. Standard names (Purchase, Lead, ...) match Meta's built-in events; custom strings are accepted. - Google: ignored. The conversion action's category determines the event type. Send the standard name closest to your action for documentation, but the platform will not branch on it. - LinkedIn: ignored. The conversion rule's `type` (LEAD, PURCHASE, etc.) is locked to the destination at rule-creation time. Send the standard name for documentation; LinkedIn does not branch on it. - OpenAI Ads: a fixed subset of standard names maps 1:1 onto OpenAI's own event-type enum: Purchase, Lead, AddToCart, ViewContent, InitiateCheckout, CompleteRegistration, Subscribe, StartTrial, Schedule. Any other standard name or custom string is sent as `type: custom` with the name preserved. - Pinterest: standard names map onto Pinterest's (see below). Any other string is sent as is, so it matches an advertiser defined event of that name.  Pinterest name mapping:  - Purchase = `checkout` - AddToCart = `add_to_cart` - InitiateCheckout = `initiate_checkout` - AddPaymentInfo = `add_payment_info` - Lead = `lead` - CompleteRegistration = `signup` - Subscribe = `subscribe` - ViewContent = `view_content` - Search = `search` - PageView = `page_visit`

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_conversions_request = new \Zernio\Model\SendConversionsRequest(); // \Zernio\Model\SendConversionsRequest

try {
    $result = $apiInstance->sendConversions($send_conversions_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->sendConversions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **send_conversions_request** | [**\Zernio\Model\SendConversionsRequest**](../Model/SendConversionsRequest.md)|  | |

### Return type

[**\Zernio\Model\SendConversions200Response**](../Model/SendConversions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendEvents()`

```php
sendEvents($send_events_request, $idempotency_key): \Zernio\Model\SendEvents200Response
```

Send events to every destination

The recommended way to send conversions. Sends conversion events once and forwards them to every destination saved for the profile, ad platforms, CRMs and email, affiliate or custom endpoints alike (see `POST /v1/events/forwarding-rules`), or to the `destinations` given in the request.  Ads access is included on usage-based plans; on a legacy plan, switch to usage-based billing.  ### Forwarding  - Each destination receives the events exactly as `POST /v1/ads/conversions` would send them, so the per-platform notes there (hashing, batching, `eventName` semantics, dedup on `eventId`) apply here too. - A destination saved with `eventNames` only receives events with those names. - One destination failing never blocks the others: each one reports its own result.  ### Consent  Send each visitor's consent on the event (`events[].consent`) or for the whole request (`consent`), as Google Consent Mode's four signals. Zernio applies it per destination for visitors in the EEA, the UK and Switzerland, read from `user.country` (website events use the visitor's country):  - A signal left out counts as `DENIED`. Zernio has no setting to change this. - Every destination other than Google Ads and Google Analytics (Meta, LinkedIn, TikTok, Pinterest, Reddit, X, Snapchat, Microsoft, OpenAI, AppLovin, and the CRM, email, affiliate and custom-endpoint destinations such as HubSpot, Salesforce, Klaviyo and Mailchimp) gets the event only with `adUserData: GRANTED` and neither `adStorage` nor `adPersonalization` `DENIED`. - Google Ads gets every event with `adUserData` and `adPersonalization` set, a missing one as `DENIED`. Google decides what it can use. - Google Analytics gets the event only with `analyticsStorage: GRANTED`, with the same ad signals. - An event left out is reported on its destination as `drops` (with `consent_denied` or `consent_missing`), as `dropped` on `GET /v1/events/{eventId}`, and counted in `GET /v1/events/overview`. It is still stored and counted in your results. - Visitors elsewhere, or with no `user.country`, are sent as before with the consent they carry.  Zernio applies the consent you send; it does not collect it or give legal advice. Profiles created before this rule started (Nov 2026) keep sending as before until they are switched over.  ### Storage  Zernio also stores each event for the profile's reporting.  - Email, phone and `externalId` are stored only as SHA-256 hashes. - `sourceUrl` keeps only its origin, path and attribution parameters (`utm_*`, `zrn`, `zcid`, `gclid`, `gbraid`, `wbraid`, `fbclid`, `ttclid`, `twclid`, `msclkid`, `li_fat_id`, `epik`, `rdt_cid`, `oppref`, `aleid`, `alart`), each also under a `z`-prefixed copy such as `zgclid`. - Events sent with `testCode` are forwarded but not stored. - Sending an event again with the same `eventId` replaces the stored one. - Keep `eventId` the same on every retry of an event, never a new random value per attempt: Zernio skips a repeat with the same `eventName` within 48 hours, while `Idempotency-Key` only covers resending the same request. The source record's id (order, lead or payment id) is the simplest choice. - A stored `Purchase`, `Lead` or `QualifiedLead` tied to one of your campaigns (see `campaign` on each event) counts in `GET /v1/ads/campaign-results` and in ad rules as `sales` and `revenue`, `leads` or `qualified_leads`.  ### Limits  - The request body is limited to 4 MB (413 `payload_too_large`), one event to 32 KB of JSON, 16 levels of nesting and 8,192 characters in any text field; `eventName` and `eventId` to 256 characters (400 with the event's index in `param`). - A 503 means Zernio could not take the events right now: send the same request again after `Retry-After`. Destinations skip an event id they already took, so a retry does not double count.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$send_events_request = new \Zernio\Model\SendEventsRequest(); // \Zernio\Model\SendEventsRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $result = $apiInstance->sendEvents($send_events_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->sendEvents: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **send_events_request** | [**\Zernio\Model\SendEventsRequest**](../Model/SendEventsRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

### Return type

[**\Zernio\Model\SendEvents200Response**](../Model/SendEvents200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendTrackingSiteInstallEmail()`

```php
sendTrackingSiteInstallEmail($site_id, $send_tracking_site_install_email_request): \Zernio\Model\SendTrackingSiteInstallEmail200Response
```

Email a tracking site's install line

Emails the site's snippet, the domain it goes on and a link to the install guide to whoever edits the website, such as a developer or agency.  At most 5 emails per site per hour and 20 per team per day.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string
$send_tracking_site_install_email_request = {"to":"dev@brand.com","platform":"webflow"}; // \Zernio\Model\SendTrackingSiteInstallEmailRequest

try {
    $result = $apiInstance->sendTrackingSiteInstallEmail($site_id, $send_tracking_site_install_email_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->sendTrackingSiteInstallEmail: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |
| **send_tracking_site_install_email_request** | [**\Zernio\Model\SendTrackingSiteInstallEmailRequest**](../Model/SendTrackingSiteInstallEmailRequest.md)|  | |

### Return type

[**\Zernio\Model\SendTrackingSiteInstallEmail200Response**](../Model/SendTrackingSiteInstallEmail200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `testCustomEndpoint()`

```php
testCustomEndpoint($account_id): \Zernio\Model\TestCustomEndpoint200Response
```

Send a test event to a custom endpoint

Posts one test event (`test: true`, `testCode: ZERNIO_TEST`) to a custom endpoint connection, signed like every delivery, and returns what the endpoint answered. Nothing is stored.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The custom endpoint connection's account ID.

try {
    $result = $apiInstance->testCustomEndpoint($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->testCustomEndpoint: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The custom endpoint connection&#39;s account ID. | |

### Return type

[**\Zernio\Model\TestCustomEndpoint200Response**](../Model/TestCustomEndpoint200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAdConversionDestination()`

```php
updateAdConversionDestination($destination_id, $update_ad_conversion_destination_request): \Zernio\Model\GetAdConversionDestination200Response
```

Update a conversion destination

Changes a LinkedIn conversion rule's name, value, attribution windows, or turns it on or off.  Partial-update a conversion rule. LinkedIn-only today. Whitelisted fields: `name`, `enabled`, attribution windows, `valueType`, `value`, `attributionType`. The rule's `type` and parent ad account are intentionally not exposed for update. Recreate the rule if those need to change.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$destination_id = 'destination_id_example'; // string
$update_ad_conversion_destination_request = new \Zernio\Model\UpdateAdConversionDestinationRequest(); // \Zernio\Model\UpdateAdConversionDestinationRequest

try {
    $result = $apiInstance->updateAdConversionDestination($destination_id, $update_ad_conversion_destination_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->updateAdConversionDestination: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **destination_id** | **string**|  | |
| **update_ad_conversion_destination_request** | [**\Zernio\Model\UpdateAdConversionDestinationRequest**](../Model/UpdateAdConversionDestinationRequest.md)|  | |

### Return type

[**\Zernio\Model\GetAdConversionDestination200Response**](../Model/GetAdConversionDestination200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAdConversionGoals()`

```php
updateAdConversionGoals($update_ad_conversion_goals_request): \Zernio\Model\UpdateAdConversionGoals200Response
```

Update account conversion goals

Turns bidding on or off for a Google Ads account's default conversion goals, which campaigns using account goals follow.  Sets `biddable` on one or more account-default goals, addressed by category and origin, in one mutate. Campaigns that use account-level goals (`goalConfigLevel: CUSTOMER`) follow the change.  Google reports a goal `category` or `origin` newer than the Google Ads API version Zernio uses as `UNKNOWN`. Such a goal cannot be changed through the API.  Sending it in `goals` (or sending `UNSPECIFIED`) is a 400 naming that goal, before Google is called. Leave it out and change it in Google Ads.  Returns the re-read goal list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_ad_conversion_goals_request = new \Zernio\Model\UpdateAdConversionGoalsRequest(); // \Zernio\Model\UpdateAdConversionGoalsRequest

try {
    $result = $apiInstance->updateAdConversionGoals($update_ad_conversion_goals_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->updateAdConversionGoals: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_ad_conversion_goals_request** | [**\Zernio\Model\UpdateAdConversionGoalsRequest**](../Model/UpdateAdConversionGoalsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateAdConversionGoals200Response**](../Model/UpdateAdConversionGoals200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateConversionAction()`

```php
updateConversionAction($action_id, $update_conversion_action_request): \Zernio\Model\UpdateConversionAction200Response
```

Update a conversion action's settings

Changes a Google Ads conversion action's settings, such as primary or secondary, counting, value and lookback windows, or removes or restores it.  Updates a Google Ads conversion action in one mutate, each field sent written on its own update mask leaf so omitted fields keep their value. Send at least one field.  `primaryForGoal` sets `primary_for_goal`: a primary action counts toward its goal's bidding and the Conversions column; a secondary one is observation-only (All conversions). `countingType`, `category`, the value settings (`defaultValue`, `defaultCurrency`, `alwaysUseDefaultValue`) and the click-through / view-through lookback windows map to the same-named conversion_action fields.  `status: REMOVED` removes the action (Google keeps it, with its history, as REMOVED) and must be sent alone; `status: ENABLED` restores a removed action. Google refuses HIDDEN on website actions, so it is not offered.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$action_id = 'action_id_example'; // string | Google conversion action id
$update_conversion_action_request = new \Zernio\Model\UpdateConversionActionRequest(); // \Zernio\Model\UpdateConversionActionRequest

try {
    $result = $apiInstance->updateConversionAction($action_id, $update_conversion_action_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->updateConversionAction: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **action_id** | **string**| Google conversion action id | |
| **update_conversion_action_request** | [**\Zernio\Model\UpdateConversionActionRequest**](../Model/UpdateConversionActionRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateConversionAction200Response**](../Model/UpdateConversionAction200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateConversionDestination()`

```php
updateConversionDestination($account_id, $destination_id, $update_conversion_destination_request): \Zernio\Model\GetAdConversionDestination200Response
```

Update a conversion destination

The first path of `PATCH /v1/ads/conversions/destinations/{destinationId}` (`updateAdConversionDestination`), which does the same with `accountId` as a parameter. It keeps working.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$destination_id = 'destination_id_example'; // string
$update_conversion_destination_request = new \Zernio\Model\UpdateConversionDestinationRequest(); // \Zernio\Model\UpdateConversionDestinationRequest

try {
    $result = $apiInstance->updateConversionDestination($account_id, $destination_id, $update_conversion_destination_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->updateConversionDestination: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **destination_id** | **string**|  | |
| **update_conversion_destination_request** | [**\Zernio\Model\UpdateConversionDestinationRequest**](../Model/UpdateConversionDestinationRequest.md)|  | |

### Return type

[**\Zernio\Model\GetAdConversionDestination200Response**](../Model/GetAdConversionDestination200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateCustomConversionGoal()`

```php
updateCustomConversionGoal($goal_id, $update_custom_conversion_goal_request): \Zernio\Model\UpdateCustomConversionGoal200Response
```

Update a custom conversion goal

Renames a Google Ads custom conversion goal or replaces the conversion actions in it.  Returns the re-read goal.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$goal_id = 'goal_id_example'; // string | Google custom conversion goal id
$update_custom_conversion_goal_request = new \Zernio\Model\UpdateCustomConversionGoalRequest(); // \Zernio\Model\UpdateCustomConversionGoalRequest

try {
    $result = $apiInstance->updateCustomConversionGoal($goal_id, $update_custom_conversion_goal_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->updateCustomConversionGoal: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **goal_id** | **string**| Google custom conversion goal id | |
| **update_custom_conversion_goal_request** | [**\Zernio\Model\UpdateCustomConversionGoalRequest**](../Model/UpdateCustomConversionGoalRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateCustomConversionGoal200Response**](../Model/UpdateCustomConversionGoal200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateForwardingRule()`

```php
updateForwardingRule($rule_id, $update_forwarding_rule_request): \Zernio\Model\CreateForwardingRule201Response
```

Update a forwarding rule

Changes the fields you send and keeps the others. Send `eventNameMap: null` to stop renaming, `valueOverride: { \"mode\": \"original\" }` to send the event's own value again, and `valueCondition: null` to forward whatever the value. `eventValues` replaces the whole map; `null` or `{}` clears it.  `apiSecret` replaces the secret of a rule whose destination needs one, such as a Google Analytics data stream's Measurement Protocol API secret. Events that name the stream in `destinations` on `POST /v1/events` use it too.  Before saving, Zernio sends one hit to Google's validation server; Google does not confirm the secret itself, so check GA4 Realtime after the next events.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$rule_id = 'rule_id_example'; // string | The rule `id`.
$update_forwarding_rule_request = {"eventValues":{"Lead":{"mode":"fixed","amount":20,"currency":"EUR"},"QualifiedLead":{"mode":"fixed","amount":150,"currency":"EUR"},"Purchase":{"mode":"original"}}}; // \Zernio\Model\UpdateForwardingRuleRequest

try {
    $result = $apiInstance->updateForwardingRule($rule_id, $update_forwarding_rule_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->updateForwardingRule: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **rule_id** | **string**| The rule &#x60;id&#x60;. | |
| **update_forwarding_rule_request** | [**\Zernio\Model\UpdateForwardingRuleRequest**](../Model/UpdateForwardingRuleRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateForwardingRule201Response**](../Model/CreateForwardingRule201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateTrackingSite()`

```php
updateTrackingSite($site_id, $update_tracking_site_request): \Zernio\Model\CreateTrackingSite201Response
```

Update a tracking site

Changes the site's name, domains, consent mode, custom subdomain or own-domain path. Send at least one field.  `customHostname` sets a subdomain of the site, such as `t.brand.com`; create the CNAME in `customHostname.dnsRecord`. The snippet switches to it once its status is `active`. `null` removes it.  `proxyPath` serves the tag from a path of the site itself, such as `brand.com/zt`, through a proxy on your server. The response's `proxy.secret` signs what the proxy forwards. `null` removes it.  `googleTagIds` lists the site's own Google tags that the same proxy relays to Google's tag gateway. Load each from its `proxy.googleTags[].src` instead of googletagmanager.com. `null` or an empty list removes them.  `pixels` lists the ad pixels the tag loads for you. In the EEA, UK and Switzerland none loads until the visitor accepts on the site's consent banner. Elsewhere `consentMode` decides. Remove your own copy of each pixel, or it fires twice. `null` or an empty list removes them.  `consentModeBridge` writes the banner's answer into Google Consent Mode v2. The tag reads OneTrust, Cookiebot, Usercentrics, Didomi, Shopify's privacy banner and any IAB TCF v2 banner.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\ConversionsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$site_id = 'site_id_example'; // string
$update_tracking_site_request = new \Zernio\Model\UpdateTrackingSiteRequest(); // \Zernio\Model\UpdateTrackingSiteRequest

try {
    $result = $apiInstance->updateTrackingSite($site_id, $update_tracking_site_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ConversionsApi->updateTrackingSite: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **site_id** | **string**|  | |
| **update_tracking_site_request** | [**\Zernio\Model\UpdateTrackingSiteRequest**](../Model/UpdateTrackingSiteRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateTrackingSite201Response**](../Model/CreateTrackingSite201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
