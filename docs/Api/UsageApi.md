# Zernio\UsageApi

Usage and metering.  &#x60;GET /v1/usage&#x60; is dual-mode:  - Bare calls return the plan / quota snapshot (back-compat, same as &#x60;/v1/usage-stats&#x60;). - Calls with &#x60;range&#x60; / &#x60;granularity&#x60; params return usage METERING: billed spend (USD) by product family (accounts, numbers, imessage, calls, sms, messages, verify, dlc, xApi, ads, credits, other) over any window, from the usage-based invoice breakdown (also served at &#x60;GET /v1/usage/daily&#x60;).  The &#x60;/v1/usage/&lt;domain&gt;&#x60; spokes (calls, sms) meter per-domain consumption volumes over a window. &#x60;GET /v1/billing&#x60; is the billing statement (balance, credits, caps, payment status).

All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getAdsAddonAccess()**](UsageApi.md#getAdsAddonAccess) | **GET** /v1/user/ads-access | Check ads access |
| [**getAnalyticsAddonAccess()**](UsageApi.md#getAnalyticsAddonAccess) | **GET** /v1/user/analytics-access | Check Analytics add-on access |
| [**getBilling()**](UsageApi.md#getBilling) | **GET** /v1/billing | Account billing snapshot (plan, cycle, balance, caps, status) |
| [**getBillingDetails()**](UsageApi.md#getBillingDetails) | **GET** /v1/billing/details | Get billing details |
| [**getCallsUsage()**](UsageApi.md#getCallsUsage) | **GET** /v1/usage/calls | Calling usage and cost |
| [**getInboxAddonAccess()**](UsageApi.md#getInboxAddonAccess) | **GET** /v1/user/inbox-access | Check Inbox add-on access |
| [**getSmsUsage()**](UsageApi.md#getSmsUsage) | **GET** /v1/usage/sms | SMS usage (volumes) |
| [**getUsage()**](UsageApi.md#getUsage) | **GET** /v1/usage | Usage snapshot (default) or billed-spend metering (with params) |
| [**getUsageStats()**](UsageApi.md#getUsageStats) | **GET** /v1/usage-stats | Get plan and usage snapshot (plan, limits, payment status) |
| [**getXApiPricing()**](UsageApi.md#getXApiPricing) | **GET** /v1/billing/x-pricing | Get X API pricing table |
| [**updateAutoUpgrade()**](UsageApi.md#updateAutoUpgrade) | **PATCH** /v1/user/auto-upgrade | Turn plan auto-upgrade on or off |
| [**updateBillingDetails()**](UsageApi.md#updateBillingDetails) | **PATCH** /v1/billing/details | Update billing details |


## `getAdsAddonAccess()`

```php
getAdsAddonAccess(): \Zernio\Model\GetAdsAddonAccess200Response
```

Check ads access

Whether the caller can use the Ads endpoints (boosts, campaigns and ad accounts), and, on a legacy plan without ads, what ads would cost on that plan.  A teammate inherits access from the team or workspace that pays (`inheritedFromRootUser`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getAdsAddonAccess();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->getAdsAddonAccess: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\GetAdsAddonAccess200Response**](../Model/GetAdsAddonAccess200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAnalyticsAddonAccess()`

```php
getAnalyticsAddonAccess(): \Zernio\Model\GetAnalyticsAddonAccess200Response
```

Check Analytics add-on access

Whether the caller can use the Analytics endpoints, and what the analytics add-on would cost on their plan.  A teammate inherits access from the team or workspace that pays (`inheritedFromRootUser`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getAnalyticsAddonAccess();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->getAnalyticsAddonAccess: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\GetAnalyticsAddonAccess200Response**](../Model/GetAnalyticsAddonAccess200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getBilling()`

```php
getBilling(): \Zernio\Model\BillingSnapshot
```

Account billing snapshot (plan, cycle, balance, caps, status)

The billing \"wallet/statement\" view: current plan, billing cycle, accrued balance + remaining credits this period, spend caps, and payment / access status. This is the billing half of the legacy `/v1/usage-stats` snapshot. The per-product consumption half is metering and lives on `GET /v1/usage`.  Accounts on usage-based billing get a populated `balance`; legacy Stripe accounts get `balance: null` plus a deprecated `legacy.limits` block and, when payment-blocked, `status.openInvoiceUrl` / `status.declineReason`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getBilling();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->getBilling: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\BillingSnapshot**](../Model/BillingSnapshot.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getBillingDetails()`

```php
getBillingDetails(): \Zernio\Model\BillingDetails
```

Get billing details

The name, address and tax ids your invoices are issued to: the billing owner's details, as Billing > Billing details shows them. Top-ups over EUR 400 need a name and street address here (`billing_address_required` on `POST /v1/balance/top-ups`).  - 400: billing has no customer yet (add a payment method first). - 403: a profile-scoped key or a connect token, or a role in the workspace that cannot see its billing. - 409 `plan_managed_manually`: the plan is managed by the Zernio team; contact support.  Needs a full-access key or a signed-in session.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getBillingDetails();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->getBillingDetails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\BillingDetails**](../Model/BillingDetails.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCallsUsage()`

```php
getCallsUsage($since, $until, $channel, $number, $group_by, $profile_id, $external_id): \Zernio\Model\GetCallsUsage200Response
```

Calling usage and cost

Aggregated calling usage across your numbers, both channels (WhatsApp Business Calling + regular phone/PSTN): call counts, answered counts, minutes, and cost. Use it for cost visibility or to rebill your own customers per number.  Costs come from each call's billing snapshot, so this endpoint always agrees with the invoice: `billableUSD` is what Zernio bills; `metaUSD` is the WhatsApp per-minute charge Meta bills directly to your WABA (display only, never billed by Zernio).  Optional `groupBy` returns a breakdown by UTC day, by your number, by channel, or by profile. Defaults to the last 30 days.  ### Per profile  A call belongs to the profile of the account (number) it was placed on.  - `profileId` or `externalId` scopes every figure to one profile. - `groupBy=profile` returns one group per profile carrying its `profileId` and `externalId`. - Calls on numbers outside any of your profiles count in `totals` but in no group. - A profile-scoped API key or member only ever sees its own profiles' calls, with or without a filter (since 1.630.0), so `totals` and every group cover those profiles only. Full-access keys and sessions see the whole team.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start of the window (inclusive). Default 30 days before `until`.
$until = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End of the window (exclusive). Default now.
$channel = 'channel_example'; // string
$number = 'number_example'; // string | Scope to calls involving this number (typically one of YOUR numbers). E.164, leading + optional.
$group_by = 'group_by_example'; // string
$profile_id = 'profile_id_example'; // string | Scope to the calls of this profile. Mutually exclusive with `externalId`. 404 when the profile is not in your team or outside a scoped key's profiles.
$external_id = 'external_id_example'; // string | Same as `profileId`, naming the profile by the `externalId` you set on it. 404 when none of your visible profiles carries it; 400 when two of them do.

try {
    $result = $apiInstance->getCallsUsage($since, $until, $channel, $number, $group_by, $profile_id, $external_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->getCallsUsage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **since** | **\DateTime**| Start of the window (inclusive). Default 30 days before &#x60;until&#x60;. | [optional] |
| **until** | **\DateTime**| End of the window (exclusive). Default now. | [optional] |
| **channel** | **string**|  | [optional] |
| **number** | **string**| Scope to calls involving this number (typically one of YOUR numbers). E.164, leading + optional. | [optional] |
| **group_by** | **string**|  | [optional] |
| **profile_id** | **string**| Scope to the calls of this profile. Mutually exclusive with &#x60;externalId&#x60;. 404 when the profile is not in your team or outside a scoped key&#39;s profiles. | [optional] |
| **external_id** | **string**| Same as &#x60;profileId&#x60;, naming the profile by the &#x60;externalId&#x60; you set on it. 404 when none of your visible profiles carries it; 400 when two of them do. | [optional] |

### Return type

[**\Zernio\Model\GetCallsUsage200Response**](../Model/GetCallsUsage200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInboxAddonAccess()`

```php
getInboxAddonAccess(): \Zernio\Model\GetInboxAddonAccess200Response
```

Check Inbox add-on access

Whether the caller can use the Inbox (comments, DMs and reviews), and what the inbox add-on would cost on their plan.  A teammate inherits access from the team or workspace that pays (`inheritedFromRootUser`). On current plans the Inbox is included; the add-on is needed only on legacy plans.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getInboxAddonAccess();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->getInboxAddonAccess: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\GetInboxAddonAccess200Response**](../Model/GetInboxAddonAccess200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getSmsUsage()`

```php
getSmsUsage($since, $until, $number, $group_by, $profile_id, $external_id): \Zernio\Model\GetSmsUsage200Response
```

SMS usage (volumes)

Aggregated SMS/MMS volumes across your numbers: sent, received, and total message counts, with an optional breakdown by UTC day or by number. Defaults to the last 30 days.  Volumes only, deliberately: SMS cost is carrier-rated asynchronously and billed to your invoice, so per-message cost is not available here. Calling usage (GET /v1/usage/calls) does include billable cost.  ### Per profile  A message belongs to the profile of the SMS number it went through.  - `profileId` or `externalId` scopes the counts to one profile. Combined with `number`, only that number's messages on that profile count. - `groupBy=profile` returns one group per profile carrying its `profileId` and `externalId`. - Alphanumeric sender IDs sit on no profile, so their messages count in `totals` but in no group. - A profile-scoped API key or member only ever sees its own profiles' messages, with or without a filter (since 1.630.0). Full-access keys and sessions see every number.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start of the window (inclusive). Default 30 days before `until`.
$until = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End of the window (exclusive). Default now.
$number = 'number_example'; // string | Scope to one of YOUR SMS-enabled numbers (E.164, leading + optional).
$group_by = 'group_by_example'; // string
$profile_id = 'profile_id_example'; // string | Scope to the messages of this profile. Mutually exclusive with `externalId`. 404 when the profile is not in your team or outside a scoped key's profiles.
$external_id = 'external_id_example'; // string | Same as `profileId`, naming the profile by the `externalId` you set on it. 404 when none of your visible profiles carries it; 400 when two of them do.

try {
    $result = $apiInstance->getSmsUsage($since, $until, $number, $group_by, $profile_id, $external_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->getSmsUsage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **since** | **\DateTime**| Start of the window (inclusive). Default 30 days before &#x60;until&#x60;. | [optional] |
| **until** | **\DateTime**| End of the window (exclusive). Default now. | [optional] |
| **number** | **string**| Scope to one of YOUR SMS-enabled numbers (E.164, leading + optional). | [optional] |
| **group_by** | **string**|  | [optional] |
| **profile_id** | **string**| Scope to the messages of this profile. Mutually exclusive with &#x60;externalId&#x60;. 404 when the profile is not in your team or outside a scoped key&#39;s profiles. | [optional] |
| **external_id** | **string**| Same as &#x60;profileId&#x60;, naming the profile by the &#x60;externalId&#x60; you set on it. 404 when none of your visible profiles carries it; 400 when two of them do. | [optional] |

### Return type

[**\Zernio\Model\GetSmsUsage200Response**](../Model/GetSmsUsage200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getUsage()`

```php
getUsage($reconcile, $range, $from, $to, $granularity, $group_by, $profile_id, $external_id, $account_id): \Zernio\Model\GetUsage200Response
```

Usage snapshot (default) or billed-spend metering (with params)

Dual-mode endpoint, selected by query params, and fully backward compatible.  ### Without metering params (the default)  Returns the plan / quota / usage snapshot: plan name, billing period, limits, usage counts, access state. Identical to `GET /v1/usage-stats`. Existing integrations keep working unchanged.  ### With `range`, `granularity`, `from`, or `to`  Returns usage METERING: billed spend (USD) by product family over the window, at `day` / `month` / `total` granularity. Product families: `accounts`, `numbers`, `imessage`, `rcs`, `calls`, `sms`, `messages`, `verify`, `dlc`, `xApi`, `ads`, `automations`, `websiteEvents`, `credits`, `other`.  Data comes from the usage-based invoice breakdown (the CHARGE view, which always reconciles with what gets billed). Also served at `GET /v1/usage/daily`.  Usage-based accounts only: legacy Stripe accounts get `{ \"supported\": false, \"days\": [] }`.  ### Attribution (metering mode)  `groupBy=profile|account` adds an `attribution` breakdown of the window's spend per profile or account. It is assembled from your own records and pro-rated against the invoice so `sum(groups) + unattributed` equals `totals` exactly.  `profileId` / `accountId` instead project the whole payload (`days`, `totals`, `lineItems`) onto that one group:  - `peaks`, `callUsage` and `tax` are then `null` (team-level facts). - Projected `days` spread the group's period share over each day (usage is attributed per period, not per day). - `profileId` / `accountId` on their own do not select metering mode: pair them with `range`. - `externalId` names the profile by the id you set on it (`POST /v1/profiles`), so you can bill a tenant without storing our profile id.  With `groupBy=profile`, each group also carries `profileId` and `externalId`.  Profile-scoped API keys and members only see their profiles' groups (`attribution.restricted: true`, with `totals` summing the visible groups).  Credits, managed messages, RCS messages, ad automations, Verify and website events are always unattributed.  iMessage sender and RCS agent fees go to the profile of the sender or agent. Automation runs split each day's fee by that day's runs.  A 10DLC fee goes to a profile only when its registration names one. Registrations filed by API or dashboard belong to the owner and stay unattributed.  A caller that sees the whole workspace gets `restricted: false` and the same `totals` as without `groupBy`.  Since 1.822.0, shares are measured over what the workspace's bill carries (before, over everything its members held in any workspace):  - Its own profiles count, whoever connected their accounts. What its members hold on other bills takes no share. - A profile moved between workspaces counts on each bill for the days it was there. - What the bill carried for a profile that moved out, or still carries from outside the workspace, is `unattributed` and never named.  Since 1.817.0 every billed account has one even price: the window's `accounts` total, after tiers and the monthly credit, divided by the accounts connected now (since 1.822.0, the ones the bill carries). Before, the oldest accounts took the credit and could show $0. Your invoice did not change.  Example: 5 accounts cost $30 minus the $12 credit, $18, so $3.60 each. A profile with 2 of them shows $7.20. In a contract's first month, a credit carried over is unattributed instead, so they show $6.00 each.  Since 1.630.0 a profile-scoped key or member never gets the team payload in metering mode: without `groupBy` or a filter, `days`, `totals` and `lineItems` are projected onto its visible profiles, `peaks`, `callUsage` and `tax` are `null`, and no `attribution` is returned. Full-access keys and sessions keep the team payload.  ### Related endpoints  - Per-domain consumption *volumes*: `GET /v1/usage/calls` and `GET /v1/usage/sms`. - The billing statement (balance, credits, caps, payment status): `GET /v1/billing`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$reconcile = True; // bool | Snapshot mode only. For Stripe subscription users, `true` forces a subscription reconciliation pass even when cached plan data looks complete.
$range = 'cycle'; // string | Window to report. `cycle` / `prev-cycle` resolve to the customer's real billing-period bounds (falling back to a trailing 30 days when no invoice exists yet); `7d`…`12mo` are trailing windows; `custom` uses `from` / `to`.
$from = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive start (UTC date). Required when `range=custom`.
$to = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive end (UTC date). Required when `range=custom`. Max span 366 days.
$granularity = 'day'; // string | Bucketing of the `days` series: `day` (one row per UTC day), `month` (one row per calendar month, dated to the 1st), or `total` (no series, read `totals`). Does not affect `totals`.
$group_by = 'group_by_example'; // string | Metering mode. Adds `attribution`: the window's spend split per profile or per account (keys are ids; resolve names via `GET /v1/profiles` / `GET /v1/accounts`).
$profile_id = 'profile_id_example'; // string | Metering mode (pair with `range`). Project the payload onto this profile's attributed share. Mutually exclusive with `externalId` and `accountId`, and `groupBy` (if given) must be `profile`; 404 when the profile is not in your team (or outside a scoped key's profiles).
$external_id = 'external_id_example'; // string | Metering mode (pair with `range`). Same as `profileId`, naming the profile by the `externalId` you set on it. Ignored without metering params. 404 when none of your visible profiles carries it; 400 when two of them do (externalId is unique per user, not per team), then filter by `profileId`.
$account_id = 'account_id_example'; // string | Metering mode (pair with `range`). Project the payload onto this account's attributed share. Mutually exclusive with `profileId` and `externalId`, and `groupBy` (if given) must be `account`; 404 when the account is not visible to the caller.

try {
    $result = $apiInstance->getUsage($reconcile, $range, $from, $to, $granularity, $group_by, $profile_id, $external_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->getUsage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **reconcile** | **bool**| Snapshot mode only. For Stripe subscription users, &#x60;true&#x60; forces a subscription reconciliation pass even when cached plan data looks complete. | [optional] |
| **range** | **string**| Window to report. &#x60;cycle&#x60; / &#x60;prev-cycle&#x60; resolve to the customer&#39;s real billing-period bounds (falling back to a trailing 30 days when no invoice exists yet); &#x60;7d&#x60;…&#x60;12mo&#x60; are trailing windows; &#x60;custom&#x60; uses &#x60;from&#x60; / &#x60;to&#x60;. | [optional] [default to &#39;cycle&#39;] |
| **from** | **\DateTime**| Inclusive start (UTC date). Required when &#x60;range&#x3D;custom&#x60;. | [optional] |
| **to** | **\DateTime**| Inclusive end (UTC date). Required when &#x60;range&#x3D;custom&#x60;. Max span 366 days. | [optional] |
| **granularity** | **string**| Bucketing of the &#x60;days&#x60; series: &#x60;day&#x60; (one row per UTC day), &#x60;month&#x60; (one row per calendar month, dated to the 1st), or &#x60;total&#x60; (no series, read &#x60;totals&#x60;). Does not affect &#x60;totals&#x60;. | [optional] [default to &#39;day&#39;] |
| **group_by** | **string**| Metering mode. Adds &#x60;attribution&#x60;: the window&#39;s spend split per profile or per account (keys are ids; resolve names via &#x60;GET /v1/profiles&#x60; / &#x60;GET /v1/accounts&#x60;). | [optional] |
| **profile_id** | **string**| Metering mode (pair with &#x60;range&#x60;). Project the payload onto this profile&#39;s attributed share. Mutually exclusive with &#x60;externalId&#x60; and &#x60;accountId&#x60;, and &#x60;groupBy&#x60; (if given) must be &#x60;profile&#x60;; 404 when the profile is not in your team (or outside a scoped key&#39;s profiles). | [optional] |
| **external_id** | **string**| Metering mode (pair with &#x60;range&#x60;). Same as &#x60;profileId&#x60;, naming the profile by the &#x60;externalId&#x60; you set on it. Ignored without metering params. 404 when none of your visible profiles carries it; 400 when two of them do (externalId is unique per user, not per team), then filter by &#x60;profileId&#x60;. | [optional] |
| **account_id** | **string**| Metering mode (pair with &#x60;range&#x60;). Project the payload onto this account&#39;s attributed share. Mutually exclusive with &#x60;profileId&#x60; and &#x60;externalId&#x60;, and &#x60;groupBy&#x60; (if given) must be &#x60;account&#x60;; 404 when the account is not visible to the caller. | [optional] |

### Return type

[**\Zernio\Model\GetUsage200Response**](../Model/GetUsage200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getUsageStats()`

```php
getUsageStats($reconcile, $profile_id, $external_id): \Zernio\Model\UsageStats
```

Get plan and usage snapshot (plan, limits, payment status)

The plan / quota / payment-status snapshot: current plan name, billing period, plan limits, usage counts, and access state.  Identical to a bare `GET /v1/usage` call (this path is its deprecated alias).  ### Related endpoints  - Billed spend by product: call `GET /v1/usage` with `range` / `granularity` params. - Billed spend per profile, by your own `externalId`: `GET /v1/usage?range=cycle&groupBy=profile` ([what each customer costs you](/multi-tenant)). - The statement view (balance, credits, caps, payment status) lives at `GET /v1/billing`.  ### Response shape  The response shape depends on the account's `billingSystem`:  - Stripe users: per-period `usage.uploads` / `usage.profiles` counters. - Usage-based billing users: `usage.connectedAccounts`, `usage.xApiCallsByOperation` (per-operation X API call counts; resolve keys via `GET /v1/billing/x-pricing`), plus a `spend` block with `currentPeriodCents`, `xSpendCents`, and `xSpendLimitCents`.  The legacy `usage.xApiCalls` 3-tier aggregate is still emitted for back-compat. It excludes the $0.200 URL tier and any future tiers, so new clients should consume `xApiCallsByOperation` only.  ### Per profile  `profileId` or `externalId` adds a `profile` block with the counters that are meaningful per profile (`usage.connectedAccounts`). Everything else (plan, limits, uploads, X usage, spend, payment state) stays team-level. These filters work on this path only: a bare `GET /v1/usage` ignores them.  Since 1.630.0 a profile-scoped API key or member gets a `profiles` array with one block per profile it can see (or the single `profile` block when it filters), and `usage.connectedAccounts` / `usage.profiles` count only those profiles.  Plan, billing and payment fields are unchanged. Full-access keys and sessions keep the team counts and get no `profiles` array.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$reconcile = True; // bool | For Stripe subscription users, `true` forces a subscription reconciliation pass even when cached plan data looks complete. Omit the parameter, or pass `false`, to use the default first-time-only reconciliation behavior. Invalid boolean values are rejected.
$profile_id = 'profile_id_example'; // string | Add the `profile` block for this profile. Mutually exclusive with `externalId`. 404 when the profile is not in your team or outside a scoped key's profiles.
$external_id = 'external_id_example'; // string | Same as `profileId`, naming the profile by the `externalId` you set on it. 404 when none of your visible profiles carries it; 400 when two of them do.

try {
    $result = $apiInstance->getUsageStats($reconcile, $profile_id, $external_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->getUsageStats: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **reconcile** | **bool**| For Stripe subscription users, &#x60;true&#x60; forces a subscription reconciliation pass even when cached plan data looks complete. Omit the parameter, or pass &#x60;false&#x60;, to use the default first-time-only reconciliation behavior. Invalid boolean values are rejected. | [optional] |
| **profile_id** | **string**| Add the &#x60;profile&#x60; block for this profile. Mutually exclusive with &#x60;externalId&#x60;. 404 when the profile is not in your team or outside a scoped key&#39;s profiles. | [optional] |
| **external_id** | **string**| Same as &#x60;profileId&#x60;, naming the profile by the &#x60;externalId&#x60; you set on it. 404 when none of your visible profiles carries it; 400 when two of them do. | [optional] |

### Return type

[**\Zernio\Model\UsageStats**](../Model/UsageStats.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getXApiPricing()`

```php
getXApiPricing(): \Zernio\Model\XApiPricing
```

Get X API pricing table

Returns Zernio's canonical X API pricing table. Each X action has its own billing product and its own rate, and Zernio passes X API costs through at exact rates with zero markup.  The response is identical for every authenticated user (pricing is universal), so it is safe to cache on the client for the duration of a billing period.  To compute your own per-operation spend, pair this endpoint with `GET /v1/usage-stats`, which returns `usage.xApiCallsByOperation` keyed by the same `operation` field you get here.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getXApiPricing();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->getXApiPricing: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\XApiPricing**](../Model/XApiPricing.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAutoUpgrade()`

```php
updateAutoUpgrade($update_auto_upgrade_request): \Zernio\Model\UpdateAutoUpgrade200Response
```

Turn plan auto-upgrade on or off

When on, a legacy paid plan moves to the next tier instead of refusing a post or account over its limit. Set on the account that pays: a billing admin changes the owner's setting.  Only the owner or a billing admin may call this, with a full-access API key: a restricted (`zrk_`) key gets 403. Not available on the Free or Unlimited plans or to AppSumo users (403 `feature_not_available`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_auto_upgrade_request = {"autoUpgradeEnabled":true}; // \Zernio\Model\UpdateAutoUpgradeRequest

try {
    $result = $apiInstance->updateAutoUpgrade($update_auto_upgrade_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->updateAutoUpgrade: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_auto_upgrade_request** | [**\Zernio\Model\UpdateAutoUpgradeRequest**](../Model/UpdateAutoUpgradeRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateAutoUpgrade200Response**](../Model/UpdateAutoUpgrade200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateBillingDetails()`

```php
updateBillingDetails($update_billing_details_request): \Zernio\Model\BillingDetails
```

Update billing details

Sets the name, address and tax id your invoices are issued to. Omitted fields keep their value; send at least one. Answers the details as saved.  An address is checked with Stripe Tax when it is saved, so one that gives no tax location is refused here instead of on a later invoice.  An address with only `country` (and `postal_code`) clears the street fields. A valid address also lifts a suspension that was only for an invalid billing address.  `taxId` replaces the tax id on file (one at a time); `null` removes it. An EU VAT number is then checked with VIES by Stripe (`verification` on `GET /v1/billing/details`); one VIES confirms makes top-ups reverse charged.  - 400 `invalid_billing_address`: the address gives no tax location. Check the postal code, state and country. Nothing was changed. - 400 `invalid_tax_id`: the tax id is not valid for its type. The address and name, when sent, are already saved. - 400: an empty body, a field out of range or an unsupported `taxId.type`; or billing has no customer yet. - 403: a profile-scoped key, a connect token, or a role that cannot manage the workspace's billing. - 409 `plan_managed_manually`: the plan is managed by the Zernio team; contact support.  Needs an owner, admin or billing admin, signed in or through a full-access key they created.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\UsageApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_billing_details_request = {"name":"Acme SL","address":{"line1":"Calle Mayor 1","city":"Madrid","postal_code":"28013","country":"ES"},"taxId":{"type":"eu_vat","value":"ESB12345678"}}; // \Zernio\Model\UpdateBillingDetailsRequest

try {
    $result = $apiInstance->updateBillingDetails($update_billing_details_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UsageApi->updateBillingDetails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_billing_details_request** | [**\Zernio\Model\UpdateBillingDetailsRequest**](../Model/UpdateBillingDetailsRequest.md)|  | |

### Return type

[**\Zernio\Model\BillingDetails**](../Model/BillingDetails.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
