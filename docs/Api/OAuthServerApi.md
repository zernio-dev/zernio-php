# Zernio\OAuthServerApi



All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteOAuthClient()**](OAuthServerApi.md#deleteOAuthClient) | **DELETE** /oauth/register/{clientId} | Delete an OAuth client |
| [**exchangeOAuthToken()**](OAuthServerApi.md#exchangeOAuthToken) | **POST** /oauth/token | Exchange a code or refresh token |
| [**getOAuthUserInfo()**](OAuthServerApi.md#getOAuthUserInfo) | **GET** /oauth/userinfo | Get the signed-in user |
| [**registerOAuthClient()**](OAuthServerApi.md#registerOAuthClient) | **POST** /oauth/register | Register an OAuth client |
| [**revokeOAuthToken()**](OAuthServerApi.md#revokeOAuthToken) | **POST** /oauth/revoke | Revoke a token |


## `deleteOAuthClient()`

```php
deleteOAuthClient($client_id)
```

Delete an OAuth client

Client deletion (RFC 7592). Send the `registration_access_token` from the registration response as `Authorization: Bearer <token>` to the `registration_client_uri`.  Every grant of the client is revoked: its access and refresh tokens stop working at once, its unused codes too, and it leaves every user's Connected apps. The `client_id` stops working.  A client registered before registration access tokens existed has none and cannot be deleted here.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new Zernio\Api\OAuthServerApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$client_id = 'client_id_example'; // string | The `client_id`, starting with late_cid_.

try {
    $apiInstance->deleteOAuthClient($client_id);
} catch (Exception $e) {
    echo 'Exception when calling OAuthServerApi->deleteOAuthClient: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **client_id** | **string**| The &#x60;client_id&#x60;, starting with late_cid_. | |

### Return type

void (empty response body)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `exchangeOAuthToken()`

```php
exchangeOAuthToken($grant_type, $client_id, $client_secret, $code, $redirect_uri, $code_verifier, $refresh_token, $scope, $resource): \Zernio\Model\OAuthTokenResponse
```

Exchange a code or refresh token

The token endpoint (RFC 6749). Send `application/x-www-form-urlencoded` (a JSON body is also read). Confidential clients authenticate with `client_secret` in the body (`client_secret_post`) or HTTP Basic (`client_secret_basic`); public clients send only `client_id`.  - `authorization_code`: send `code`, the same `redirect_uri` as the authorization request, and `code_verifier`. A code is single-use and expires after 10 minutes. - `refresh_token`: send `refresh_token`. Every refresh returns a new refresh token and retires the one you sent. Pass `scope` to narrow the new tokens to a subset of the grant. - A retired refresh token keeps working for 60 seconds. The same client sending it again in that time usually gets the same new tokens the first refresh returned (best effort), so concurrent refreshes usually end on one token. - After those 60 seconds it works until its replacement is used, so a lost response does not log the user out. - Refresh token reuse: a retired refresh token sent again after that, once its replacement has been used, answers `invalid_grant` with `Refresh token reused. Use your newest refresh token, or start a new authorization.` - Only that token is refused: the grant and the current access and refresh tokens keep working.  Responses are sent with `Cache-Control: no-store`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new Zernio\Api\OAuthServerApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$grant_type = 'grant_type_example'; // string
$client_id = 'client_id_example'; // string
$client_secret = 'client_secret_example'; // string | Confidential clients using client_secret_post.
$code = 'code_example'; // string | authorization_code only.
$redirect_uri = 'redirect_uri_example'; // string | authorization_code only. Must equal the one sent to /oauth/authorize.
$code_verifier = 'code_verifier_example'; // string | authorization_code only. The PKCE verifier whose S256 hash was the code_challenge.
$refresh_token = 'refresh_token_example'; // string | refresh_token only.
$scope = 'scope_example'; // string | refresh_token only. A subset of the granted scope.
$resource = 'resource_example'; // string | Optional RFC 8707 resource indicator. Must match the one sent to /oauth/authorize, if any.

try {
    $result = $apiInstance->exchangeOAuthToken($grant_type, $client_id, $client_secret, $code, $redirect_uri, $code_verifier, $refresh_token, $scope, $resource);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OAuthServerApi->exchangeOAuthToken: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **grant_type** | **string**|  | |
| **client_id** | **string**|  | |
| **client_secret** | **string**| Confidential clients using client_secret_post. | [optional] |
| **code** | **string**| authorization_code only. | [optional] |
| **redirect_uri** | **string**| authorization_code only. Must equal the one sent to /oauth/authorize. | [optional] |
| **code_verifier** | **string**| authorization_code only. The PKCE verifier whose S256 hash was the code_challenge. | [optional] |
| **refresh_token** | **string**| refresh_token only. | [optional] |
| **scope** | **string**| refresh_token only. A subset of the granted scope. | [optional] |
| **resource** | **string**| Optional RFC 8707 resource indicator. Must match the one sent to /oauth/authorize, if any. | [optional] |

### Return type

[**\Zernio\Model\OAuthTokenResponse**](../Model/OAuthTokenResponse.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/x-www-form-urlencoded`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getOAuthUserInfo()`

```php
getOAuthUserInfo(): \Zernio\Model\GetOAuthUserInfo200Response
```

Get the signed-in user

Who authorized the access token (OpenID Connect userinfo claims). Only an OAuth access token is accepted: an API key answers 401. `email` and `email_verified` need the `email` scope; a claim with no value is left out. Also answers POST.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure OAuth2 access token for authorization: oauth2
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\OAuthServerApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getOAuthUserInfo();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OAuthServerApi->getOAuthUserInfo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\GetOAuthUserInfo200Response**](../Model/GetOAuthUserInfo200Response.md)

### Authorization

[oauth2](../../README.md#oauth2)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `registerOAuthClient()`

```php
registerOAuthClient($register_o_auth_client_request): \Zernio\Model\OAuthClientRegistration
```

Register an OAuth client

Open dynamic client registration (RFC 7591): no API key and no approval step. Register once per app (or per install for native and MCP clients) and keep the `client_id`.  - `redirect_uris`: 1 to 10. https URIs, http loopback (`http://127.0.0.1`, `http://[::1]`, `http://localhost`, any port) and private-use app schemes (`myapp://callback`) are accepted. No fragments or embedded credentials. At `/oauth/authorize` the `redirect_uri` must match one exactly, except the port of a loopback URI. - `token_endpoint_auth_method`: `none` (public client, the default), `client_secret_post` or `client_secret_basic` (confidential). PKCE is required for every client either way. - `scope`: what the client may request, from the scopes of the `oauth2` security scheme. Omit it to allow every resource scope (`email` must be named). - `logo_uri`: shown on the consent screen. Kept only when it is a public https URL on the same registrable domain as every non-loopback redirect URI; otherwise dropped without an error. - The response carries a `registration_access_token` and a `registration_client_uri`: send `DELETE` there with the token to delete the client (RFC 7592). There is no endpoint to update a client: register a new one. - Google Antigravity (public client, every redirect URI on `antigravity.google`) registering exactly the metadata of an earlier registration gets a shared client back, the same `client_id` every time, without `registration_access_token` or `registration_client_uri`: nobody can delete a shared client. - Limited to 60 requests a minute and 20 new clients a minute per IP address (an IPv6 address counts by its /64). A registration answered with a shared client creates no client.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new Zernio\Api\OAuthServerApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$register_o_auth_client_request = {"client_name":"Acme Scheduler","redirect_uris":["https://app.acme.com/oauth/zernio/callback"],"token_endpoint_auth_method":"client_secret_post","grant_types":["authorization_code","refresh_token"],"scope":"posts:read posts:write accounts:read email","logo_uri":"https://app.acme.com/logo.png"}; // \Zernio\Model\RegisterOAuthClientRequest

try {
    $result = $apiInstance->registerOAuthClient($register_o_auth_client_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling OAuthServerApi->registerOAuthClient: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **register_o_auth_client_request** | [**\Zernio\Model\RegisterOAuthClientRequest**](../Model/RegisterOAuthClientRequest.md)|  | |

### Return type

[**\Zernio\Model\OAuthClientRegistration**](../Model/OAuthClientRegistration.md)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `revokeOAuthToken()`

```php
revokeOAuthToken($token, $client_id, $token_type_hint, $client_secret)
```

Revoke a token

Token revocation (RFC 7009). Send a current access token or any refresh token of the authorization, one already retired by a refresh included, as `token`, with the same client authentication as the token endpoint.  Revoking either one ends the whole authorization: every access and refresh token of that grant stops working at once, and the app leaves the user's Connected apps.  Answers 200 with an empty body whether or not the token was live, so a revoked, expired or unknown token tells you nothing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');



$apiInstance = new Zernio\Api\OAuthServerApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$token = 'token_example'; // string
$client_id = 'client_id_example'; // string
$token_type_hint = 'token_type_hint_example'; // string | Accepted and ignored.
$client_secret = 'client_secret_example'; // string | Confidential clients using client_secret_post.

try {
    $apiInstance->revokeOAuthToken($token, $client_id, $token_type_hint, $client_secret);
} catch (Exception $e) {
    echo 'Exception when calling OAuthServerApi->revokeOAuthToken: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **token** | **string**|  | |
| **client_id** | **string**|  | |
| **token_type_hint** | **string**| Accepted and ignored. | [optional] |
| **client_secret** | **string**| Confidential clients using client_secret_post. | [optional] |

### Return type

void (empty response body)

### Authorization

No authorization required

### HTTP request headers

- **Content-Type**: `application/x-www-form-urlencoded`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
