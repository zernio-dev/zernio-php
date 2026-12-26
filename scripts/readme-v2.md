## v2

Use the Zernio API v2 (`https://api.zernio.com/v2`) under the `Zernio\V2` namespace. It uses the same API key as v1, and the v1 classes below are unchanged.

### Create the client

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

use Zernio\V2\Client\ZernioV2Client;

$v2 = new ZernioV2Client(['apiKey' => getenv('ZERNIO_API_KEY')]);
```

Options: `apiKey` (required), `baseUrl` (default `https://api.zernio.com/v2`), `timeout` in seconds (default 60) and `handler` (a Guzzle handler, for tests or proxies). Every request sends `User-Agent: zernio-php/<version> (v2)`.

`$v2->api(SomeApi::class)` returns a generated `Zernio\V2\Api\*` class wired to this client.

### List with a cursor

```php
use Zernio\V2\Api\AccountsApi;
use Zernio\V2\Client\Pages;

$accounts = $v2->api(AccountsApi::class);

$page = $accounts->listAccounts(limit: 50);
if ($page->getPagination()->getHasMore()) {
    $next = $accounts->listAccounts(limit: 50, cursor: $page->getPagination()->getNextCursor());
}

foreach (Pages::items(fn (?string $cursor) => $accounts->listAccounts(limit: 100, cursor: $cursor)) as $account) {
    echo $account->getId(), PHP_EOL;
}
```

`Pages::items` follows `pagination.nextCursor` while `pagination.hasMore` is true and stops with an exception if the API answers a cursor it was already sent.

### Writes get an idempotency key automatically

```php
use Zernio\V2\Api\AccountGroupsApi;
use Zernio\V2\Model\CreateAccountGroupRequest;

$group = $v2->api(AccountGroupsApi::class)->createAccountGroup(
    new CreateAccountGroupRequest(['name' => 'Launch accounts', 'account_ids' => ['acc_123']])
);
```

Operations that require an `Idempotency-Key` get a fresh UUID v4 per call when you do not pass one. The key is set once per call, before the `handler` you pass, so a retry middleware in that handler resends the same key. This release does not retry by itself. To choose the key yourself, pass it as the `$idempotency_key` argument of the method.

### Errors

Every non-2xx answer from a v2 call throws `Zernio\V2\Client\ZernioV2Error`:

```php
use Zernio\V2\Client\ZernioV2Error;

try {
    $accounts->getAccount('000000000000000000000000');
} catch (ZernioV2Error $error) {
    echo $error->status;      // 404
    echo $error->errorCode;   // account_not_found
    echo $error->type;        // not_found
    echo $error->getMessage();
    echo $error->requestId;   // quote it when you contact support
    var_dump($error->retryable, $error->param, $error->issues, $error->details);
}
```

Network failures and timeouts throw the same class with `status` 0 and `errorCode` `network_error` or `timeout`. If you build a `Zernio\V2\Api\*` class with your own Guzzle client instead of `ZernioV2Client`, convert the generated `Zernio\V2\ApiException` with `ZernioV2Error::fromApiException($exception)`.
