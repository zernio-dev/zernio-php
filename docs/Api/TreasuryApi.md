# Zernio\TreasuryApi

Fund a balance by card, then transfer money to payees (creators, ad accounts) through Zernio. The dashboard calls this your Balance. Requires usage-based billing. Every operation belongs to the &#x60;money&#x60; resource group.  - Money writes (adding funds, transfers, treasury settles, payout batches) need an owner, admin or billing admin, signed in or through a full-access key they created. - Reading the team&#39;s balance, added funds, transfers and payees needs a full-access key or a signed-in session; a profile-scoped key answers 403.

All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**cancelPayoutBatch()**](TreasuryApi.md#cancelPayoutBatch) | **POST** /v1/payout-batches/{batchId}/cancel | Cancel an unpaid payout batch |
| [**cancelTopup()**](TreasuryApi.md#cancelTopup) | **POST** /v1/balance/top-ups/{topupId}/cancel | Cancel a top-up |
| [**confirmPayoutBatch()**](TreasuryApi.md#confirmPayoutBatch) | **POST** /v1/payout-batches/{batchId}/confirm | Confirm a payout batch payment |
| [**confirmTopup()**](TreasuryApi.md#confirmTopup) | **POST** /v1/balance/top-ups/{topupId}/confirm | Confirm a top-up |
| [**createHostedTopup()**](TreasuryApi.md#createHostedTopup) | **POST** /v1/balance/top-ups/hosted | Add funds on a hosted payment page |
| [**createPayeeOnboardingLink()**](TreasuryApi.md#createPayeeOnboardingLink) | **POST** /v1/payees/{payeeId}/onboarding-link | Create a payee onboarding link |
| [**createPaymentMethodSetupLink()**](TreasuryApi.md#createPaymentMethodSetupLink) | **POST** /v1/billing/payment-methods/setup-link | Get a link to add a card |
| [**createTopup()**](TreasuryApi.md#createTopup) | **POST** /v1/balance/top-ups | Add funds |
| [**createTransfer()**](TreasuryApi.md#createTransfer) | **POST** /v1/transfers | Create a transfer (removed) |
| [**getAutoRecharge()**](TreasuryApi.md#getAutoRecharge) | **GET** /v1/balance/auto-recharge | Get auto top-up settings |
| [**getBalance()**](TreasuryApi.md#getBalance) | **GET** /v1/balance | Get balance |
| [**getPaymentMethodSetupLink()**](TreasuryApi.md#getPaymentMethodSetupLink) | **GET** /v1/billing/payment-methods/setup-link/{sessionId} | Get where a card link stands |
| [**getPayoutBatch()**](TreasuryApi.md#getPayoutBatch) | **GET** /v1/payout-batches/{batchId} | Get a payout batch |
| [**getTopupInvoice()**](TreasuryApi.md#getTopupInvoice) | **GET** /v1/balance/top-ups/{topupId}/invoice | Get a top-up invoice |
| [**getTopupReceipt()**](TreasuryApi.md#getTopupReceipt) | **GET** /v1/balance/top-ups/{topupId}/receipt | Get a top-up receipt |
| [**getTopupStatement()**](TreasuryApi.md#getTopupStatement) | **GET** /v1/balance/top-ups/{topupId}/statement | Get a top-up invoice (alias) |
| [**getTransfer()**](TreasuryApi.md#getTransfer) | **GET** /v1/transfers/{transferId} | Get a transfer |
| [**listPayees()**](TreasuryApi.md#listPayees) | **GET** /v1/payees | List payees |
| [**listPaymentMethods()**](TreasuryApi.md#listPaymentMethods) | **GET** /v1/billing/payment-methods | List saved cards |
| [**listTopups()**](TreasuryApi.md#listTopups) | **GET** /v1/balance/top-ups | List top-ups |
| [**listTransfers()**](TreasuryApi.md#listTransfers) | **GET** /v1/transfers | List transfers |
| [**previewTopup()**](TreasuryApi.md#previewTopup) | **POST** /v1/balance/top-ups/preview | Preview a top-up&#39;s tax |
| [**updateAutoRecharge()**](TreasuryApi.md#updateAutoRecharge) | **PATCH** /v1/balance/auto-recharge | Update auto top-up settings |


## `cancelPayoutBatch()`

```php
cancelPayoutBatch($batch_id): \Zernio\Model\GetPayoutBatch200Response
```

Cancel an unpaid payout batch

Ends the payment of a batch that is still `awaiting_payment` (3D Secure left unfinished) and makes every amount payable again right away.  - When Stripe reports the charge already made, the batch is paid out instead. - A batch that was already paid is returned unchanged.  Needs an owner, admin or billing admin, signed in or through a full-access key they created.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$batch_id = 'batch_id_example'; // string | Payout batch ID.

try {
    $result = $apiInstance->cancelPayoutBatch($batch_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->cancelPayoutBatch: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **batch_id** | **string**| Payout batch ID. | |

### Return type

[**\Zernio\Model\GetPayoutBatch200Response**](../Model/GetPayoutBatch200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `cancelTopup()`

```php
cancelTopup($topup_id): \Zernio\Model\TreasuryTopup
```

Cancel a top-up

Ends the payment of a pending top-up (3D Secure left unfinished), so it stops counting toward `pendingTopupCents`, and returns it as `expired`.  - When Stripe reports it already paid, the top-up is credited and comes back `succeeded`. - A top-up that is no longer pending comes back unchanged. - A creator payout payment (`purpose: payout_batch`) answers 409; cancel it from its campaign.  Needs an owner, admin or billing admin, signed in or through a full-access key they created.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$topup_id = 'topup_id_example'; // string

try {
    $result = $apiInstance->cancelTopup($topup_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->cancelTopup: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **topup_id** | **string**|  | |

### Return type

[**\Zernio\Model\TreasuryTopup**](../Model/TreasuryTopup.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `confirmPayoutBatch()`

```php
confirmPayoutBatch($batch_id): \Zernio\Model\GetPayoutBatch200Response
```

Confirm a payout batch payment

Call after 3D Secure. Reads the batch's payment from Stripe, then:  - charge succeeded: pays the creators (`paying`, then `paid`). - bank refused: ends the batch (`failed`) and makes every amount payable again. - still settling: leaves it `awaiting_payment`.  Safe to repeat. Needs an owner, admin or billing admin, signed in or through a full-access key they created.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$batch_id = 'batch_id_example'; // string | Payout batch ID.

try {
    $result = $apiInstance->confirmPayoutBatch($batch_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->confirmPayoutBatch: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **batch_id** | **string**| Payout batch ID. | |

### Return type

[**\Zernio\Model\GetPayoutBatch200Response**](../Model/GetPayoutBatch200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `confirmTopup()`

```php
confirmTopup($topup_id): \Zernio\Model\TreasuryTopup
```

Confirm a top-up

Call after 3D Secure. Reads the payment from Stripe, then:  - `succeeded`: paid, the top-up is credited. - `failed`: the bank refused it. - `pending`: Stripe is still settling the charge.  Safe to repeat. Needs an owner, admin or billing admin, signed in or through a full-access key they created.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$topup_id = 'topup_id_example'; // string

try {
    $result = $apiInstance->confirmTopup($topup_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->confirmTopup: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **topup_id** | **string**|  | |

### Return type

[**\Zernio\Model\TreasuryTopup**](../Model/TreasuryTopup.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createHostedTopup()`

```php
createHostedTopup($create_hosted_topup_request): \Zernio\Model\CreateHostedTopup200Response
```

Add funds on a hosted payment page

Opens a Stripe hosted invoice page for a top-up of your balance (which also funds ad accounts by Zernio), for a workspace with no saved card or when the bank asks for 3D Secure. A person pays on `pageUrl`. Charges nothing itself.  Use one `fundingKey` per payment attempt. Keep the same key and body to resume the original checkout. With funding protection off, a new attempt ends the billing owner's other open Stripe checkout. When enabled, protection keeps the original checkout open and rejects competing attempts.  Resend the same body with the same key to read where it stands, until `status` is `credited`. Get `expectedTotalCents` from `POST /v1/balance/top-ups/preview` first: tax is added on top of `amountCents`, as with `POST /v1/balance/top-ups`.  - `status: processing` or `requires_action`: not paid yet. Send the person to `pageUrl`. - `status: paid`: paid, being credited. - `status: credited`: `amountCents` is in your balance. `pageUrl` is null.  ### Errors  - 400 `billing_address_required`: the total is over EUR 400 (at the day's ECB rate) and the billing details hold no name and street address. Set `name` and `address` with `PATCH /v1/billing/details` (or in Billing > Billing details), then retry. - 402: the page ended unpaid. Start again with a new `fundingKey`. - 409 `funding_attempt_superseded` (only when funding protection is enabled). Another payment takes precedence or funding is paused. No new page was opened. Resume the original payment with its original key. Check your balance before starting another payment with a fresh key.  - 409 `funding_total_changed`: the total is no longer `expectedTotalCents` (`details.totalCents` has the new one). Nothing was charged and the key is used up: preview again and start with a new `fundingKey`.  - 409 `balance_billing_required`: the workspace is not on the prepaid balance.  - 409: the customer has a Stripe credit balance, which a hosted invoice would use up. - 422 `idempotency_conflict`: the `fundingKey` was used with a different amount.  Only the billing owner: a full-access key of someone who manages billing, or a signed-in session. Anyone else gets 403.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_hosted_topup_request = new \Zernio\Model\CreateHostedTopupRequest(); // \Zernio\Model\CreateHostedTopupRequest

try {
    $result = $apiInstance->createHostedTopup($create_hosted_topup_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->createHostedTopup: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_hosted_topup_request** | [**\Zernio\Model\CreateHostedTopupRequest**](../Model/CreateHostedTopupRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateHostedTopup200Response**](../Model/CreateHostedTopup200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createPayeeOnboardingLink()`

```php
createPayeeOnboardingLink($payee_id): \Zernio\Model\CreatePayeeOnboardingLink200Response
```

Create a payee onboarding link

Returns a Stripe-hosted link where the payee completes identity and bank details so they can receive payouts.  Only for a payee that has not submitted their details yet: after that, only the payee changes them, from their own payouts page.  Needs an owner, admin or billing admin, signed in or through a full-access key they created.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$payee_id = 'payee_id_example'; // string

try {
    $result = $apiInstance->createPayeeOnboardingLink($payee_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->createPayeeOnboardingLink: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **payee_id** | **string**|  | |

### Return type

[**\Zernio\Model\CreatePayeeOnboardingLink200Response**](../Model/CreatePayeeOnboardingLink200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createPaymentMethodSetupLink()`

```php
createPaymentMethodSetupLink($create_payment_method_setup_link_request): \Zernio\Model\CreatePaymentMethodSetupLink201Response
```

Get a link to add a card

Opens a Stripe-hosted page where a person saves a card on the billing owner's account. Charges nothing. Hand `url` to the person: an agent or script must never fill in a card form itself, and Stripe may ask a person on that page to prove they are human.  - The link is valid until `expiresAt` (about 30 minutes). - After saving, Stripe sends the person to `successUrl` (or the Billing page of the dashboard by default), and to `cancelUrl` (or the Billing page) if they cancel. They need not sign in there. - Zernio saves the card within seconds of the save, whether or not the person comes back. - The card becomes the default unless `makeDefault` is false. A card that pays a bill already owed always becomes the default.  Read where the link stands with `GET /v1/billing/payment-methods/setup-link/{sessionId}`, then see the card in `GET /v1/billing/payment-methods`.  A workspace paid from its payer's own wallet saves the card on that wallet, next to the payer's other cards, and leaves the wallet's default card as it is.  An account that owes the $10 card check (`verification.required` in the link's status) still has to pay it from the Billing page of the dashboard: saving the card through the link does not charge it.  ### Errors  - 400 `too_many_payment_methods`: the account already holds 3 saved cards. Remove one in Billing first. - 400 `billing_setup_incomplete`: the account has no Stripe customer yet. - 409 `plan_managed_manually`: the plan is managed by the Zernio team. - 429 `payment_attempts_limited`: five card payments were declined in 24 hours. No link opens until `Retry-After` runs out.  Only someone who manages billing with access to every profile: the owner or a billing manager, signed in or through a full-access key they created. A workspace admin who does not manage billing, a profile-scoped key, a connect token, a member and a viewer get 403.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_payment_method_setup_link_request = new \Zernio\Model\CreatePaymentMethodSetupLinkRequest(); // \Zernio\Model\CreatePaymentMethodSetupLinkRequest

try {
    $result = $apiInstance->createPaymentMethodSetupLink($create_payment_method_setup_link_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->createPaymentMethodSetupLink: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_payment_method_setup_link_request** | [**\Zernio\Model\CreatePaymentMethodSetupLinkRequest**](../Model/CreatePaymentMethodSetupLinkRequest.md)|  | [optional] |

### Return type

[**\Zernio\Model\CreatePaymentMethodSetupLink201Response**](../Model/CreatePaymentMethodSetupLink201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTopup()`

```php
createTopup($create_topup_request, $idempotency_key): \Zernio\Model\CreateTopup201Response
```

Add funds

Charges the billing owner's saved card (the default one, or `paymentMethodId`) `amountCents` plus tax, while the payer is present, and credits your balance `amountCents`. There is no card fee.  Tax is added on top of the amount (`taxCents`, `totalCents`): VAT at 21% in Spain, at the customer's country rate for EU consumers; an EU business whose VAT id VIES confirms is reverse charged (no VAT, `reverseCharge: true`); outside the EU there is none.  The invoice also states the VAT in euros at the ECB rate of its date. Usage paid from the balance carries no further VAT. Get the figures before paying with `POST /v1/balance/top-ups/preview`.  Each top-up has an invoice, with VAT where it applies (`GET /v1/balance/top-ups/{topupId}/invoice`), and a card receipt (`GET /v1/balance/top-ups/{topupId}/receipt`).  - `status: succeeded`: the card was charged. `amountCents` is credited to `availableCents` within seconds. Transfers to payees can use it from 7 days after the charge. - `status: requires_action`: the bank asked for 3D Secure. Complete it with Stripe.js `handleNextAction({ clientSecret })`, then call `POST /v1/balance/top-ups/{topupId}/confirm`. One left unconfirmed is cancelled after 30 minutes.  ### Errors  - 402 `payment_required`: no saved card. Hand a person the link from `POST /v1/billing/payment-methods/setup-link` to add one, then retry. - 402 `card_declined`: the bank's reason. - 400: `method: bank_transfer` (bank transfers are not available yet). - 400 `invalid_billing_address`: the billing address gives no tax location. Correct it with `PATCH /v1/billing/details` (or in Billing), then retry. - 400 `billing_address_required`: the total with tax is over EUR 400 (at the day's ECB rate), and such an invoice must name the buyer and their street address, which the billing details lack. Set `name` and `address` with `PATCH /v1/billing/details`, then retry. Nothing is charged. - 429 `payment_attempts_limited`: five card payments were declined in 24 hours. Nothing reaches the bank until `Retry-After` runs out.  Needs an owner, admin or billing admin, signed in or through a full-access key they created.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_topup_request = new \Zernio\Model\CreateTopupRequest(); // \Zernio\Model\CreateTopupRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $result = $apiInstance->createTopup($create_topup_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->createTopup: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_topup_request** | [**\Zernio\Model\CreateTopupRequest**](../Model/CreateTopupRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

### Return type

[**\Zernio\Model\CreateTopup201Response**](../Model/CreateTopup201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTransfer()`

```php
createTransfer($create_transfer_request, $idempotency_key)
```

Create a transfer (removed)

Removed on 2026-11-06: the balance no longer pays creators. Every call answers 410.  Pay creators with one card payment per payout batch: `POST /v1/creator-campaigns/{campaignId}/payout-batches`. `GET /v1/transfers` still lists the transfers payout batches made.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_transfer_request = new \Zernio\Model\CreateTransferRequest(); // \Zernio\Model\CreateTransferRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $apiInstance->createTransfer($create_transfer_request, $idempotency_key);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->createTransfer: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_transfer_request** | [**\Zernio\Model\CreateTransferRequest**](../Model/CreateTransferRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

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

## `getAutoRecharge()`

```php
getAutoRecharge(): \Zernio\Model\AutoRecharge
```

Get auto top-up settings

Your balance's auto top-up rule: when your balance drops below `belowCents`, we bring it back to `toCents` from the billing owner's saved card, tax added on top as for any top-up.  One charge is never more than `toCents` plus tax, unless the balance is below $0 (a purchase, usage past $0) or a monthly renewal is due, which the same charge also covers.  Account credit you held when you moved to the balance pays an auto top-up first, without a card charge or invoice (see `recentCreditRecharges` on `GET /v1/balance`). The card is charged only once that credit is used up, and only while the balance is still below `belowCents`.  The first read gives the default rule, sized from your last 30 days of pay-per-use: below about a week of spend (at least $5), back up by about two more weeks (at least $20).  Auto top-up turned on in the dashboard while adding funds starts from that payment instead: back to the amount paid (at most $20), below a quarter of it in whole dollars (at least $1).  - 409 `balance_billing_required`: the account is not on the prepaid balance, nor moved onto it at a date still ahead. An account moved onto it can read and change its rule before that date; nothing is charged until it.  A profile-scoped key answers 403.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getAutoRecharge();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->getAutoRecharge: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\AutoRecharge**](../Model/AutoRecharge.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getBalance()`

```php
getBalance(): \Zernio\Model\GetBalance200Response
```

Get balance

Returns your team's balance:  - the balance pay-per-use draws on - funds added but still waiting for payment - your latest payments into the balance and payout batch payments  Funds added by card are in `availableCents` as soon as they are paid. The balance never pays creators: payouts are charged to your card per payout batch.  A card dispute or refund is debited from the available balance and can make it negative. New payout batches are refused until it is positive again.  A profile-scoped key answers 403, since the balance belongs to the whole team.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getBalance();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->getBalance: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\GetBalance200Response**](../Model/GetBalance200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPaymentMethodSetupLink()`

```php
getPaymentMethodSetupLink($session_id): \Zernio\Model\GetPaymentMethodSetupLink200Response
```

Get where a card link stands

Where a link from `POST /v1/billing/payment-methods/setup-link` stands.  - `status: open`: no card saved yet. The person can still use `url` until `expiresAt`. - `status: complete`: the card is saved (`paymentMethodId`). It shows in `GET /v1/billing/payment-methods` within seconds. - `status: expired`: the link ended with no card. Get a new one.  `verification.required` true: the account owes the $10 card check, which is paid from the Billing page of the dashboard.  Same callers as `POST /v1/billing/payment-methods/setup-link`. A session of another account answers 404.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$session_id = 'session_id_example'; // string | The `sessionId` the link was created with.

try {
    $result = $apiInstance->getPaymentMethodSetupLink($session_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->getPaymentMethodSetupLink: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **session_id** | **string**| The &#x60;sessionId&#x60; the link was created with. | |

### Return type

[**\Zernio\Model\GetPaymentMethodSetupLink200Response**](../Model/GetPaymentMethodSetupLink200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPayoutBatch()`

```php
getPayoutBatch($batch_id): \Zernio\Model\GetPayoutBatch200Response
```

Get a payout batch

One payout batch with its status and each creator's item. Poll it after the card payment to see when every creator is paid.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$batch_id = 'batch_id_example'; // string | Payout batch ID.

try {
    $result = $apiInstance->getPayoutBatch($batch_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->getPayoutBatch: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **batch_id** | **string**| Payout batch ID. | |

### Return type

[**\Zernio\Model\GetPayoutBatch200Response**](../Model/GetPayoutBatch200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTopupInvoice()`

```php
getTopupInvoice($topup_id): \Zernio\Model\GetTopupInvoice200Response
```

Get a top-up invoice

The invoice for funds added to the balance, once paid: the PDF of the Stripe invoice it was paid through.  It shows the amount added to your balance and the tax charged on top: VAT where it applies, or a reverse charge note for an EU business with a valid VAT id. Usage paid from the balance carries no further VAT.  - `format: pdf` is the invoice PDF; `format: page` is its Stripe-hosted page when the PDF is not ready. - 404 before the top-up is paid, and for a payment with no invoice (top-ups before 2026-11-05, creator payout payments). Its card receipt is at getTopupReceipt.  The link is short-lived, so fetch it when you need it. A profile-scoped key answers 403.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$topup_id = 'topup_id_example'; // string

try {
    $result = $apiInstance->getTopupInvoice($topup_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->getTopupInvoice: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **topup_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetTopupInvoice200Response**](../Model/GetTopupInvoice200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTopupReceipt()`

```php
getTopupReceipt($topup_id, $download): \SplFileObject
```

Get a top-up receipt

The receipt for a paid top-up or creator payout payment (`purpose: payout_batch`). `url` is the payment's invoice PDF when it has one (`format: pdf`), else Stripe's card receipt page (`format: page`); `invoiceUrl` and `receiptUrl` give each on its own.  The invoice alone is at getTopupInvoice. The link is short-lived, so fetch it when you need it. A profile-scoped key answers 403.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$topup_id = 'topup_id_example'; // string
$download = True; // bool | true answers the card receipt itself as a PDF file (application/pdf, as an attachment) instead of the JSON links.

try {
    $result = $apiInstance->getTopupReceipt($topup_id, $download);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->getTopupReceipt: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **topup_id** | **string**|  | |
| **download** | **bool**| true answers the card receipt itself as a PDF file (application/pdf, as an attachment) instead of the JSON links. | [optional] |

### Return type

**\SplFileObject**

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/pdf`, `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTopupStatement()`

```php
getTopupStatement($topup_id): \Zernio\Model\GetTopupInvoice200Response
```

Get a top-up invoice (alias)

Alias of getTopupInvoice, kept for clients written against its first name.  The invoice for funds added to the balance, once paid: the PDF of the Stripe invoice it was paid through.  It shows the amount added to your balance and the tax charged on top: VAT where it applies, or a reverse charge note for an EU business with a valid VAT id. Usage paid from the balance carries no further VAT.  - `format: pdf` is the invoice PDF; `format: page` is its Stripe-hosted page when the PDF is not ready. - 404 before the top-up is paid, and for a payment with no invoice (top-ups before 2026-11-05, creator payout payments). Its card receipt is at getTopupReceipt.  The link is short-lived, so fetch it when you need it. A profile-scoped key answers 403.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$topup_id = 'topup_id_example'; // string

try {
    $result = $apiInstance->getTopupStatement($topup_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->getTopupStatement: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **topup_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetTopupInvoice200Response**](../Model/GetTopupInvoice200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTransfer()`

```php
getTransfer($transfer_id): \Zernio\Model\TreasuryTransfer
```

Get a transfer

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$transfer_id = 'transfer_id_example'; // string

try {
    $result = $apiInstance->getTransfer($transfer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->getTransfer: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **transfer_id** | **string**|  | |

### Return type

[**\Zernio\Model\TreasuryTransfer**](../Model/TreasuryTransfer.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPayees()`

```php
listPayees(): \Zernio\Model\ListPayees200Response
```

List payees

Payees you can transfer to. A payee can receive transfers once `payoutsEnabled` is true. A profile-scoped key answers 403.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listPayees();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->listPayees: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\ListPayees200Response**](../Model/ListPayees200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPaymentMethods()`

```php
listPaymentMethods(): \Zernio\Model\ListPaymentMethods200Response
```

List saved cards

The billing owner's saved cards (and Stripe Link wallets), the default first: the cards top-ups, auto top-ups and bills are charged to. The same list as the dashboard's Billing page.  A workspace paid from its payer's own wallet lists the one card that pays it, with `payerWallet: true`. A plan managed by the Zernio team lists none.  To add a card, get a link for a person with `POST /v1/billing/payment-methods/setup-link`.  Needs an owner, admin or billing admin, signed in or through a full-access key they created. A profile-scoped key, a member or a viewer gets 403.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listPaymentMethods();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->listPaymentMethods: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Zernio\Model\ListPaymentMethods200Response**](../Model/ListPaymentMethods200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTopups()`

```php
listTopups($limit, $skip): \Zernio\Model\ListTopups200Response
```

List top-ups

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 50; // int
$skip = 0; // int

try {
    $result = $apiInstance->listTopups($limit, $skip);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->listTopups: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 50] |
| **skip** | **int**|  | [optional] [default to 0] |

### Return type

[**\Zernio\Model\ListTopups200Response**](../Model/ListTopups200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTransfers()`

```php
listTransfers($limit, $skip): \Zernio\Model\ListTransfers200Response
```

List transfers

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$limit = 50; // int
$skip = 0; // int

try {
    $result = $apiInstance->listTransfers($limit, $skip);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->listTransfers: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **limit** | **int**|  | [optional] [default to 50] |
| **skip** | **int**|  | [optional] [default to 0] |

### Return type

[**\Zernio\Model\ListTransfers200Response**](../Model/ListTransfers200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `previewTopup()`

```php
previewTopup($preview_topup_request): \Zernio\Model\PreviewTopup200Response
```

Preview a top-up's tax

The tax a top-up of `amountCents` will carry and the total the card is charged, calculated by Stripe Tax from the billing owner's billing address and tax ids, as the top-up's invoice will be. Charges nothing.  - 400 `invalid_billing_address`: the billing address gives no tax location, so a top-up would be refused too. Correct it with `PATCH /v1/billing/details`.  Needs a full-access key or a signed-in session; a profile-scoped key answers 403.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$preview_topup_request = new \Zernio\Model\PreviewTopupRequest(); // \Zernio\Model\PreviewTopupRequest

try {
    $result = $apiInstance->previewTopup($preview_topup_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->previewTopup: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **preview_topup_request** | [**\Zernio\Model\PreviewTopupRequest**](../Model/PreviewTopupRequest.md)|  | |

### Return type

[**\Zernio\Model\PreviewTopup200Response**](../Model/PreviewTopup200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAutoRecharge()`

```php
updateAutoRecharge($update_auto_recharge_request): \Zernio\Model\AutoRecharge
```

Update auto top-up settings

Changes the auto top-up rule. Omitted fields keep their value.  Soft declines (insufficient funds, velocity limits, `do_not_honor`, generic declines, transient issuer errors) retry with escalating backoff after 1 hour, 6 hours, and 24 hours (`retryCount` incremented, `nextRetryAt` set).  The first failure emails a warning and every failed attempt emits `balance.auto_recharge.failed` (`disabled: false` while retries remain) so you can act before shutoff. Hard declines (fraud, lost or stolen, expired, Radar blocks), 3D Secure challenges, and missing cards are not retried off-session.  A failure that is not the card's (an outage) is tried again an hour later and never counts toward `retryCount`.  When the last try fails (or on a non-retryable failure), auto top-up switches off (`disabledReason: payment_failed`) until the card is updated, emits `balance.auto_recharge.failed` with `disabled: true`, and emails the billing owner. Adding funds yourself resets an active retry streak.  A bank asking for 3D Secure counts as a decline that is not retried: the charge happens while you are away, so the email asks you to update the card in Billing.  A pay-per-use request that finds the balance at $0 runs the auto top-up first (with the rule on, a saved card, no retry pending and `awaitsFirstPayment` false) and goes through when the charge lands, so a new balance at $0 is charged on first use.  When this month's auto top-ups plus the next one would pass `monthlyLimitCents`, the card is not charged and you get one email that month. At $0, pay-per-use then answers 402 `usage_limit_reached`.  - 400: a field is out of range, `toCents` is not at least $4 above `belowCents`, or, while auto top-up is on, `monthlyLimitCents` is lower than the back-to amount `toCents` (one top-up from $0 would pass it, so it could never charge). Omitted fields are checked with their stored values. - 409 `balance_billing_required`: the account is not on the prepaid balance, nor moved onto it at a date still ahead. An account moved onto it can read and change its rule before that date; nothing is charged until it. - 409 `payment_method_required`: the change turns auto top-up on, or changes its amounts while on, and there is no saved card.  A change that turns auto top-up on (or back on), or changes its amounts while on, is recorded as the billing owner's consent: the card it charges and the auto top-up line, `consentWording` as your app showed it, or our own line for those amounts when you send none.  Needs an owner, admin or billing admin, signed in or through a full-access key they created.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\TreasuryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$update_auto_recharge_request = new \Zernio\Model\UpdateAutoRechargeRequest(); // \Zernio\Model\UpdateAutoRechargeRequest

try {
    $result = $apiInstance->updateAutoRecharge($update_auto_recharge_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TreasuryApi->updateAutoRecharge: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **update_auto_recharge_request** | [**\Zernio\Model\UpdateAutoRechargeRequest**](../Model/UpdateAutoRechargeRequest.md)|  | |

### Return type

[**\Zernio\Model\AutoRecharge**](../Model/AutoRecharge.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
