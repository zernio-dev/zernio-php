# Zernio\WhatsAppPhoneNumbersApi



All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**checkWhatsAppNumberAvailability()**](WhatsAppPhoneNumbersApi.md#checkWhatsAppNumberAvailability) | **GET** /v1/whatsapp/phone-numbers/availability | Check country availability |
| [**createWhatsAppNumberKycLink()**](WhatsAppPhoneNumbersApi.md#createWhatsAppNumberKycLink) | **POST** /v1/whatsapp/phone-numbers/kyc/share | Create a hosted KYC link |
| [**getWhatsAppNumberInfo()**](WhatsAppPhoneNumbersApi.md#getWhatsAppNumberInfo) | **GET** /v1/whatsapp/number-info | Get number status |
| [**getWhatsAppNumberKycForm()**](WhatsAppPhoneNumbersApi.md#getWhatsAppNumberKycForm) | **GET** /v1/whatsapp/phone-numbers/kyc | Get KYC form spec |
| [**getWhatsAppNumberRemediation()**](WhatsAppPhoneNumbersApi.md#getWhatsAppNumberRemediation) | **GET** /v1/whatsapp/phone-numbers/{id}/remediate | Get declined requirements |
| [**getWhatsAppPhoneNumber()**](WhatsAppPhoneNumbersApi.md#getWhatsAppPhoneNumber) | **GET** /v1/whatsapp/phone-numbers/{phoneNumberId} | Get phone number |
| [**getWhatsAppPhoneNumbers()**](WhatsAppPhoneNumbersApi.md#getWhatsAppPhoneNumbers) | **GET** /v1/whatsapp/phone-numbers | List phone numbers |
| [**getWhatsAppPricingAnalytics()**](WhatsAppPhoneNumbersApi.md#getWhatsAppPricingAnalytics) | **GET** /v1/whatsapp/pricing-analytics | Get pricing analytics |
| [**listWhatsAppNumberCountries()**](WhatsAppPhoneNumbersApi.md#listWhatsAppNumberCountries) | **GET** /v1/whatsapp/phone-numbers/countries | List offerable number countries |
| [**moveWhatsAppNumberToProfile()**](WhatsAppPhoneNumbersApi.md#moveWhatsAppNumberToProfile) | **PATCH** /v1/whatsapp/phone-numbers/{id}/profile | Move a number to another profile |
| [**purchaseWhatsAppPhoneNumber()**](WhatsAppPhoneNumbersApi.md#purchaseWhatsAppPhoneNumber) | **POST** /v1/whatsapp/phone-numbers/purchase | Purchase phone number |
| [**releaseWhatsAppPhoneNumber()**](WhatsAppPhoneNumbersApi.md#releaseWhatsAppPhoneNumber) | **DELETE** /v1/whatsapp/phone-numbers/{phoneNumberId} | Release phone number |
| [**remediateWhatsAppNumber()**](WhatsAppPhoneNumbersApi.md#remediateWhatsAppNumber) | **POST** /v1/whatsapp/phone-numbers/{id}/remediate | Resubmit a declined number |
| [**searchAvailableWhatsAppNumbers()**](WhatsAppPhoneNumbersApi.md#searchAvailableWhatsAppNumbers) | **GET** /v1/whatsapp/phone-numbers/available | Search available numbers |
| [**submitWhatsAppNumberKyc()**](WhatsAppPhoneNumbersApi.md#submitWhatsAppNumberKyc) | **POST** /v1/whatsapp/phone-numbers/kyc | Submit KYC |
| [**uploadWhatsAppNumberKycDocument()**](WhatsAppPhoneNumbersApi.md#uploadWhatsAppNumberKycDocument) | **POST** /v1/whatsapp/phone-numbers/kyc/upload-document | Upload a KYC document |
| [**validateWhatsAppNumberKycAddress()**](WhatsAppPhoneNumbersApi.md#validateWhatsAppNumberKycAddress) | **POST** /v1/whatsapp/phone-numbers/kyc/validate-address | Pre-validate KYC address |


## `checkWhatsAppNumberAvailability()`

```php
checkWhatsAppNumberAvailability($country, $number_type, $sms): \Zernio\Model\CheckWhatsAppNumberAvailability200Response
```

Check country availability

Deprecated alias of `/v1/phone-numbers/availability`; same contract. New integrations should use that path.  A pre-purchase check, so you can warn BEFORE a customer invests in KYC (regulated review is async, 1-3 days). It tells you whether we have deliverable inventory, and what address the customer needs. Call this before starting the KYC form for regulated countries.  ### Address constraints  - `addressConstraint: geo`: the registered address MUST be in one of the returned `areas` (the only place we have stock). A different-area address passes pre-approval but the number can never be assigned. - `addressConstraint: country`: any in-country address works. - `addressConstraint: none`: field-only / instant country, no address.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$country = 'country_example'; // string | ISO-2 country code.
$number_type = 'number_type_example'; // string | Check a specific offered type (stock and address constraints are per type). Omitted = the country's default type.
$sms = True; // bool | Pass true when the buyer wants SMS: availability, areas, and areaOptions then describe the SMS-capable pool (an SMS purchase orders from it), not the wider voice-only pool.

try {
    $result = $apiInstance->checkWhatsAppNumberAvailability($country, $number_type, $sms);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->checkWhatsAppNumberAvailability: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **country** | **string**| ISO-2 country code. | |
| **number_type** | **string**| Check a specific offered type (stock and address constraints are per type). Omitted &#x3D; the country&#39;s default type. | [optional] |
| **sms** | **bool**| Pass true when the buyer wants SMS: availability, areas, and areaOptions then describe the SMS-capable pool (an SMS purchase orders from it), not the wider voice-only pool. | [optional] |

### Return type

[**\Zernio\Model\CheckWhatsAppNumberAvailability200Response**](../Model/CheckWhatsAppNumberAvailability200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createWhatsAppNumberKycLink()`

```php
createWhatsAppNumberKycLink($create_whats_app_number_kyc_link_request): \Zernio\Model\CreatePhoneNumberKycLink200Response
```

Create a hosted KYC link

Deprecated alias of `/v1/phone-numbers/kyc/share`; same contract. New integrations should use that path.  Creates a single-use, 7-day hosted KYC link that your end customer completes WITHOUT a Zernio login. Useful when the person who holds the ID and address is not your team.  They fill the regulated verification on a Zernio-hosted page; the number provisions under YOUR account once they submit. Only regulated (KYC) countries are valid: a country that does not require KYC returns 400.  ### Options  - White-label the page with `branding` (your company name, logo, brand color). - Supply `redirect_url` to send the end customer back to your own site after a successful submit (completion params are appended; see below). - Listen for the `whatsapp.number.kyc_submitted` webhook to react when the form is completed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_whats_app_number_kyc_link_request = new \Zernio\Model\CreateWhatsAppNumberKycLinkRequest(); // \Zernio\Model\CreateWhatsAppNumberKycLinkRequest

try {
    $result = $apiInstance->createWhatsAppNumberKycLink($create_whats_app_number_kyc_link_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->createWhatsAppNumberKycLink: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_whats_app_number_kyc_link_request** | [**\Zernio\Model\CreateWhatsAppNumberKycLinkRequest**](../Model/CreateWhatsAppNumberKycLinkRequest.md)|  | |

### Return type

[**\Zernio\Model\CreatePhoneNumberKycLink200Response**](../Model/CreatePhoneNumberKycLink200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWhatsAppNumberInfo()`

```php
getWhatsAppNumberInfo($account_id): \Zernio\Model\GetWhatsAppNumberInfo200Response
```

Get number status

Live snapshot of a connected number straight from Meta.  ### Phone-number node  - display number - display name + approval - quality rating - messaging-limit tier - throughput - official-business badge - connection status - health_status  ### Owning WhatsApp Business Account  - name - business verification - timezone - billing currency - health_status  ### Why live  It is fetched live because Meta updates quality/tier/name/health over time. The call also refreshes the cached values shown on the connection card.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | WhatsApp account ID

try {
    $result = $apiInstance->getWhatsAppNumberInfo($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->getWhatsAppNumberInfo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| WhatsApp account ID | |

### Return type

[**\Zernio\Model\GetWhatsAppNumberInfo200Response**](../Model/GetWhatsAppNumberInfo200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWhatsAppNumberKycForm()`

```php
getWhatsAppNumberKycForm($country, $profile_id): \Zernio\Model\GetWhatsAppNumberKycForm200Response
```

Get KYC form spec

Deprecated alias of `/v1/phone-numbers/kyc`; same contract. New integrations should use that path.  For a Tier 3/4 country, the fields the end customer must provide (Telnyx regulatory requirements) before a number can be ordered: text, date, address, or file (document) per requirement.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$country = 'country_example'; // string
$profile_id = 'profile_id_example'; // string | Profile the order is for. When given, `reusable.options` only lists verifications held by numbers on this profile. A key or team member limited to some profiles must pass it to get any options.

try {
    $result = $apiInstance->getWhatsAppNumberKycForm($country, $profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->getWhatsAppNumberKycForm: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **country** | **string**|  | |
| **profile_id** | **string**| Profile the order is for. When given, &#x60;reusable.options&#x60; only lists verifications held by numbers on this profile. A key or team member limited to some profiles must pass it to get any options. | [optional] |

### Return type

[**\Zernio\Model\GetWhatsAppNumberKycForm200Response**](../Model/GetWhatsAppNumberKycForm200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWhatsAppNumberRemediation()`

```php
getWhatsAppNumberRemediation($id): \Zernio\Model\GetWhatsAppNumberRemediation200Response
```

Get declined requirements

Deprecated alias of `/v1/phone-numbers/{id}/remediate`; same contract. New integrations should use that path.  For a number in `regulatory_declined`, returns ONLY the requirements the reviewer flagged declined, as a form spec (same shape as the KYC form GET).  The customer fixes only those, because Telnyx supports correcting a declined requirement group and re-submitting it (no new number/group).  Falls back to the full spec if the provider exposes no per-requirement flags.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | WhatsAppPhoneNumber id.

try {
    $result = $apiInstance->getWhatsAppNumberRemediation($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->getWhatsAppNumberRemediation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| WhatsAppPhoneNumber id. | |

### Return type

[**\Zernio\Model\GetWhatsAppNumberRemediation200Response**](../Model/GetWhatsAppNumberRemediation200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWhatsAppPhoneNumber()`

```php
getWhatsAppPhoneNumber($phone_number_id): \Zernio\Model\GetPhoneNumber200Response
```

Get phone number

Deprecated alias of `/v1/phone-numbers/{id}`; same contract. New integrations should use that path.  Retrieve the current status of a purchased phone number. Poll this to track:  - Meta pre-verification (US sync path) - for regulated (Tier 3/4) numbers, the async lifecycle: pending_regulatory → active (or regulatory_declined)  When a regulated number has an Onfido ID step, `onfidoVerificationUrl` appears here once the order is placed. Forward it to the end user.  Or subscribe to the whatsapp.number.* webhooks instead of polling.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$phone_number_id = 'phone_number_id_example'; // string | Phone number record ID

try {
    $result = $apiInstance->getWhatsAppPhoneNumber($phone_number_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->getWhatsAppPhoneNumber: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **phone_number_id** | **string**| Phone number record ID | |

### Return type

[**\Zernio\Model\GetPhoneNumber200Response**](../Model/GetPhoneNumber200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWhatsAppPhoneNumbers()`

```php
getWhatsAppPhoneNumbers($status, $profile_id): \Zernio\Model\ListPhoneNumbers200Response
```

List phone numbers

Deprecated alias of `/v1/phone-numbers`; same contract. New integrations should use that path.  List all WhatsApp phone numbers purchased by the authenticated user. By default, released numbers are excluded. Connected (bring-your-own) numbers are returned in the separate `connected` array. They are not billed and have no provisioning lifecycle.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$status = 'status_example'; // string | Filter by status. By default, released numbers are excluded.  - `status=pending_regulatory` returns the \"provisioning\" view: numbers still in review PLUS ones declined in the last 30 days, so a failed registration surfaces (with `regulatoryDeclineReason`) instead of disappearing. Re-submit declined numbers via POST /v1/whatsapp/phone-numbers/{id}/remediate. - `verifying`: the short-lived state after the number is provisioned on our side while WhatsApp confirms the activation code. Not billed until it reaches `active`.
$profile_id = 'profile_id_example'; // string | Filter by profile

try {
    $result = $apiInstance->getWhatsAppPhoneNumbers($status, $profile_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->getWhatsAppPhoneNumbers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **status** | **string**| Filter by status. By default, released numbers are excluded.  - &#x60;status&#x3D;pending_regulatory&#x60; returns the \&quot;provisioning\&quot; view: numbers still in review PLUS ones declined in the last 30 days, so a failed registration surfaces (with &#x60;regulatoryDeclineReason&#x60;) instead of disappearing. Re-submit declined numbers via POST /v1/whatsapp/phone-numbers/{id}/remediate. - &#x60;verifying&#x60;: the short-lived state after the number is provisioned on our side while WhatsApp confirms the activation code. Not billed until it reaches &#x60;active&#x60;. | [optional] |
| **profile_id** | **string**| Filter by profile | [optional] |

### Return type

[**\Zernio\Model\ListPhoneNumbers200Response**](../Model/ListPhoneNumbers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWhatsAppPricingAnalytics()`

```php
getWhatsAppPricingAnalytics($account_id, $start, $end, $granularity, $dimensions, $metric_types, $pricing_types, $pricing_categories, $country_codes): \Zernio\Model\GetWhatsAppPricingAnalytics200Response
```

Get pricing analytics

Message volume and approximate cost for one connected WhatsApp number. Read live from Meta's `pricing_analytics` on the WhatsApp Business Account and scoped to that account's phone number.  Meta withholds the cost of most numbers connected through Embedded Signup. `cost` is then null, and a query with COST in `metricTypes` can be refused with a 400.  Meta's figures are approximate and can lag; Meta bills from its own invoice.  Meta limits how far back and how fine the data goes (for example HALF_HOUR only over short ranges), and answers out-of-range requests with an error.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | WhatsApp account ID
$start = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Range start, ISO 8601 date or date-time.
$end = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Range end, ISO 8601 date or date-time. Must be after start.
$granularity = 'granularity_example'; // string | Size of each data point. Use DAILY for short or month-to-date ranges.  Meta refuses MONTHLY when the range is too short for a monthly bucket (for example a range that starts at the beginning of the current month and ends today). That is a 400 with `param: granularity` and Meta's reason in `error`.
$dimensions = PRICING_CATEGORY,COUNTRY; // string | Comma-separated breakdowns: COUNTRY, PHONE, PRICING_CATEGORY, PRICING_TYPE, TIER. Without it each data point is a total for the interval.
$metric_types = COST,VOLUME; // string | Comma-separated: COST, VOLUME. Defaults to both.
$pricing_types = REGULAR; // string | Comma-separated filter: REGULAR, FREE_CUSTOMER_SERVICE, FREE_ENTRY_POINT.
$pricing_categories = MARKETING,UTILITY; // string | Comma-separated filter of Meta pricing categories, for example MARKETING, MARKETING_LITE, UTILITY, AUTHENTICATION, AUTHENTICATION_INTERNATIONAL, SERVICE, REFERRAL_CONVERSION.
$country_codes = ES,MX; // string | Comma-separated ISO 3166-1 alpha-2 country codes to filter on.

try {
    $result = $apiInstance->getWhatsAppPricingAnalytics($account_id, $start, $end, $granularity, $dimensions, $metric_types, $pricing_types, $pricing_categories, $country_codes);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->getWhatsAppPricingAnalytics: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| WhatsApp account ID | |
| **start** | **\DateTime**| Range start, ISO 8601 date or date-time. | |
| **end** | **\DateTime**| Range end, ISO 8601 date or date-time. Must be after start. | |
| **granularity** | **string**| Size of each data point. Use DAILY for short or month-to-date ranges.  Meta refuses MONTHLY when the range is too short for a monthly bucket (for example a range that starts at the beginning of the current month and ends today). That is a 400 with &#x60;param: granularity&#x60; and Meta&#39;s reason in &#x60;error&#x60;. | |
| **dimensions** | **string**| Comma-separated breakdowns: COUNTRY, PHONE, PRICING_CATEGORY, PRICING_TYPE, TIER. Without it each data point is a total for the interval. | [optional] |
| **metric_types** | **string**| Comma-separated: COST, VOLUME. Defaults to both. | [optional] |
| **pricing_types** | **string**| Comma-separated filter: REGULAR, FREE_CUSTOMER_SERVICE, FREE_ENTRY_POINT. | [optional] |
| **pricing_categories** | **string**| Comma-separated filter of Meta pricing categories, for example MARKETING, MARKETING_LITE, UTILITY, AUTHENTICATION, AUTHENTICATION_INTERNATIONAL, SERVICE, REFERRAL_CONVERSION. | [optional] |
| **country_codes** | **string**| Comma-separated ISO 3166-1 alpha-2 country codes to filter on. | [optional] |

### Return type

[**\Zernio\Model\GetWhatsAppPricingAnalytics200Response**](../Model/GetWhatsAppPricingAnalytics200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listWhatsAppNumberCountries()`

```php
listWhatsAppNumberCountries(): \Zernio\Model\ListWhatsAppNumberCountries200Response
```

List offerable number countries

Deprecated alias of `/v1/phone-numbers/countries`; same contract. New integrations should use that path.  The WhatsApp number countries available to purchase, each with its flat monthly price (cents), regulatory tier, whether it needs end-user KYC (Tier 3/4), and whether outbound calling is available (not BIC-blocked). Drives the country picker. Tier-4 countries appear only when enabled.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listWhatsAppNumberCountries();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->listWhatsAppNumberCountries: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\ListWhatsAppNumberCountries200Response**](../Model/ListWhatsAppNumberCountries200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `moveWhatsAppNumberToProfile()`

```php
moveWhatsAppNumberToProfile($id, $move_whats_app_number_to_profile_request): \Zernio\Model\MoveWhatsAppNumberToProfile200Response
```

Move a number to another profile

Move a provisioned number to a different profile.  A number is not a single record. These all carry a profileId, and this endpoint moves them together:  - the number itself - hidden telephony owner accounts (platform `phone`, plus `sms` when SMS is enabled) - the `whatsapp` account, once WhatsApp is connected  ### Why not `PATCH /v1/accounts/{accountId}`  That endpoint moves the account only and leaves the number itself pinned to its original profile, which splits the number across two profiles.  Connecting a Zernio-provisioned number from any profile but its own is rejected with a `409` (`WHATSAPP_NUMBER_PINNED_TO_PROFILE`). This endpoint is how you re-home the number first, so it can then be connected from the new profile.  ### Notes  - `id` is the number record id from `GET /v1/phone-numbers`, not an account id. - The destination profile may already hold other numbers.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | WhatsAppPhoneNumber id.
$move_whats_app_number_to_profile_request = new \Zernio\Model\MoveWhatsAppNumberToProfileRequest(); // \Zernio\Model\MoveWhatsAppNumberToProfileRequest

try {
    $result = $apiInstance->moveWhatsAppNumberToProfile($id, $move_whats_app_number_to_profile_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->moveWhatsAppNumberToProfile: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| WhatsAppPhoneNumber id. | |
| **move_whats_app_number_to_profile_request** | [**\Zernio\Model\MoveWhatsAppNumberToProfileRequest**](../Model/MoveWhatsAppNumberToProfileRequest.md)|  | |

### Return type

[**\Zernio\Model\MoveWhatsAppNumberToProfile200Response**](../Model/MoveWhatsAppNumberToProfile200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `purchaseWhatsAppPhoneNumber()`

```php
purchaseWhatsAppPhoneNumber($purchase_whats_app_phone_number_request): \Zernio\Model\PurchaseWhatsAppPhoneNumber200Response
```

Purchase phone number

Deprecated alias of `/v1/phone-numbers/purchase`; same contract. New integrations should use that path.  Requires usage-based billing (the Usage plan). The maximum number of phone numbers is determined by the user's plan.  ### Payment-first purchase  The system provisions a number and auto-assigns it, unless you pass `phoneNumber` to buy one exact number from `GET /v1/phone-numbers/available`.  With usage-based billing active and a payment method on file, the number provisions inline and bills per month on your usage-based invoice (there is no checkout redirect).  - No payment method on file returns `402 PAYMENT_REQUIRED`. - A regulated country returns `202` with `status: \"kyc_required\"` and a `kycUrl`.  ### Price  The monthly price is the one `GET /v1/phone-numbers/countries` quotes for that country and `numberType` at the time of purchase. It is stamped on the number: later rate-card changes never move a number you already own.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$purchase_whats_app_phone_number_request = {"profileId":"507f1f77bcf86cd799439011","country":"DE"}; // \Zernio\Model\PurchaseWhatsAppPhoneNumberRequest

try {
    $result = $apiInstance->purchaseWhatsAppPhoneNumber($purchase_whats_app_phone_number_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->purchaseWhatsAppPhoneNumber: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **purchase_whats_app_phone_number_request** | [**\Zernio\Model\PurchaseWhatsAppPhoneNumberRequest**](../Model/PurchaseWhatsAppPhoneNumberRequest.md)|  | |

### Return type

[**\Zernio\Model\PurchaseWhatsAppPhoneNumber200Response**](../Model/PurchaseWhatsAppPhoneNumber200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `releaseWhatsAppPhoneNumber()`

```php
releaseWhatsAppPhoneNumber($phone_number_id): \Zernio\Model\ReleasePhoneNumber200Response
```

Release phone number

Deprecated alias of `/v1/phone-numbers/{id}`; same contract. New integrations should use that path.  Release a purchased phone number. This will: 1. Disconnect any linked WhatsApp account 2. Decrement the Stripe subscription quantity (or cancel if last number) 3. Release the number from Telnyx 4. Mark the number as released

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$phone_number_id = 'phone_number_id_example'; // string | Phone number record ID

try {
    $result = $apiInstance->releaseWhatsAppPhoneNumber($phone_number_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->releaseWhatsAppPhoneNumber: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **phone_number_id** | **string**| Phone number record ID | |

### Return type

[**\Zernio\Model\ReleasePhoneNumber200Response**](../Model/ReleasePhoneNumber200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `remediateWhatsAppNumber()`

```php
remediateWhatsAppNumber($id, $remediate_phone_number_request): \Zernio\Model\RemediatePhoneNumber200Response
```

Resubmit a declined number

Deprecated alias of `/v1/phone-numbers/{id}/remediate`; same contract. New integrations should use that path.  Submit corrected values/documents for the declined requirement(s). We PATCH them onto the SAME requirement group and re-submit it for approval; the number goes `regulatory_declined` → `pending_regulatory`. No new number and no new billing. Body shape matches the KYC submit (values / documents / address). Send only the corrected fields.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string
$remediate_phone_number_request = new \Zernio\Model\RemediatePhoneNumberRequest(); // \Zernio\Model\RemediatePhoneNumberRequest

try {
    $result = $apiInstance->remediateWhatsAppNumber($id, $remediate_phone_number_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->remediateWhatsAppNumber: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **remediate_phone_number_request** | [**\Zernio\Model\RemediatePhoneNumberRequest**](../Model/RemediatePhoneNumberRequest.md)|  | |

### Return type

[**\Zernio\Model\RemediatePhoneNumber200Response**](../Model/RemediatePhoneNumber200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `searchAvailableWhatsAppNumbers()`

```php
searchAvailableWhatsAppNumbers($country, $number_type, $area_code, $type, $prefix, $locality, $contains, $limit): \Zernio\Model\SearchAvailableWhatsAppNumbers200Response
```

Search available numbers

Deprecated alias of `/v1/phone-numbers/available`; same contract. New integrations should use that path.  Search the provider's inventory for numbers available to purchase in a country (default US). Optional filters narrow the results. The country must be offerable (see GET /v1/whatsapp/phone-numbers/countries).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$country = 'US'; // string
$number_type = 'number_type_example'; // string | Number type; defaults to the country's WhatsApp-safe type (the same name as on purchase, availability and kyc)
$area_code = 'area_code_example'; // string | Area code or national dialing code the number must start with, e.g. 415 or 91
$type = 'type_example'; // string | Alias of numberType, kept for existing callers
$prefix = 'prefix_example'; // string | Alias of areaCode, kept for existing callers
$locality = 'locality_example'; // string | A city name, matched against the numbering plan (accents and common aliases allowed) and searched by that city's area codes; a name no city of the plan matches returns no numbers. `areaCode` takes a city name too.
$contains = 'contains_example'; // string | Pattern to match within the number
$limit = 20; // int

try {
    $result = $apiInstance->searchAvailableWhatsAppNumbers($country, $number_type, $area_code, $type, $prefix, $locality, $contains, $limit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->searchAvailableWhatsAppNumbers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **country** | **string**|  | [optional] [default to &#39;US&#39;] |
| **number_type** | **string**| Number type; defaults to the country&#39;s WhatsApp-safe type (the same name as on purchase, availability and kyc) | [optional] |
| **area_code** | **string**| Area code or national dialing code the number must start with, e.g. 415 or 91 | [optional] |
| **type** | **string**| Alias of numberType, kept for existing callers | [optional] |
| **prefix** | **string**| Alias of areaCode, kept for existing callers | [optional] |
| **locality** | **string**| A city name, matched against the numbering plan (accents and common aliases allowed) and searched by that city&#39;s area codes; a name no city of the plan matches returns no numbers. &#x60;areaCode&#x60; takes a city name too. | [optional] |
| **contains** | **string**| Pattern to match within the number | [optional] |
| **limit** | **int**|  | [optional] [default to 20] |

### Return type

[**\Zernio\Model\SearchAvailableWhatsAppNumbers200Response**](../Model/SearchAvailableWhatsAppNumbers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `submitWhatsAppNumberKyc()`

```php
submitWhatsAppNumberKyc($submit_whats_app_number_kyc_request): \Zernio\Model\SubmitPhoneNumberKyc200Response
```

Submit KYC

Deprecated alias of `/v1/phone-numbers/kyc`; same contract. New integrations should use that path.  Submit the end customer's KYC (textual values, uploaded documents, address) for a Tier 3/4 country. Documents are streamed straight to the number provider and are not stored by Zernio.  ### What happens on submit  1. Zernio builds and submits a regulatory requirement group and claims a pending_regulatory slot. 2. The number is ordered + activated once the provider approves (asynchronous).  A customer may hold several same-country numbers in review at once. A double-submit of the SAME attempt is deduped via `submissionId`.  ### ID-card documents  Carriers commonly require BOTH sides: combine the front and back into a single file before uploading (the dashboard does this automatically). A one-sided ID is a common decline reason; fix it via POST /v1/whatsapp/phone-numbers/{id}/remediate.  ### Check availability first  Before submitting, call GET /v1/whatsapp/phone-numbers/availability to check the country has deliverable inventory and, for geographic-match countries, which area the address must be in. Otherwise the submission can pass review yet never be assignable a number.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$submit_whats_app_number_kyc_request = new \Zernio\Model\SubmitWhatsAppNumberKycRequest(); // \Zernio\Model\SubmitWhatsAppNumberKycRequest

try {
    $result = $apiInstance->submitWhatsAppNumberKyc($submit_whats_app_number_kyc_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->submitWhatsAppNumberKyc: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **submit_whats_app_number_kyc_request** | [**\Zernio\Model\SubmitWhatsAppNumberKycRequest**](../Model/SubmitWhatsAppNumberKycRequest.md)|  | |

### Return type

[**\Zernio\Model\SubmitPhoneNumberKyc200Response**](../Model/SubmitPhoneNumberKyc200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `uploadWhatsAppNumberKycDocument()`

```php
uploadWhatsAppNumberKycDocument($x_filename, $body): \Zernio\Model\UploadPhoneNumberKycDocument200Response
```

Upload a KYC document

Deprecated alias of `/v1/phone-numbers/kyc/upload-document`; same contract. New integrations should use that path.  Upload ONE document and get back its provider document id, to reference from POST /v1/whatsapp/phone-numbers/kyc via `documents[].documentId`.  ### Request format  - Send the RAW file bytes as the request body (not base64). - Put the filename in the `X-Filename` header. - Uploading documents one-per-request keeps each request under the ~4.5MB body limit.  The document streams straight to the number provider and is not stored by Zernio.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$x_filename = 'x_filename_example'; // string | URL-encoded original filename.
$body = '/path/to/file.txt'; // \SplFileObject

try {
    $result = $apiInstance->uploadWhatsAppNumberKycDocument($x_filename, $body);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->uploadWhatsAppNumberKycDocument: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **x_filename** | **string**| URL-encoded original filename. | |
| **body** | **\SplFileObject****\SplFileObject**|  | |

### Return type

[**\Zernio\Model\UploadPhoneNumberKycDocument200Response**](../Model/UploadPhoneNumberKycDocument200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/octet-stream`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `validateWhatsAppNumberKycAddress()`

```php
validateWhatsAppNumberKycAddress($validate_phone_number_kyc_address_request): \Zernio\Model\ValidatePhoneNumberKycAddress200Response
```

Pre-validate KYC address

Deprecated alias of `/v1/phone-numbers/kyc/validate-address`; same contract. New integrations should use that path.  Optional early check for the address step of a Tier 4 (end-user identity) registration. It validates a postal address for deliverability BEFORE the full KYC submit, so it can be corrected before any documents are uploaded.  The full submit (POST /v1/whatsapp/phone-numbers/kyc) re-validates the address, so this call is purely a fast feedback path and skipping it is safe.  - Only the postal address is sent (no documents, no gov-ID fields). - A region (`administrative_area`) is required by the validator. When it is omitted the pre-check is skipped and `{ ok: true, skipped: true }` is returned (the final submit still validates).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\WhatsAppPhoneNumbersApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$validate_phone_number_kyc_address_request = new \Zernio\Model\ValidatePhoneNumberKycAddressRequest(); // \Zernio\Model\ValidatePhoneNumberKycAddressRequest

try {
    $result = $apiInstance->validateWhatsAppNumberKycAddress($validate_phone_number_kyc_address_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling WhatsAppPhoneNumbersApi->validateWhatsAppNumberKycAddress: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **validate_phone_number_kyc_address_request** | [**\Zernio\Model\ValidatePhoneNumberKycAddressRequest**](../Model/ValidatePhoneNumberKycAddressRequest.md)|  | |

### Return type

[**\Zernio\Model\ValidatePhoneNumberKycAddress200Response**](../Model/ValidatePhoneNumberKycAddress200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
