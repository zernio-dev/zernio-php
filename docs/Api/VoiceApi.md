# Zernio\VoiceApi

Regular phone (PSTN) calling on your numbers.  - Enable voice on a number and route inbound calls to your own AI voice agent (Vapi/Retell), a phone, or a SIP endpoint. - Voicemail, business-hours routing, IVR, recording, and transcription. - Place outbound calls, manage live ones (end, blind-transfer), resolve recordings, and drive the browser softphone.

All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**attachNumberToSipTrunk()**](VoiceApi.md#attachNumberToSipTrunk) | **POST** /v1/phone-numbers/{id}/sip-trunk | Attach a number to a SIP trunk |
| [**createSipTrunk()**](VoiceApi.md#createSipTrunk) | **POST** /v1/phone-numbers/sip-trunks | Create a SIP trunk |
| [**createVoiceCall()**](VoiceApi.md#createVoiceCall) | **POST** /v1/voice/calls | Place an outbound phone call |
| [**createVoiceWebInboundSession()**](VoiceApi.md#createVoiceWebInboundSession) | **POST** /v1/voice/calls/web/inbound | Register a browser to receive calls |
| [**createVoiceWebSession()**](VoiceApi.md#createVoiceWebSession) | **POST** /v1/voice/calls/web | Mint a browser softphone session |
| [**deleteSipTrunk()**](VoiceApi.md#deleteSipTrunk) | **DELETE** /v1/phone-numbers/sip-trunks/{id} | Delete a SIP trunk |
| [**detachNumberFromSipTrunk()**](VoiceApi.md#detachNumberFromSipTrunk) | **DELETE** /v1/phone-numbers/{id}/sip-trunk | Detach a number from its SIP trunk |
| [**dialVoiceWebCall()**](VoiceApi.md#dialVoiceWebCall) | **POST** /v1/voice/calls/web/dial | Dial from the browser softphone |
| [**disableVoiceOnNumber()**](VoiceApi.md#disableVoiceOnNumber) | **DELETE** /v1/phone-numbers/{id}/voice | Disable phone calling on a number |
| [**enableVoiceOnNumber()**](VoiceApi.md#enableVoiceOnNumber) | **POST** /v1/phone-numbers/{id}/voice | Enable phone calling on a number |
| [**endVoiceCall()**](VoiceApi.md#endVoiceCall) | **POST** /v1/voice/calls/{id}/end | Hang up a live call |
| [**getSipTrunk()**](VoiceApi.md#getSipTrunk) | **GET** /v1/phone-numbers/sip-trunks/{id} | Get a SIP trunk |
| [**getVoiceCall()**](VoiceApi.md#getVoiceCall) | **GET** /v1/voice/calls/{id} | Get a phone call |
| [**getVoiceCallEstimate()**](VoiceApi.md#getVoiceCallEstimate) | **GET** /v1/voice/calls/estimate | Estimate call cost |
| [**getVoiceCallRecording()**](VoiceApi.md#getVoiceCallRecording) | **GET** /v1/voice/calls/{id}/recording | Get a call recording |
| [**listSipTrunks()**](VoiceApi.md#listSipTrunks) | **GET** /v1/phone-numbers/sip-trunks | List SIP trunks |
| [**listVoiceCalls()**](VoiceApi.md#listVoiceCalls) | **GET** /v1/voice/calls | List phone calls |
| [**rotateSipTrunkCredentials()**](VoiceApi.md#rotateSipTrunkCredentials) | **POST** /v1/phone-numbers/sip-trunks/{id}/rotate-credentials | Rotate a SIP trunk&#39;s password |
| [**transferVoiceCall()**](VoiceApi.md#transferVoiceCall) | **POST** /v1/voice/calls/{id}/transfer | Blind-transfer a live call |


## `attachNumberToSipTrunk()`

```php
attachNumberToSipTrunk($id, $attach_number_to_sip_trunk_request): \Zernio\Model\AttachNumberToSipTrunk200Response
```

Attach a number to a SIP trunk

Routes the number's calls to the trunk. The external platform receives its inbound directly and can present it as outbound caller ID.  While attached, Zernio-side voice features are off for this number: call forwarding, IVR, voicemail, recording, the softphone, and WhatsApp calling. So the number must have Calls and WhatsApp calling disabled before attaching.  SMS and WhatsApp messaging are unaffected.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Phone number record ID (from GET /v1/phone-numbers).
$attach_number_to_sip_trunk_request = new \Zernio\Model\AttachNumberToSipTrunkRequest(); // \Zernio\Model\AttachNumberToSipTrunkRequest

try {
    $result = $apiInstance->attachNumberToSipTrunk($id, $attach_number_to_sip_trunk_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->attachNumberToSipTrunk: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Phone number record ID (from GET /v1/phone-numbers). | |
| **attach_number_to_sip_trunk_request** | [**\Zernio\Model\AttachNumberToSipTrunkRequest**](../Model/AttachNumberToSipTrunkRequest.md)|  | |

### Return type

[**\Zernio\Model\AttachNumberToSipTrunk200Response**](../Model/AttachNumberToSipTrunk200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createSipTrunk()`

```php
createSipTrunk($create_sip_trunk_request): \Zernio\Model\CreateSipTrunk201Response
```

Create a SIP trunk

Creates a SIP trunk an external voice platform (Retell, ElevenLabs, Vapi, or any SIP endpoint) can import your Zernio numbers into. The trunk carries both directions: inbound calls on attached numbers are delivered to `sipHost`, and the platform originates outbound calls through `termination.uri` with the digest credentials.  The `digestPassword` is returned only by this call (and by rotate-credentials); store it immediately. Attach any number of numbers to a trunk. Several trunks may point at the same host. Each carries its own credentials and spend cap, so separate destinations (e.g. an agency's clients) stay isolated.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_sip_trunk_request = new \Zernio\Model\CreateSipTrunkRequest(); // \Zernio\Model\CreateSipTrunkRequest

try {
    $result = $apiInstance->createSipTrunk($create_sip_trunk_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->createSipTrunk: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_sip_trunk_request** | [**\Zernio\Model\CreateSipTrunkRequest**](../Model/CreateSipTrunkRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateSipTrunk201Response**](../Model/CreateSipTrunk201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createVoiceCall()`

```php
createVoiceCall($create_voice_call_request, $idempotency_key): \Zernio\Model\CreateVoiceCall200Response
```

Place an outbound phone call

Dials `to` FROM one of your voice-enabled numbers and, on answer, bridges the callee to the number's stored forward destination, or to the per-call `forwardTo` override.  Destinations can be your own AI voice agent (Vapi/Retell), a phone, or a SIP endpoint. An optional `greeting` is spoken to the callee before the bridge.  ### Response and limits  The 200 response means the call is dialing. The lifecycle continues asynchronously: track it via `GET /v1/voice/calls/{id}` or the `call.*` webhooks.  Calls are not capped by count. Each team runs at most 10 calls at once (outbound calls plus calls forwarded to a phone) and has a daily safety limit on calling spend over the last 24 hours.  The profile of the calling number can set tighter limits of its own (`maxOutboundCallsPerHour`, `maxDailyCallSpendUsd` on the profile; see `GET /v1/profiles/{profileId}/limits`).  Past a limit the call is refused with 429 `call_limit_reached`, and `details.limit` names it.  ### Balance time limit  On balance billing a call runs only as long as the balance, plus what auto top-up can still add this month, funds at its per-minute price, minus calls already in progress. Then it ends with `hangup_cause: time_limit`. Under one minute is refused with 402.  ### Idempotency  Send an `Idempotency-Key` header to make retries safe. Same key + same body replays the original response instead of dialing (and billing) a second call.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_voice_call_request = new \Zernio\Model\CreateVoiceCallRequest(); // \Zernio\Model\CreateVoiceCallRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $result = $apiInstance->createVoiceCall($create_voice_call_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->createVoiceCall: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_voice_call_request** | [**\Zernio\Model\CreateVoiceCallRequest**](../Model/CreateVoiceCallRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

### Return type

[**\Zernio\Model\CreateVoiceCall200Response**](../Model/CreateVoiceCall200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createVoiceWebInboundSession()`

```php
createVoiceWebInboundSession($create_voice_web_inbound_session_request): \Zernio\Model\CreateVoiceWebInboundSession200Response
```

Register a browser to receive calls

Mints a login token for the `@telnyx/webrtc` SDK so a browser can receive inbound calls to numbers with `ringInBrowser` on.  With an API key or OAuth token, `phoneNumberId` is required. The token then rings only for that number, so each of your users can take calls for their own number. Only the most recently registered tab of a number rings.  Recording and transcription follow the number's settings. An unanswered or unregistered browser falls back to the number's forward destination, then voicemail.  From a dashboard session without `phoneNumberId`, the token rings for every number of the owner that the member can take calls for. Tokens last about 24 hours; request a new one to register again. Connector tokens get `403`.  Returns `{ enabled: false }` when the number (or, owner-wide, every number) has Calls or `ringInBrowser` off.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_voice_web_inbound_session_request = new \Zernio\Model\CreateVoiceWebInboundSessionRequest(); // \Zernio\Model\CreateVoiceWebInboundSessionRequest

try {
    $result = $apiInstance->createVoiceWebInboundSession($create_voice_web_inbound_session_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->createVoiceWebInboundSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_voice_web_inbound_session_request** | [**\Zernio\Model\CreateVoiceWebInboundSessionRequest**](../Model/CreateVoiceWebInboundSessionRequest.md)|  | [optional] |

### Return type

[**\Zernio\Model\CreateVoiceWebInboundSession200Response**](../Model/CreateVoiceWebInboundSession200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createVoiceWebSession()`

```php
createVoiceWebSession(): \Zernio\Model\CreateVoiceWebSession200Response
```

Mint a browser softphone session

Step 1 of the two-step browser softphone handshake. Mints a WebRTC session (token + credential) the browser registers with the `@telnyx/webrtc` SDK.  1. Call this endpoint and register the browser with the returned session. 2. Once registered, call `POST /v1/voice/calls/web/dial` with the returned `credentialId` to place the call.  The split avoids bridging to a browser that has not finished registering. The token lives ~1 hour (it must outlive the whole call, not only the handshake).  The session answers about 5 seconds after its credential is created, so the browser can log in at once. If the SDK still reports a login failure (46001), retry the login with the same token after a short backoff; minting a new session restarts the wait.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->createVoiceWebSession();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->createVoiceWebSession: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\CreateVoiceWebSession200Response**](../Model/CreateVoiceWebSession200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteSipTrunk()`

```php
deleteSipTrunk($id): \Zernio\Model\DeleteSipTrunk200Response
```

Delete a SIP trunk

Detaches every number still attached to the trunk (their inbound calls go back to Zernio calling), then tears down the trunk and its carrier-side objects. Its credentials stop working immediately.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->deleteSipTrunk($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->deleteSipTrunk: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\Zernio\Model\DeleteSipTrunk200Response**](../Model/DeleteSipTrunk200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `detachNumberFromSipTrunk()`

```php
detachNumberFromSipTrunk($id): \Zernio\Model\DetachNumberFromSipTrunk200Response
```

Detach a number from its SIP trunk

Returns the number's calls to Zernio routing. Idempotent when the number is not attached to any trunk.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->detachNumberFromSipTrunk($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->detachNumberFromSipTrunk: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\Zernio\Model\DetachNumberFromSipTrunk200Response**](../Model/DetachNumberFromSipTrunk200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `dialVoiceWebCall()`

```php
dialVoiceWebCall($dial_voice_web_call_request): \Zernio\Model\DialVoiceWebCall200Response
```

Dial from the browser softphone

Step 2 of the browser softphone handshake: rings the browser registered with the credential from `POST /v1/voice/calls/web` first, and dials the target only once the browser answers.  The callee's pickup then connects immediately, with no ringing after they answer.  - The call is logged as outbound (from = your number, to = target) and recorded per the number's settings. - `ringTimeoutSeconds` applies to the target's phone, not to the browser. - On balance billing the call gets the same time limit as `POST /v1/voice/calls`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$dial_voice_web_call_request = new \Zernio\Model\DialVoiceWebCallRequest(); // \Zernio\Model\DialVoiceWebCallRequest

try {
    $result = $apiInstance->dialVoiceWebCall($dial_voice_web_call_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->dialVoiceWebCall: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **dial_voice_web_call_request** | [**\Zernio\Model\DialVoiceWebCallRequest**](../Model/DialVoiceWebCallRequest.md)|  | |

### Return type

[**\Zernio\Model\DialVoiceWebCall200Response**](../Model/DialVoiceWebCall200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `disableVoiceOnNumber()`

```php
disableVoiceOnNumber($id): \Zernio\Model\DisableVoiceOnNumber200Response
```

Disable phone calling on a number

Turns off PSTN calling for the number. The stored forward destination and settings are preserved, so re-enabling restores the prior config.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->disableVoiceOnNumber($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->disableVoiceOnNumber: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\Zernio\Model\DisableVoiceOnNumber200Response**](../Model/DisableVoiceOnNumber200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `enableVoiceOnNumber()`

```php
enableVoiceOnNumber($id, $enable_voice_on_number_request): \Zernio\Model\EnableVoiceOnNumber200Response
```

Enable phone calling on a number

Turns on regular phone (PSTN) calling for one of your numbers and configures how inbound calls are handled.  Inbound calls route to `forwardTo`: your own AI voice agent (Vapi/Retell), a phone, or a SIP endpoint. A number can also be voice-enabled with no forward (outbound-only).  Optional extras: voicemail, business-hours windows, an IVR menu, a caller blocklist, recording, and transcription.  ### Updating settings  Idempotent, and doubles as the settings update: only fields present in the body are written.  - Omitting `forwardTo` preserves the current destination. - Sending an empty string clears it. - For `sip:` forwards that require digest authentication, pass `sipAuthUsername` and `sipAuthPassword` as separate fields (never inline in `forwardTo`). `sipAuthPassword` is stored encrypted and never returned; `sipAuthPasswordConfigured` indicates whether one is set. Omitting either preserves it; `null` or `\"\"` clears it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | Phone number record ID (from GET /v1/phone-numbers).
$enable_voice_on_number_request = new \Zernio\Model\EnableVoiceOnNumberRequest(); // \Zernio\Model\EnableVoiceOnNumberRequest

try {
    $result = $apiInstance->enableVoiceOnNumber($id, $enable_voice_on_number_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->enableVoiceOnNumber: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| Phone number record ID (from GET /v1/phone-numbers). | |
| **enable_voice_on_number_request** | [**\Zernio\Model\EnableVoiceOnNumberRequest**](../Model/EnableVoiceOnNumberRequest.md)|  | [optional] |

### Return type

[**\Zernio\Model\EnableVoiceOnNumber200Response**](../Model/EnableVoiceOnNumber200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `endVoiceCall()`

```php
endVoiceCall($id): \Zernio\Model\EndVoiceCall200Response
```

Hang up a live call

Hangs up a live call on demand, including an outbound call that is still ringing and has not been answered yet (the callee stops ringing immediately).  ### Supported calls  - PSTN calls. - WhatsApp calls: the `callId` returned by `POST /v1/whatsapp/calls`, or an inbound WhatsApp call id.  A WhatsApp call forwarded to a `wss://` destination also ends automatically when that WebSocket closes.  ### Idempotency and timing  Idempotent: ending a call that already ended (or never connected) returns success with the call's current status.  Final duration/cost are written asynchronously when the hangup event lands, so the call doc may briefly still show its prior status.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->endVoiceCall($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->endVoiceCall: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\Zernio\Model\EndVoiceCall200Response**](../Model/EndVoiceCall200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getSipTrunk()`

```php
getSipTrunk($id): \Zernio\Model\GetSipTrunk200Response
```

Get a SIP trunk

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->getSipTrunk($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->getSipTrunk: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\Zernio\Model\GetSipTrunk200Response**](../Model/GetSipTrunk200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getVoiceCall()`

```php
getVoiceCall($id): \Zernio\Model\GetVoiceCall200Response
```

Get a phone call

Full call detail, including the transcript segments when transcription was on.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->getVoiceCall($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->getVoiceCall: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\Zernio\Model\GetVoiceCall200Response**](../Model/GetVoiceCall200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getVoiceCallEstimate()`

```php
getVoiceCallEstimate($to, $from, $from_number_id, $trunk_id, $via, $forward_to, $minutes, $recording, $transcription): \Zernio\Model\GetVoiceCallEstimate200Response
```

Estimate call cost

Pre-call cost estimate for an outbound phone call, placed through the Voice API or through a [SIP trunk](/platforms/voice/integrations/elevenlabs).  Rates come from the carrier's live price list. The carrier prices a route by the caller ID, so pass the number you will call from (`from` or `fromNumberId`).  - **Caller-ID rates.** A caller in the destination country gets local rates. EEA callers get cheaper rates to EEA destinations, and some caller prefixes pay a surcharge. `rates.*.origination` names the band used. - **Mobile and landline.** `rates.mobile` and `rates.landline` are quoted separately, with every network the carrier lists. `lineType` says which one `to` is, and `perMinuteUsd` follows it. - **Trunk or Voice API.** Trunk calls bill twice the carrier rate. Voice API calls add a $0.002/min call-control fee before the markup, plus optional forward, recording and transcription legs.  `via` defaults to `trunk` when the caller number is attached to a SIP trunk (or `trunkId` is passed), and to `voice` otherwise. For trunk calls, `trunk` reports whether the trunk's limits would refuse the call.  `trunk.maxDestinationRateUsd` is compared with the carrier's rate for the route, which is half the billed rate. Isle of Man, Jersey and Guernsey numbers on +44 count as their own countries for the whitelist.  The dialed network cannot be known from the number, so the invoice can differ within the `minPerMinuteUsd` to `maxPerMinuteUsd` range. The real cost comes from the settled carrier record after the call.  PSTN calls have no separate Meta bill, so `totalCostUSD` equals `billableCostUSD`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$to = 'to_example'; // string | Destination number, E.164 (leading + optional).
$from = 'from_example'; // string | Caller ID the call would present, E.164. Picks the carrier's caller-ID rates, and prices a trunk call when the number is attached to a SIP trunk. A verified Branded Calling number calling the US adds the per-call surcharge.
$from_number_id = 'from_number_id_example'; // string | Id of one of your numbers to use as the caller ID, instead of `from`.
$trunk_id = 'trunk_id_example'; // string | SIP trunk the call goes through. Prices it as a trunk call and checks that trunk's limits. Without `from`, a number attached to the trunk is the caller ID.
$via = 'via_example'; // string | Force trunk or Voice API pricing. Defaults from the caller number, see above. `trunk` without a caller ID quotes the dearest caller band.
$forward_to = 'forward_to_example'; // string | Voice API only. Destination the call bridges to: `tel:+E164`, `sip:...` or `wss://...`. Defaults to the dialing number's configured forward. A `tel:` destination adds a second carrier leg to the quote. Encode the `+` as `%2B`.
$minutes = 1; // int
$recording = True; // bool | Voice API only.
$transcription = True; // bool | Voice API only.

try {
    $result = $apiInstance->getVoiceCallEstimate($to, $from, $from_number_id, $trunk_id, $via, $forward_to, $minutes, $recording, $transcription);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->getVoiceCallEstimate: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **to** | **string**| Destination number, E.164 (leading + optional). | |
| **from** | **string**| Caller ID the call would present, E.164. Picks the carrier&#39;s caller-ID rates, and prices a trunk call when the number is attached to a SIP trunk. A verified Branded Calling number calling the US adds the per-call surcharge. | [optional] |
| **from_number_id** | **string**| Id of one of your numbers to use as the caller ID, instead of &#x60;from&#x60;. | [optional] |
| **trunk_id** | **string**| SIP trunk the call goes through. Prices it as a trunk call and checks that trunk&#39;s limits. Without &#x60;from&#x60;, a number attached to the trunk is the caller ID. | [optional] |
| **via** | **string**| Force trunk or Voice API pricing. Defaults from the caller number, see above. &#x60;trunk&#x60; without a caller ID quotes the dearest caller band. | [optional] |
| **forward_to** | **string**| Voice API only. Destination the call bridges to: &#x60;tel:+E164&#x60;, &#x60;sip:...&#x60; or &#x60;wss://...&#x60;. Defaults to the dialing number&#39;s configured forward. A &#x60;tel:&#x60; destination adds a second carrier leg to the quote. Encode the &#x60;+&#x60; as &#x60;%2B&#x60;. | [optional] |
| **minutes** | **int**|  | [optional] [default to 1] |
| **recording** | **bool**| Voice API only. | [optional] |
| **transcription** | **bool**| Voice API only. | [optional] |

### Return type

[**\Zernio\Model\GetVoiceCallEstimate200Response**](../Model/GetVoiceCallEstimate200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getVoiceCallRecording()`

```php
getVoiceCallRecording($id, $as): \Zernio\Model\GetWhatsAppCallRecording200Response
```

Get a call recording

Resolves a fresh, playable MP3 URL for the call's recording (provider-signed URLs expire ~10 minutes after signing, so this endpoint re-signs on demand). Default responds `302 Found` redirecting to the fresh URL; pass `as=json` to receive `{ url }` instead.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string
$as = 'as_example'; // string | `json` returns `{ url }` instead of a 302 redirect.

try {
    $result = $apiInstance->getVoiceCallRecording($id, $as);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->getVoiceCallRecording: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **as** | **string**| &#x60;json&#x60; returns &#x60;{ url }&#x60; instead of a 302 redirect. | [optional] |

### Return type

[**\Zernio\Model\GetWhatsAppCallRecording200Response**](../Model/GetWhatsAppCallRecording200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listSipTrunks()`

```php
listSipTrunks(): \Zernio\Model\ListSipTrunks200Response
```

List SIP trunks

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listSipTrunks();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->listSipTrunks: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\ListSipTrunks200Response**](../Model/ListSipTrunks200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listVoiceCalls()`

```php
listVoiceCalls($status, $direction, $number, $before, $limit, $profile_id, $external_id): \Zernio\Model\ListVoiceCalls200Response
```

List phone calls

Your PSTN voice calls (inbound + outbound), newest first. Cursor pagination: pass the returned `nextCursor` as `before` for the next page. For a history that also includes WhatsApp calls, use `GET /v1/calls`.  `profileId` or `externalId` lists one profile's calls: a call belongs to the profile of the account (number) it was placed on.  A profile-scoped API key or member only ever lists its own profiles' calls, with or without a filter (since 1.630.0). Full-access keys and sessions list the whole team's.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$status = 'status_example'; // string
$direction = 'direction_example'; // string
$number = 'number_example'; // string | Exact filter: calls involving this number (typically one of your DIDs). E.164, leading + optional.
$before = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime
$limit = 50; // int
$profile_id = 'profile_id_example'; // string | Only calls of this profile. Mutually exclusive with `externalId`. 404 when the profile is not in your team or outside a scoped key's profiles.
$external_id = 'external_id_example'; // string | Same as `profileId`, naming the profile by the `externalId` you set on it. 404 when none of your visible profiles carries it; 400 when two of them do.

try {
    $result = $apiInstance->listVoiceCalls($status, $direction, $number, $before, $limit, $profile_id, $external_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->listVoiceCalls: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **status** | **string**|  | [optional] |
| **direction** | **string**|  | [optional] |
| **number** | **string**| Exact filter: calls involving this number (typically one of your DIDs). E.164, leading + optional. | [optional] |
| **before** | **\DateTime**|  | [optional] |
| **limit** | **int**|  | [optional] [default to 50] |
| **profile_id** | **string**| Only calls of this profile. Mutually exclusive with &#x60;externalId&#x60;. 404 when the profile is not in your team or outside a scoped key&#39;s profiles. | [optional] |
| **external_id** | **string**| Same as &#x60;profileId&#x60;, naming the profile by the &#x60;externalId&#x60; you set on it. 404 when none of your visible profiles carries it; 400 when two of them do. | [optional] |

### Return type

[**\Zernio\Model\ListVoiceCalls200Response**](../Model/ListVoiceCalls200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `rotateSipTrunkCredentials()`

```php
rotateSipTrunkCredentials($id): \Zernio\Model\RotateSipTrunkCredentials200Response
```

Rotate a SIP trunk's password

Mints a new digest password on the trunk. The old password stops working immediately, so update the destination platform right away.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string

try {
    $result = $apiInstance->rotateSipTrunkCredentials($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->rotateSipTrunkCredentials: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\Zernio\Model\RotateSipTrunkCredentials200Response**](../Model/RotateSipTrunkCredentials200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `transferVoiceCall()`

```php
transferVoiceCall($id, $transfer_voice_call_request): \Zernio\Model\TransferVoiceCall200Response
```

Blind-transfer a live call

Moves the call's current leg to a new destination (a phone number or a SIP endpoint).  This is a BLIND transfer: control of the leg is handed off and the call ends normally when the transferred leg hangs up. The caller ID presented on the transfer leg is your own number unless you pass `callerId: \"caller\"` on an inbound call, which presents the original caller's number.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\VoiceApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string
$transfer_voice_call_request = new \Zernio\Model\TransferVoiceCallRequest(); // \Zernio\Model\TransferVoiceCallRequest

try {
    $result = $apiInstance->transferVoiceCall($id, $transfer_voice_call_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling VoiceApi->transferVoiceCall: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **transfer_voice_call_request** | [**\Zernio\Model\TransferVoiceCallRequest**](../Model/TransferVoiceCallRequest.md)|  | |

### Return type

[**\Zernio\Model\TransferVoiceCall200Response**](../Model/TransferVoiceCall200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
