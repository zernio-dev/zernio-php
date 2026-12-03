# Zernio\AccountSettingsApi



All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**blockFacebookUser()**](AccountSettingsApi.md#blockFacebookUser) | **POST** /v1/accounts/{accountId}/facebook-blocked-users | Block a person on a Facebook Page |
| [**deleteInstagramIceBreakers()**](AccountSettingsApi.md#deleteInstagramIceBreakers) | **DELETE** /v1/accounts/{accountId}/instagram-ice-breakers | Delete IG ice breakers |
| [**deleteMessengerGetStarted()**](AccountSettingsApi.md#deleteMessengerGetStarted) | **DELETE** /v1/accounts/{accountId}/messenger-get-started | Delete FB Get Started button |
| [**deleteMessengerGreeting()**](AccountSettingsApi.md#deleteMessengerGreeting) | **DELETE** /v1/accounts/{accountId}/messenger-greeting | Delete FB greeting text |
| [**deleteMessengerIceBreakers()**](AccountSettingsApi.md#deleteMessengerIceBreakers) | **DELETE** /v1/accounts/{accountId}/messenger-ice-breakers | Delete FB ice breakers |
| [**deleteMessengerMenu()**](AccountSettingsApi.md#deleteMessengerMenu) | **DELETE** /v1/accounts/{accountId}/messenger-menu | Delete persistent menu |
| [**deleteTelegramCommands()**](AccountSettingsApi.md#deleteTelegramCommands) | **DELETE** /v1/accounts/{accountId}/telegram-commands | Delete TG bot commands |
| [**getFacebookPageImages()**](AccountSettingsApi.md#getFacebookPageImages) | **GET** /v1/accounts/{accountId}/facebook-page-images | Get a Facebook Page&#39;s profile picture and cover |
| [**getFacebookPageInfo()**](AccountSettingsApi.md#getFacebookPageInfo) | **GET** /v1/accounts/{accountId}/facebook-page-info | Get a Facebook Page&#39;s public info |
| [**getInstagramIceBreakers()**](AccountSettingsApi.md#getInstagramIceBreakers) | **GET** /v1/accounts/{accountId}/instagram-ice-breakers | Get IG ice breakers |
| [**getMessengerGetStarted()**](AccountSettingsApi.md#getMessengerGetStarted) | **GET** /v1/accounts/{accountId}/messenger-get-started | Get FB Get Started button |
| [**getMessengerGreeting()**](AccountSettingsApi.md#getMessengerGreeting) | **GET** /v1/accounts/{accountId}/messenger-greeting | Get FB greeting text |
| [**getMessengerIceBreakers()**](AccountSettingsApi.md#getMessengerIceBreakers) | **GET** /v1/accounts/{accountId}/messenger-ice-breakers | Get FB ice breakers |
| [**getMessengerMenu()**](AccountSettingsApi.md#getMessengerMenu) | **GET** /v1/accounts/{accountId}/messenger-menu | Get persistent menu |
| [**getTelegramCommands()**](AccountSettingsApi.md#getTelegramCommands) | **GET** /v1/accounts/{accountId}/telegram-commands | Get TG bot commands |
| [**getWechatServerConfig()**](AccountSettingsApi.md#getWechatServerConfig) | **GET** /v1/accounts/{accountId}/wechat-server-config | Get WeChat server config |
| [**listFacebookAlbums()**](AccountSettingsApi.md#listFacebookAlbums) | **GET** /v1/accounts/{accountId}/facebook-albums | List a Facebook Page&#39;s photo albums |
| [**listFacebookBlockedUsers()**](AccountSettingsApi.md#listFacebookBlockedUsers) | **GET** /v1/accounts/{accountId}/facebook-blocked-users | List the people blocked on a Facebook Page |
| [**setInstagramIceBreakers()**](AccountSettingsApi.md#setInstagramIceBreakers) | **PUT** /v1/accounts/{accountId}/instagram-ice-breakers | Set IG ice breakers |
| [**setMessengerGetStarted()**](AccountSettingsApi.md#setMessengerGetStarted) | **PUT** /v1/accounts/{accountId}/messenger-get-started | Set FB Get Started button |
| [**setMessengerGreeting()**](AccountSettingsApi.md#setMessengerGreeting) | **PUT** /v1/accounts/{accountId}/messenger-greeting | Set FB greeting text |
| [**setMessengerIceBreakers()**](AccountSettingsApi.md#setMessengerIceBreakers) | **PUT** /v1/accounts/{accountId}/messenger-ice-breakers | Set FB ice breakers |
| [**setMessengerMenu()**](AccountSettingsApi.md#setMessengerMenu) | **PUT** /v1/accounts/{accountId}/messenger-menu | Set persistent menu |
| [**setTelegramCommands()**](AccountSettingsApi.md#setTelegramCommands) | **PUT** /v1/accounts/{accountId}/telegram-commands | Set TG bot commands |
| [**unblockFacebookUser()**](AccountSettingsApi.md#unblockFacebookUser) | **DELETE** /v1/accounts/{accountId}/facebook-blocked-users | Unblock a person on a Facebook Page |
| [**updateFacebookPageImages()**](AccountSettingsApi.md#updateFacebookPageImages) | **PATCH** /v1/accounts/{accountId}/facebook-page-images | Set a Facebook Page&#39;s profile picture or cover |
| [**updateFacebookPageInfo()**](AccountSettingsApi.md#updateFacebookPageInfo) | **PATCH** /v1/accounts/{accountId}/facebook-page-info | Update a Facebook Page&#39;s public info |


## `blockFacebookUser()`

```php
blockFacebookUser($account_id, $facebook_blocked_user_ref): \Zernio\Model\BlockFacebookUser200Response
```

Block a person on a Facebook Page

Blocks one person on the Page selected on a `facebook` account. Send `psid` for a Messenger contact (the participant id of a Facebook inbox conversation) or `userId` for a page-scoped user id or a Page id, never both.  `blocked` is Meta's answer for the id. Meta refuses to block someone again too soon after unblocking them, and caps how many people a Page can block: both come back as `platform_api_error`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Facebook account.
$facebook_blocked_user_ref = {"psid":"6123456789012345"}; // \Zernio\Model\FacebookBlockedUserRef

try {
    $result = $apiInstance->blockFacebookUser($account_id, $facebook_blocked_user_ref);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->blockFacebookUser: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Facebook account. | |
| **facebook_blocked_user_ref** | [**\Zernio\Model\FacebookBlockedUserRef**](../Model/FacebookBlockedUserRef.md)|  | |

### Return type

[**\Zernio\Model\BlockFacebookUser200Response**](../Model/BlockFacebookUser200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteInstagramIceBreakers()`

```php
deleteInstagramIceBreakers($account_id)
```

Delete IG ice breakers

Removes the ice breaker questions from an Instagram account's Messenger experience.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $apiInstance->deleteInstagramIceBreakers($account_id);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->deleteInstagramIceBreakers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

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

## `deleteMessengerGetStarted()`

```php
deleteMessengerGetStarted($account_id): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Delete FB Get Started button

Remove the Get Started button. Meta refuses while a persistent menu is set, so delete the menu first.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->deleteMessengerGetStarted($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->deleteMessengerGetStarted: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\UpdateYoutubeDefaultPlaylist200Response**](../Model/UpdateYoutubeDefaultPlaylist200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteMessengerGreeting()`

```php
deleteMessengerGreeting($account_id): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Delete FB greeting text

Remove the greeting text from every locale.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->deleteMessengerGreeting($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->deleteMessengerGreeting: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\UpdateYoutubeDefaultPlaylist200Response**](../Model/UpdateYoutubeDefaultPlaylist200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteMessengerIceBreakers()`

```php
deleteMessengerIceBreakers($account_id): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Delete FB ice breakers

Remove the ice breakers from every locale.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->deleteMessengerIceBreakers($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->deleteMessengerIceBreakers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\UpdateYoutubeDefaultPlaylist200Response**](../Model/UpdateYoutubeDefaultPlaylist200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteMessengerMenu()`

```php
deleteMessengerMenu($account_id)
```

Delete persistent menu

Removes the persistent menu from this Facebook Messenger or Instagram account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $apiInstance->deleteMessengerMenu($account_id);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->deleteMessengerMenu: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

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

## `deleteTelegramCommands()`

```php
deleteTelegramCommands($account_id)
```

Delete TG bot commands

Clears all bot commands configured for a Telegram bot account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $apiInstance->deleteTelegramCommands($account_id);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->deleteTelegramCommands: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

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

## `getFacebookPageImages()`

```php
getFacebookPageImages($account_id): \Zernio\Model\FacebookPageImages
```

Get a Facebook Page's profile picture and cover

Returns the profile picture and cover photo of the Page selected on a `facebook` account, as Meta returns them from the Page node. Image URLs are temporary Facebook CDN links.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Facebook account.

try {
    $result = $apiInstance->getFacebookPageImages($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->getFacebookPageImages: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Facebook account. | |

### Return type

[**\Zernio\Model\FacebookPageImages**](../Model/FacebookPageImages.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getFacebookPageInfo()`

```php
getFacebookPageInfo($account_id): \Zernio\Model\FacebookPageInfo
```

Get a Facebook Page's public info

Returns the public info of the Page selected on a `facebook` account: about, description, website, phone, emails and opening hours, as Meta returns them from the Page node. Text fields the Page never filled come back as null.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Facebook account.

try {
    $result = $apiInstance->getFacebookPageInfo($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->getFacebookPageInfo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Facebook account. | |

### Return type

[**\Zernio\Model\FacebookPageInfo**](../Model/FacebookPageInfo.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInstagramIceBreakers()`

```php
getInstagramIceBreakers($account_id): \Zernio\Model\GetMessengerMenu200Response
```

Get IG ice breakers

Get the ice breaker configuration for an Instagram account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getInstagramIceBreakers($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->getInstagramIceBreakers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetMessengerMenu200Response**](../Model/GetMessengerMenu200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMessengerGetStarted()`

```php
getMessengerGetStarted($account_id): \Zernio\Model\GetMessengerGetStarted200Response
```

Get FB Get Started button

Get the Get Started button payload for a Facebook Messenger account. `data` is null when the page has none.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getMessengerGetStarted($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->getMessengerGetStarted: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetMessengerGetStarted200Response**](../Model/GetMessengerGetStarted200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMessengerGreeting()`

```php
getMessengerGreeting($account_id): \Zernio\Model\GetMessengerGreeting200Response
```

Get FB greeting text

Get the greeting text a Facebook page shows on its Messenger welcome screen, one entry per locale. `data` is empty when the page has none.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getMessengerGreeting($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->getMessengerGreeting: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetMessengerGreeting200Response**](../Model/GetMessengerGreeting200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMessengerIceBreakers()`

```php
getMessengerIceBreakers($account_id): \Zernio\Model\GetMessengerIceBreakers200Response
```

Get FB ice breakers

Get the ice breakers (FAQ questions shown when a person opens a new Messenger thread) for a Facebook page, one entry per locale. Instagram ice breakers live at /v1/accounts/{accountId}/instagram-ice-breakers.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getMessengerIceBreakers($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->getMessengerIceBreakers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetMessengerIceBreakers200Response**](../Model/GetMessengerIceBreakers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMessengerMenu()`

```php
getMessengerMenu($account_id): \Zernio\Model\GetMessengerMenu200Response
```

Get persistent menu

Get the persistent menu configuration for a Facebook Messenger or Instagram account. Instagram accounts connected through Facebook Login are read through their linked Page (Meta's `platform=instagram`), Instagram Login accounts through the Instagram API.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getMessengerMenu($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->getMessengerMenu: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetMessengerMenu200Response**](../Model/GetMessengerMenu200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTelegramCommands()`

```php
getTelegramCommands($account_id): \Zernio\Model\GetTelegramCommands200Response
```

Get TG bot commands

Get the bot commands configuration for a Telegram account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getTelegramCommands($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->getTelegramCommands: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetTelegramCommands200Response**](../Model/GetTelegramCommands200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWechatServerConfig()`

```php
getWechatServerConfig($account_id): \Zernio\Model\GetWechatServerConfig200Response
```

Get WeChat server config

Returns the Server URL, Token and EncodingAESKey of a connected WeChat Official Account: the same values the connect response carries, for pasting into Server Configuration in the Official Accounts Platform (Safe mode). The AppSecret is never returned.  Needs write access from a session or an API key: read-only team members, read-only API keys and OAuth access tokens get 403.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getWechatServerConfig($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->getWechatServerConfig: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetWechatServerConfig200Response**](../Model/GetWechatServerConfig200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listFacebookAlbums()`

```php
listFacebookAlbums($account_id, $limit, $cursor): \Zernio\Model\ListFacebookAlbums200Response
```

List a Facebook Page's photo albums

Returns the photo albums of the Page selected on a `facebook` account, as Meta returns them from the Page's `albums` edge.  Cursor-paginated: pass `nextCursor` from the previous response as `cursor` to read the next page. `nextCursor` is null when there are no more pages. Meta does not say whether a page is the last one, so the final page can come back empty with `nextCursor` null.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Facebook account.
$limit = 25; // int | Page size.
$cursor = 'cursor_example'; // string | The `nextCursor` of the previous page.

try {
    $result = $apiInstance->listFacebookAlbums($account_id, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->listFacebookAlbums: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Facebook account. | |
| **limit** | **int**| Page size. | [optional] [default to 25] |
| **cursor** | **string**| The &#x60;nextCursor&#x60; of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListFacebookAlbums200Response**](../Model/ListFacebookAlbums200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listFacebookBlockedUsers()`

```php
listFacebookBlockedUsers($account_id, $limit, $cursor): \Zernio\Model\ListFacebookBlockedUsers200Response
```

List the people blocked on a Facebook Page

Returns the people blocked on the Page selected on a `facebook` account, as Meta returns them from the Page's `blocked` edge.  Cursor-paginated: pass `nextCursor` from the previous response as `cursor` to read the next page. `nextCursor` is null when there are no more pages.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Facebook account.
$limit = 25; // int | Page size.
$cursor = 'cursor_example'; // string | The `nextCursor` of the previous page.

try {
    $result = $apiInstance->listFacebookBlockedUsers($account_id, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->listFacebookBlockedUsers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Facebook account. | |
| **limit** | **int**| Page size. | [optional] [default to 25] |
| **cursor** | **string**| The &#x60;nextCursor&#x60; of the previous page. | [optional] |

### Return type

[**\Zernio\Model\ListFacebookBlockedUsers200Response**](../Model/ListFacebookBlockedUsers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setInstagramIceBreakers()`

```php
setInstagramIceBreakers($account_id, $set_instagram_ice_breakers_request)
```

Set IG ice breakers

Set ice breakers for an Instagram account. Max 4 ice breakers, question max 80 chars.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$set_instagram_ice_breakers_request = new \Zernio\Model\SetInstagramIceBreakersRequest(); // \Zernio\Model\SetInstagramIceBreakersRequest

try {
    $apiInstance->setInstagramIceBreakers($account_id, $set_instagram_ice_breakers_request);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->setInstagramIceBreakers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **set_instagram_ice_breakers_request** | [**\Zernio\Model\SetInstagramIceBreakersRequest**](../Model/SetInstagramIceBreakersRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setMessengerGetStarted()`

```php
setMessengerGetStarted($account_id, $set_messenger_get_started_request): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Set FB Get Started button

Set the Get Started button shown on a Facebook page's Messenger welcome screen. Meta requires it before a persistent menu can be set.  Tapping it sends a postback with `payload`, which arrives as a `message.received` webhook carrying it in `metadata.postbackPayload`.  Use `zernio:workflow:<workflowId>` to start a workflow on the tap; the workflow must be active on this account and profile.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$set_messenger_get_started_request = {"payload":"zernio:workflow:5190ac0343606395fce014b0"}; // \Zernio\Model\SetMessengerGetStartedRequest

try {
    $result = $apiInstance->setMessengerGetStarted($account_id, $set_messenger_get_started_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->setMessengerGetStarted: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **set_messenger_get_started_request** | [**\Zernio\Model\SetMessengerGetStartedRequest**](../Model/SetMessengerGetStartedRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateYoutubeDefaultPlaylist200Response**](../Model/UpdateYoutubeDefaultPlaylist200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setMessengerGreeting()`

```php
setMessengerGreeting($account_id, $set_messenger_greeting_request): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Set FB greeting text

Set the greeting text on a Facebook page's Messenger welcome screen (Meta's `greeting` Messenger Profile field). One entry must use locale `default`; add more for other locales. Meta personalises `{{user_first_name}}`, `{{user_last_name}}` and `{{user_full_name}}`. Replaces every locale already set.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$set_messenger_greeting_request = {"greeting":[{"locale":"default","text":"Hi {{user_first_name}}, how can we help?"},{"locale":"es_ES","text":"Hola {{user_first_name}}, en que te ayudamos?"}]}; // \Zernio\Model\SetMessengerGreetingRequest

try {
    $result = $apiInstance->setMessengerGreeting($account_id, $set_messenger_greeting_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->setMessengerGreeting: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **set_messenger_greeting_request** | [**\Zernio\Model\SetMessengerGreetingRequest**](../Model/SetMessengerGreetingRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateYoutubeDefaultPlaylist200Response**](../Model/UpdateYoutubeDefaultPlaylist200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setMessengerIceBreakers()`

```php
setMessengerIceBreakers($account_id, $set_messenger_ice_breakers_request): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Set FB ice breakers

Set up to 4 ice breakers per locale for a Facebook page (Meta's `ice_breakers` Messenger Profile field). Replaces every locale already set.  - One entry must use locale `default`. - A tap sends a postback with the question's `payload`, which arrives as `message.received` with `metadata.postbackPayload`. - Use `zernio:workflow:<workflowId>` to start a workflow (it must be active on this account and profile).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$set_messenger_ice_breakers_request = {"ice_breakers":[{"locale":"default","call_to_actions":[{"question":"Book a table","payload":"zernio:workflow:5190ac0343606395fce014b0"},{"question":"Opening hours","payload":"HOURS"}]}]}; // \Zernio\Model\SetMessengerIceBreakersRequest

try {
    $result = $apiInstance->setMessengerIceBreakers($account_id, $set_messenger_ice_breakers_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->setMessengerIceBreakers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **set_messenger_ice_breakers_request** | [**\Zernio\Model\SetMessengerIceBreakersRequest**](../Model/SetMessengerIceBreakersRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateYoutubeDefaultPlaylist200Response**](../Model/UpdateYoutubeDefaultPlaylist200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setMessengerMenu()`

```php
setMessengerMenu($account_id, $set_messenger_menu_request)
```

Set persistent menu

Set the persistent menu for a Facebook Messenger or Instagram account. Max 3 top-level items, max 5 nested items.  - On Facebook, Meta only shows a persistent menu on a page that has a Get Started button. Set one first with PUT /v1/accounts/{accountId}/messenger-get-started. - A postback button whose payload is `zernio:workflow:<workflowId>` starts that workflow when tapped. The workflow must be active on this account and profile.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$set_messenger_menu_request = new \Zernio\Model\SetMessengerMenuRequest(); // \Zernio\Model\SetMessengerMenuRequest

try {
    $apiInstance->setMessengerMenu($account_id, $set_messenger_menu_request);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->setMessengerMenu: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **set_messenger_menu_request** | [**\Zernio\Model\SetMessengerMenuRequest**](../Model/SetMessengerMenuRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `setTelegramCommands()`

```php
setTelegramCommands($account_id, $set_telegram_commands_request)
```

Set TG bot commands

Set bot commands for a Telegram account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$set_telegram_commands_request = new \Zernio\Model\SetTelegramCommandsRequest(); // \Zernio\Model\SetTelegramCommandsRequest

try {
    $apiInstance->setTelegramCommands($account_id, $set_telegram_commands_request);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->setTelegramCommands: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **set_telegram_commands_request** | [**\Zernio\Model\SetTelegramCommandsRequest**](../Model/SetTelegramCommandsRequest.md)|  | |

### Return type

void (empty response body)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `unblockFacebookUser()`

```php
unblockFacebookUser($account_id, $psid, $user_id): \Zernio\Model\UnblockFacebookUser200Response
```

Unblock a person on a Facebook Page

Unblocks one person on the Page selected on a `facebook` account. Pass `psid` for a Messenger contact or `userId` for a page-scoped user id or a Page id, never both.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Facebook account.
$psid = 'psid_example'; // string | Page-scoped id of a Messenger contact. Set this or `userId`.
$user_id = 'user_id_example'; // string | A page-scoped Facebook user id or a Page id. Set this or `psid`.

try {
    $result = $apiInstance->unblockFacebookUser($account_id, $psid, $user_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->unblockFacebookUser: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Facebook account. | |
| **psid** | **string**| Page-scoped id of a Messenger contact. Set this or &#x60;userId&#x60;. | [optional] |
| **user_id** | **string**| A page-scoped Facebook user id or a Page id. Set this or &#x60;psid&#x60;. | [optional] |

### Return type

[**\Zernio\Model\UnblockFacebookUser200Response**](../Model/UnblockFacebookUser200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateFacebookPageImages()`

```php
updateFacebookPageImages($account_id, $update_facebook_page_images_request): \Zernio\Model\FacebookPageImages
```

Set a Facebook Page's profile picture or cover

Sets the profile picture, the cover photo, or both, of the Page selected on a `facebook` account from public image URLs that Meta downloads. The cover is uploaded as an unpublished Page photo, then set as the cover.  Returns the images read back from Meta. The picture is set first, so a refused cover leaves the new picture in place. Meta refusals come back as `platform_api_error`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Facebook account.
$update_facebook_page_images_request = {"pictureUrl":"https://cdn.example.com/logo.png","coverUrl":"https://cdn.example.com/cover.jpg"}; // \Zernio\Model\UpdateFacebookPageImagesRequest

try {
    $result = $apiInstance->updateFacebookPageImages($account_id, $update_facebook_page_images_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->updateFacebookPageImages: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Facebook account. | |
| **update_facebook_page_images_request** | [**\Zernio\Model\UpdateFacebookPageImagesRequest**](../Model/UpdateFacebookPageImagesRequest.md)|  | |

### Return type

[**\Zernio\Model\FacebookPageImages**](../Model/FacebookPageImages.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateFacebookPageInfo()`

```php
updateFacebookPageInfo($account_id, $update_facebook_page_info_request): \Zernio\Model\FacebookPageInfo
```

Update a Facebook Page's public info

Updates the public info of the Page selected on a `facebook` account. Only the fields in the body are sent to Meta, every other field keeps its value. Send an empty string to clear a text field. Unknown fields are rejected with a 400.  Returns the Page info read back from Meta after the update. Meta needs the `pages_manage_metadata` permission and a Page role that can edit the Page: without them Meta's refusal comes back as `platform_api_error`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountSettingsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The ID of a connected Facebook account.
$update_facebook_page_info_request = {"website":"https://zernio.com","hours":{"mon_1_open":"09:00","mon_1_close":"18:00"}}; // \Zernio\Model\UpdateFacebookPageInfoRequest

try {
    $result = $apiInstance->updateFacebookPageInfo($account_id, $update_facebook_page_info_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountSettingsApi->updateFacebookPageInfo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The ID of a connected Facebook account. | |
| **update_facebook_page_info_request** | [**\Zernio\Model\UpdateFacebookPageInfoRequest**](../Model/UpdateFacebookPageInfoRequest.md)|  | |

### Return type

[**\Zernio\Model\FacebookPageInfo**](../Model/FacebookPageInfo.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
