# Zernio\AccountsApi

Manage connected accounts: list, fetch, update, disconnect, and read account health.

All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**deleteAccount()**](AccountsApi.md#deleteAccount) | **DELETE** /v1/accounts/{accountId} | Disconnect account |
| [**getAccount()**](AccountsApi.md#getAccount) | **GET** /v1/accounts/{accountId} | Get account |
| [**getAccountHealth()**](AccountsApi.md#getAccountHealth) | **GET** /v1/accounts/{accountId}/health | Check account health |
| [**getAccountPosts()**](AccountsApi.md#getAccountPosts) | **GET** /v1/accounts/{accountId}/posts | List posts published on the platform |
| [**getAllAccountsHealth()**](AccountsApi.md#getAllAccountsHealth) | **GET** /v1/accounts/health | Check accounts health |
| [**getBlueskySettings()**](AccountsApi.md#getBlueskySettings) | **GET** /v1/accounts/{accountId}/bluesky-settings | Get Bluesky account settings |
| [**getChargebeeSettings()**](AccountsApi.md#getChargebeeSettings) | **GET** /v1/accounts/{accountId}/chargebee-settings | Get Chargebee sales settings |
| [**getFollowerStats()**](AccountsApi.md#getFollowerStats) | **GET** /v1/accounts/follower-stats | Get follower stats |
| [**getGohighlevelFunnelTracking()**](AccountsApi.md#getGohighlevelFunnelTracking) | **GET** /v1/accounts/{accountId}/gohighlevel-funnel-tracking | Get LeadConnector funnel tracking |
| [**getGohighlevelSettings()**](AccountsApi.md#getGohighlevelSettings) | **GET** /v1/accounts/{accountId}/gohighlevel-settings | Get LeadConnector account settings |
| [**getHubSpotSettings()**](AccountsApi.md#getHubSpotSettings) | **GET** /v1/accounts/{accountId}/hubspot-settings | Get HubSpot account settings |
| [**getInstagramFollowStatus()**](AccountsApi.md#getInstagramFollowStatus) | **GET** /v1/accounts/{accountId}/follow-status/{userId} | Check whether an Instagram user follows the account |
| [**getPaddleSettings()**](AccountsApi.md#getPaddleSettings) | **GET** /v1/accounts/{accountId}/paddle-settings | Get Paddle sales settings |
| [**getSalesforceSettings()**](AccountsApi.md#getSalesforceSettings) | **GET** /v1/accounts/{accountId}/salesforce-settings | Get Salesforce account settings |
| [**getSlackSettings()**](AccountsApi.md#getSlackSettings) | **GET** /v1/accounts/{accountId}/slack-settings | Get Slack account settings |
| [**getStoreSettings()**](AccountsApi.md#getStoreSettings) | **GET** /v1/accounts/{accountId}/store-settings | Get Shopify or WooCommerce store settings |
| [**getStripeSettings()**](AccountsApi.md#getStripeSettings) | **GET** /v1/accounts/{accountId}/stripe-settings | Get Stripe account settings |
| [**getTikTokCreatorInfo()**](AccountsApi.md#getTikTokCreatorInfo) | **GET** /v1/accounts/{accountId}/tiktok/creator-info | Get TikTok creator info |
| [**getWhopSettings()**](AccountsApi.md#getWhopSettings) | **GET** /v1/accounts/{accountId}/whop-settings | Get Whop sales settings |
| [**grantBusinessPartner()**](AccountsApi.md#grantBusinessPartner) | **POST** /v1/accounts/{accountId}/business-partners | Share the Page with a partner business |
| [**listAccounts()**](AccountsApi.md#listAccounts) | **GET** /v1/accounts | List accounts |
| [**listBusinessPartners()**](AccountsApi.md#listBusinessPartners) | **GET** /v1/accounts/{accountId}/business-partners | List partner businesses of the Page |
| [**listGohighlevelAudienceSyncs()**](AccountsApi.md#listGohighlevelAudienceSyncs) | **GET** /v1/accounts/{accountId}/gohighlevel-audiences | List LeadConnector tag audience syncs |
| [**listHubSpotContactProperties()**](AccountsApi.md#listHubSpotContactProperties) | **GET** /v1/accounts/{accountId}/hubspot-settings/contact-properties | List HubSpot contact properties |
| [**listTikTokCommercialMusic()**](AccountsApi.md#listTikTokCommercialMusic) | **GET** /v1/accounts/{accountId}/tiktok/commercial-music | List trending commercial music |
| [**moveAccountToProfile()**](AccountsApi.md#moveAccountToProfile) | **PATCH** /v1/accounts/{accountId} | Move account to another profile |
| [**revokeBusinessPartner()**](AccountsApi.md#revokeBusinessPartner) | **DELETE** /v1/accounts/{accountId}/business-partners | Revoke a partner business from the Page |
| [**searchTikTokLocations()**](AccountsApi.md#searchTikTokLocations) | **GET** /v1/accounts/{accountId}/tiktok/locations | Search TikTok location tags |
| [**sendGohighlevelPastWonDeals()**](AccountsApi.md#sendGohighlevelPastWonDeals) | **POST** /v1/accounts/{accountId}/gohighlevel-won-deals-backfill | Send past LeadConnector won deals as conversions |
| [**startGohighlevelAudienceSync()**](AccountsApi.md#startGohighlevelAudienceSync) | **POST** /v1/accounts/{accountId}/gohighlevel-audiences | Sync a LeadConnector tag to ad audiences |
| [**stopGohighlevelAudienceSync()**](AccountsApi.md#stopGohighlevelAudienceSync) | **DELETE** /v1/accounts/{accountId}/gohighlevel-audiences/{syncId} | Stop a LeadConnector tag audience sync |
| [**updateAccount()**](AccountsApi.md#updateAccount) | **PUT** /v1/accounts/{accountId} | Update account |
| [**updateBlueskySettings()**](AccountsApi.md#updateBlueskySettings) | **PATCH** /v1/accounts/{accountId}/bluesky-settings | Update Bluesky account settings |
| [**updateChargebeeSettings()**](AccountsApi.md#updateChargebeeSettings) | **PATCH** /v1/accounts/{accountId}/chargebee-settings | Update Chargebee sales settings |
| [**updateGohighlevelSettings()**](AccountsApi.md#updateGohighlevelSettings) | **PATCH** /v1/accounts/{accountId}/gohighlevel-settings | Update LeadConnector account settings |
| [**updateHubSpotSettings()**](AccountsApi.md#updateHubSpotSettings) | **PATCH** /v1/accounts/{accountId}/hubspot-settings | Update HubSpot account settings |
| [**updatePaddleSettings()**](AccountsApi.md#updatePaddleSettings) | **PATCH** /v1/accounts/{accountId}/paddle-settings | Update Paddle sales settings |
| [**updateSalesforceSettings()**](AccountsApi.md#updateSalesforceSettings) | **PATCH** /v1/accounts/{accountId}/salesforce-settings | Update Salesforce account settings |
| [**updateSlackSettings()**](AccountsApi.md#updateSlackSettings) | **PATCH** /v1/accounts/{accountId}/slack-settings | Update Slack account settings |
| [**updateStoreSettings()**](AccountsApi.md#updateStoreSettings) | **PATCH** /v1/accounts/{accountId}/store-settings | Update Shopify or WooCommerce store settings |
| [**updateStripeSettings()**](AccountsApi.md#updateStripeSettings) | **PATCH** /v1/accounts/{accountId}/stripe-settings | Update Stripe account settings |
| [**updateWhopSettings()**](AccountsApi.md#updateWhopSettings) | **PATCH** /v1/accounts/{accountId}/whop-settings | Update Whop sales settings |
| [**verifyGohighlevelFunnelTracking()**](AccountsApi.md#verifyGohighlevelFunnelTracking) | **POST** /v1/accounts/{accountId}/gohighlevel-funnel-tracking/verify | Check the Zernio tag on a LeadConnector funnel page |


## `deleteAccount()`

```php
deleteAccount($account_id, $purge): \Zernio\Model\DeleteAccount200Response
```

Disconnect account

Disconnects an account. Disconnecting or deleting an Outlook parent account also disconnects its active shared mailboxes. Zernio deletes each mailbox's inbox history after its own one-hour grace period unless you reconnect that mailbox.  Disconnecting triggers `account.disconnected` with `disconnectionType` set to `intentional`. It clears stored access and refresh tokens, removes the account from groups and deletes imported posts and account statistics.  Linked ad accounts with separate credentials also disconnect. Zernio can move ad records to another connection that still has access before deleting the remaining ad records for this account.  By default, Zernio keeps the connection and inbox for 1 hour, until `gracePeriodEndsAt`. Reconnect the same account on the same profile during this period to keep its `accountId` and pending posts. Overdue posts can still publish if less than 7 days late.  For a WhatsApp Business app number, the grace period is 7 days if Meta already disconnected it. Otherwise, Zernio keeps the number and synced chat history for 30 days and returns a `whatsapp_history_retained` warning.  Reconnect the same number on its original profile within those 30 days to restore its chat history. Another workspace gets a new account without that history.  Cleanup deletes the connection after the grace period. Pass `purge=true` to skip the wait, including WhatsApp history retention. During the grace period, a new disconnect request returns 404, but `purge=true` still works without repeating the disconnect or its webhook.  To request attachment cleanup, purge conversations before deleting the connection. Zernio uses the messages to find stored attachments and may delete files used elsewhere. To remove only one Outlook shared mailbox, use its own `accountId` for both calls.  1. Call `POST /v2/conversations/purge` with `{\"confirm\":true,\"accountId\":\"<accountId>\"}` and an `Idempotency-Key` header. Use a full-access API key from a workspace owner or admin with inbox access. Omitting `accountId` from this request can erase the entire workspace inbox.  Wait for success and check that `accountsPurged` is 1. Only the specified inbox counts. If you delete an Outlook parent in step 2, its active shared mailboxes also disconnect, even when this count is 1.  2. Call `DELETE /v1/accounts/{accountId}?purge=true` with the same account ID. Check that `purged` is true. The response omits `gracePeriodEndsAt`.  If the connection changes before the disconnect starts, the purge can return 409. Check the current connection before retrying.  A true `purged` value confirms removal of the connection. A reconnect or another deletion can prevent this request from removing it. Pending post deliveries can already be cancelled in that case.  Connection cleanup removes messages, conversations and account-specific contact channels. Contacts stay if they have another channel. Otherwise, cleanup deletes them. It also removes forwarding rules, provider subscriptions and account blog articles. Some analytics are deleted asynchronously with no fixed completion time.  Published and cancelled posts remain in the workspace as its own history. Pending deliveries to this account are cancelled. Deliveries already in progress can finish. These post records and their media have no fixed deletion date.  If you skip the conversation purge, Zernio only attempts attachment cleanup for Google Chat. Files can remain indefinitely, even after a successful conversation purge or account deletion. Neither operation removes messages or posts from the social platform.  Only a successful `purge=true` deletion queues redaction of legacy comment automation logs created before deletion with this account ID. This includes direct messages and story replies. Ordinary disconnect and grace period cleanup leave these logs unchanged. You cannot select one person.  Redaction clears names, usernames, comment and reply text, follower details, collected email addresses and phone numbers, and free text in errors and skip reasons. Exports keep recipients but lose these values from redacted logs. Other records may still supply contact details.  We erase most content within about an hour. We check daily for finished conversations and clear all eligible content within 7 days, even for open conversations. Logs without the original account ID can keep personal details indefinitely.  If you moved an automation to another account, a later interaction can add new data to the same log.  Legacy logs keep log, automation, account, commenter, comment, post, incoming and outgoing message IDs and platform error trace IDs indefinitely. Message hashes, tracked URLs, statuses, timestamps, billing, click and receipt records also have no fixed deletion date. URLs may contain personal details.  Newer comment runs can keep comment IDs and recipient details beyond 90 days. Older runs are eligible for removal in monthly batches, with no guaranteed removal date.  WhatsApp removal records can keep the business account ID, phone number ID and phone number indefinitely. Separate repeat protection records can retain recipient identifiers until you delete the automation. Your repeat settings determine when another message can be sent.  These retention periods run independently of account deletion. Expired records may remain until cleanup runs.  - WhatsApp delivery failures expire after 1 hour. Recent comment references, mentions and ordinary comment deduplication records expire after 7 days. Daily samples of unmatched comments expire 14 days after the first sample that day. - Webhook logs expire after 30 days. Request logs, contact delivery records and completed analytics deletion records expire after 90 days, measured from the last update for deliveries and completion for deletions. - Cached Facebook author details expire after 180 days. Tracked links and recipient IDs stored separately by the newer automation engine expire after 365 days. Automation events expire after 400 days.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$purge = false; // bool | Skip the grace period and delete the connection and inbox history, including WhatsApp chats. Also queues redaction of eligible comment automation logs. Identifiers, workspace posts and other records remain. Accepts true or false, including during the grace period.

try {
    $result = $apiInstance->deleteAccount($account_id, $purge);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->deleteAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **purge** | **bool**| Skip the grace period and delete the connection and inbox history, including WhatsApp chats. Also queues redaction of eligible comment automation logs. Identifiers, workspace posts and other records remain. Accepts true or false, including during the grace period. | [optional] [default to false] |

### Return type

[**\Zernio\Model\DeleteAccount200Response**](../Model/DeleteAccount200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAccount()`

```php
getAccount($account_id): \Zernio\Model\GetAccount200Response
```

Get account

Returns one connected account, in the same shape as an item of `GET /v1/accounts`.  The same access rules apply: a key or a team member limited to some profiles gets a 404 for an account outside them.  An account the list leaves out by default is still returned when you name it:  - one over the plan's profile limit - one on a creator profile - an ad account listed behind its ads login  A malformed `accountId` returns 400; an unknown account, or one you cannot access, returns 404.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getAccount($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetAccount200Response**](../Model/GetAccount200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAccountHealth()`

```php
getAccountHealth($account_id): \Zernio\Model\GetAccountHealth200Response
```

Check account health

Returns detailed health info for a specific account including token status, permissions, and recommendations.  A failing or stalled analytics sync (see `analyticsSync`) raises a healthy account to at least `warning`.  An X account whose analytics is off has `analyticsOff` with the reason. It never changes `status`: `analyticsSync` then keeps the date of the last read.  An account the platform has restricted or banned is `error`, with the platform's reason in `issues` and a recommendation that says reconnecting does not lift it.  ### Facebook, Instagram and Threads  The token is also probed live. A probe Meta refuses with a dead-token error sets `tokenStatus.valid` to `false` and names Meta's code, subcode and fbtrace in `issues`.  The exception: if an analytics sync succeeded with that token in the last six hours, the token stays `valid` and `issues` reports the probe as inconclusive, since Meta answers a transient 190 to live tokens now and then.  Neither verdict disconnects the account. That happens only when a real operation fails, and `account.disconnected` is sent.  ### WhatsApp  The response also includes `platformConnection`, a live probe of the Meta link behind the channel (the same read as `GET /v1/whatsapp/number-info`).  The OAuth token can be perfectly valid while Meta refuses to serve the phone-number object (for example after a phone-side coexistence disconnect). So `tokenStatus` alone is not a liveness signal for WhatsApp.  - When the Meta link is dead, `platformConnection.status` is `disconnected` and the overall `status` is `error`. - When Meta reports that the number's inbound message webhook does not reach Zernio, or subscribing the number's WhatsApp Business Account to Zernio's webhooks failed at connect, `platformConnection.inboundWebhookSubscribed` is `false`, an entry is added to `issues`, and the overall `status` is at least `warning`. - When the hourly check saw Meta route the number through a WhatsApp Business Account Zernio cannot access (another provider took the number), `platformConnection.movedToAnotherProvider` is `true` and `inboundWebhookSubscribed` is `false`. - When `platformConnection.movedToAnotherProvider` is `true`, the issue says the number is now connected to another provider in Meta, the recommendation is to reconnect it in Zernio, and the overall `status` is `error`. - When `platformConnection.phoneStatus` is anything other than `CONNECTED`, an entry is added to `issues` and the overall `status` is at least `warning`; `BANNED` makes it `error`. `disconnectReason` stays null, since reconnecting does not lift a Meta status. - When Meta reports `platformConnection.canSendMessage` as `BLOCKED` (for example a payment-method error on the WhatsApp Business Account), an entry is added to `issues` with Meta's own reason, the recommendation is Meta's suggested fix, and the overall `status` is at least `warning`. `LIMITED` does not change `status`. Reconnecting does not lift it. - When sends to one country keep failing with error 130497 (3 failures within 7 days, none delivered there since), an entry naming the country is added to `issues` and `status` is at least `warning`. The recommendation says how Meta lifts it. A delivered send there clears it. - `coexistenceHistorySync` reports the latest chat history request of a coexistence number. Meta shares a number's chat history only once until the number is disconnected inside the WhatsApp Business app. - When Meta refused because an earlier connection already used it (Meta error 135000, or 4 after rapid reconnects) and this account holds no imported history, `coexistenceHistorySync.status` is `already_synced` and an entry is added to `issues`. It never changes the overall `status`. - The recommendation then gives the steps that get a new import: disconnect inside the WhatsApp Business app (Settings > Account > Business Platform), then connect the number again. Removing the account in Zernio and connecting it again does not.  ### LINE  The response also includes `lineWebhook`, a live read of the channel's webhook settings at LINE. It is one LINE call per request, given up after a few seconds, and skipped while the account is inactive or needs reconnecting.  If LINE rejects the channel credentials during that read, the account is flagged for reconnection and the overall `status` is `error`.  - `active: false` means Webhooks are turned off in LINE Official Account Manager, so LINE sends nothing to Zernio. An entry is added to `issues` with the fix (Settings > Response settings > Webhooks) and the overall `status` is at least `warning`. - `destination` is `other` when the channel's webhook URL points at another integration, `another_zernio_account` when the same channel is connected to another Zernio account that now receives its events, and `missing` when none is set. Each adds an entry to `issues` and makes the overall `status` at least `warning`. - Both are `null` when LINE could not be read; nothing is added to `issues` then.  ### Standalone ads connections (`googleads`, `redditads`, `microsoftads`)  A connection that cannot serve requests until a fresh OAuth repairs it adds an entry to `issues`. It also adds a recommendation to call `GET /v1/connect/{platform}/ads`, whose `authUrl` reconnects the same account.  On `redditads` this is a connection authorized before Zernio needed a Reddit permission it now uses (for example `adsconversions`). Reddit refuses those requests until the user reconnects and allows every permission on Reddit's consent screen.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The account ID to check

try {
    $result = $apiInstance->getAccountHealth($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getAccountHealth: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The account ID to check | |

### Return type

[**\Zernio\Model\GetAccountHealth200Response**](../Model/GetAccountHealth200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAccountPosts()`

```php
getAccountPosts($account_id, $limit, $cursor): \Zernio\Model\GetAccountPosts200Response
```

List posts published on the platform

Returns the most recent posts that exist on the platform for a connected account, newest first, read live from the platform API. This covers everything on the account, including posts that were never created through Zernio. LinkedIn personal profiles are the exception: their list is always empty.  ### LinkedIn personal profiles  The list is always empty, even for posts published through Zernio: LinkedIn restricts `r_member_social`, so personal profiles have no listing API. To get the metrics of a post published outside Zernio, import it via `POST /v1/posts/sync-external` with `url` or `postId`. Organization pages list their posts.  ### Pagination  Returns `limit` posts (25 by default, up to 100). When `pagination.hasMore` is true, send `pagination.nextCursor` back as `cursor` for the next, older page, until `nextCursor` is null.  On TikTok only the newest page is available for now: `pagination.hasMore` is always false there.  On X:  - Every page, the first one included, is a separate X read billed through your X API usage. You control the cost by choosing whether to fetch the next page. - A page reads `limit` tweets. X reads at least 5 per request, so a `limit` below 5 is billed as 5 tweets. A tweet read again on the same UTC day is not billed twice. - A page can hold fewer than `limit` posts, because replies and reposts are left out. - X serves only the newest 800 tweets of a timeline, so `hasMore` turns false past that.  Use it to obtain the platform's own post id, which the analytics endpoints take as input. On YouTube the returned `id` is the video ID that `GET /v1/analytics/youtube/daily-views`, `/video-retention` and `/demographics` expect as `videoId`, so this endpoint is what backs a video picker in your own UI.  ### Platform-specific fields  Not every field applies to every platform. Absent fields are omitted from the response.  - `reactionCount`: Facebook and LinkedIn. - `shareCount`: platform dependent. - `cid`: the Bluesky content id needed to reply. - `subreddit`: Reddit only. - `title`, `description`, `link`, `boardId` and `boardOwnerUsername`: Pinterest only (the native Pin values; `message` keeps title and description joined). - `isOwner`: Pinterest and Facebook. On Pinterest, true for a Pin the account created and false for a Pin it saved from another user, so keep `isOwner: true` to import only its own Pins. On Facebook, false marks a collab post by another Page.  ### Expired tokens  The account's token is refreshed before the call when it has expired. When the refresh cannot recover it, the response is a 401 with code `TOKEN_EXPIRED` and the account has to be reconnected.  ### X reads that cannot be paid  An X read is refused with a 402, never an empty list, when the balance is at $0 (`insufficient_balance` or `usage_limit_reached`, with `funding_url`), the X spend cap is reached, or the workspace has no billing set up.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$limit = 25; // int | Page size. Values above the maximum return 400 rather than being clamped.
$cursor = 'cursor_example'; // string | `pagination.nextCursor` of the previous page, sent back unchanged. An unreadable cursor returns 400.

try {
    $result = $apiInstance->getAccountPosts($account_id, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getAccountPosts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **limit** | **int**| Page size. Values above the maximum return 400 rather than being clamped. | [optional] [default to 25] |
| **cursor** | **string**| &#x60;pagination.nextCursor&#x60; of the previous page, sent back unchanged. An unreadable cursor returns 400. | [optional] |

### Return type

[**\Zernio\Model\GetAccountPosts200Response**](../Model/GetAccountPosts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getAllAccountsHealth()`

```php
getAllAccountsHealth($profile_id, $platform, $status): \Zernio\Model\GetAllAccountsHealth200Response
```

Check accounts health

Returns health status of all connected accounts including token validity, permissions, and issues needing attention. A failing or stalled analytics sync (see `analyticsSync`) raises a healthy account to at least warning.  An X account whose analytics is off has `analyticsOff` with the reason. It never changes `status`: `analyticsSync` then keeps the date of the last read.  An account the platform has restricted or banned (for example a WhatsApp number Meta reports as BANNED) is `error`, with the platform's reason in `issues`. `needsReconnect` stays false, since reconnecting does not lift it.  A WhatsApp number whose incoming messages stopped reaching Zernio (seen by the hourly check of the number at Meta) adds an entry to `issues` and is at least `warning`.  When Meta routes the number through a WhatsApp Business Account Zernio cannot access (another provider took it), it is `error` and the issue says to reconnect the number in Zernio.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Filter by profile ID
$platform = 'platform_example'; // string | Filter by platform
$status = 'status_example'; // string | Filter by health status

try {
    $result = $apiInstance->getAllAccountsHealth($profile_id, $platform, $status);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getAllAccountsHealth: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Filter by profile ID | [optional] |
| **platform** | **string**| Filter by platform | [optional] |
| **status** | **string**| Filter by health status | [optional] |

### Return type

[**\Zernio\Model\GetAllAccountsHealth200Response**](../Model/GetAllAccountsHealth200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getBlueskySettings()`

```php
getBlueskySettings($account_id): \Zernio\Model\GetBlueskySettings200Response
```

Get Bluesky account settings

Returns the account's default post languages (defaultLangs), applied at publish time whenever a post's platformSpecificData.langs is absent. Null when no default is set.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getBlueskySettings($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getBlueskySettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetBlueskySettings200Response**](../Model/GetBlueskySettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getChargebeeSettings()`

```php
getChargebeeSettings($account_id): \Zernio\Model\GetPaddleSettings200Response
```

Get Chargebee sales settings

Read whether a connected Chargebee account's sales go to the ad platforms, and since when.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getChargebeeSettings($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getChargebeeSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetPaddleSettings200Response**](../Model/GetPaddleSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getFollowerStats()`

```php
getFollowerStats($account_ids, $profile_id, $from_date, $to_date, $granularity, $limit, $cursor): \Zernio\Model\FollowerStatsResponse
```

Get follower stats

Returns follower count history and growth metrics for connected accounts. Requires analytics access. Follower counts are refreshed once per day.  ### Limits  - At most 25 accounts per request: up to 25 `accountIds`, or a page of accounts. More than 25 `accountIds` returns 400. - Without `accountIds`, the response is the first page of 25 accounts even when `limit` and `cursor` are omitted. Pass `pagination.nextCursor` back as `cursor` for the next one. - When that default page cuts the list, the response also carries a `warning` and the headers `X-Result-Truncated: true` and `X-Result-Limit: 25`. - At most 1 year between `fromDate` and `toDate`. A longer range is cut to the year before `toDate`: `dateRange.from` shows where the data starts and the response carries a `warning`.  The newer way to read this is `GET /v1/metrics/accounts` with `metrics=followers` and the granularity you need. `followersGrowth` works with `granularity=total` only.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_ids = 'account_ids_example'; // string | Comma-separated list of up to 25 account IDs. Optional: without it, the response pages through all your accounts.
$profile_id = 'profile_id_example'; // string | Filter by profile ID
$from_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date in YYYY-MM-DD format (defaults to one year before toDate). An earlier date is moved to one year before toDate.
$to_date = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date in YYYY-MM-DD format (defaults to today)
$granularity = 'daily'; // string | Data aggregation level
$limit = 56; // int | Accounts per page, ordered by account id; the response carries `pagination.nextCursor`. Without limit or cursor, a request without accountIds still gets a first page of 25.
$cursor = 'cursor_example'; // string | Opaque cursor from a previous response's `pagination.nextCursor`; returns the next page of `limit` accounts (25 when limit is omitted). A cursor we cannot parse returns 400.

try {
    $result = $apiInstance->getFollowerStats($account_ids, $profile_id, $from_date, $to_date, $granularity, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getFollowerStats: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_ids** | **string**| Comma-separated list of up to 25 account IDs. Optional: without it, the response pages through all your accounts. | [optional] |
| **profile_id** | **string**| Filter by profile ID | [optional] |
| **from_date** | **\DateTime**| Start date in YYYY-MM-DD format (defaults to one year before toDate). An earlier date is moved to one year before toDate. | [optional] |
| **to_date** | **\DateTime**| End date in YYYY-MM-DD format (defaults to today) | [optional] |
| **granularity** | **string**| Data aggregation level | [optional] [default to &#39;daily&#39;] |
| **limit** | **int**| Accounts per page, ordered by account id; the response carries &#x60;pagination.nextCursor&#x60;. Without limit or cursor, a request without accountIds still gets a first page of 25. | [optional] |
| **cursor** | **string**| Opaque cursor from a previous response&#39;s &#x60;pagination.nextCursor&#x60;; returns the next page of &#x60;limit&#x60; accounts (25 when limit is omitted). A cursor we cannot parse returns 400. | [optional] |

### Return type

[**\Zernio\Model\FollowerStatsResponse**](../Model/FollowerStatsResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getGohighlevelFunnelTracking()`

```php
getGohighlevelFunnelTracking($account_id): \Zernio\Model\GohighlevelFunnelTracking
```

Get LeadConnector funnel tracking

Get the Zernio tag for a connected LeadConnector sub-account's funnels and websites, created on the first call, and the line to paste into each funnel's tracking code (the funnel's Settings, then Head tracking code).  Each funnel and website says whether it already carries the tag, and `live` whether the tag has sent its first visit. Visits on tagged pages tie ad clicks to the leads and sales LeadConnector records.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The LeadConnector account id from `listAccounts`.

try {
    $result = $apiInstance->getGohighlevelFunnelTracking($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getGohighlevelFunnelTracking: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The LeadConnector account id from &#x60;listAccounts&#x60;. | |

### Return type

[**\Zernio\Model\GohighlevelFunnelTracking**](../Model/GohighlevelFunnelTracking.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getGohighlevelSettings()`

```php
getGohighlevelSettings($account_id): \Zernio\Model\GetGohighlevelSettings200Response
```

Get LeadConnector account settings

Read a connected LeadConnector sub-account and what Zernio relays from it and writes back to it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getGohighlevelSettings($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getGohighlevelSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetGohighlevelSettings200Response**](../Model/GetGohighlevelSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getHubSpotSettings()`

```php
getHubSpotSettings($account_id): \Zernio\Model\GetHubSpotSettings200Response
```

Get HubSpot account settings

Read a connected HubSpot portal and what Zernio syncs to it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getHubSpotSettings($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getHubSpotSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetHubSpotSettings200Response**](../Model/GetHubSpotSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInstagramFollowStatus()`

```php
getInstagramFollowStatus($account_id, $user_id, $refresh): \Zernio\Model\GetInstagramFollowStatus200Response
```

Check whether an Instagram user follows the account

Resolves the follow relationship between an Instagram user and the connected account, plus their public profile counters.  `userId` is the Instagram-scoped id (IGSID) Meta gives you on a webhook: `sender.id` on `message.received`, `comment.author.id` on `comment.received`.  ### When it cannot be resolved  **Meta only answers for people who have MESSAGED the account.** Commenting grants no consent, so a commenter who has never DMed you is unresolvable. That is a platform rule, not a limitation of this endpoint.  When it cannot be resolved the response is still `200` with `isFollower: null` and an `unavailableReason`, because \"unknown\" is a normal state to branch on:  - `consent_required`: the user has never messaged this account. - `dm_access_disabled`: the account owner turned off Instagram Direct API access. - `not_messageable`: the id is not a messaging-scoped id. - `error`: a transient Graph API failure.  ### Gating comment automations  To gate a comment automation on this, use the automation's `audience` rules instead of calling this per comment. They run the same lookup only on comments that actually match a keyword, and can ask the commenter to confirm with one tap.  ### Caching  Answers are cached briefly per (account, user). Pass `refresh=true` right after asking someone to follow, so a follow from a moment ago is visible.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Instagram account ID
$user_id = 'user_id_example'; // string | Instagram-scoped user id (IGSID) from a webhook payload
$refresh = True; // bool | Re-query Meta even when it could not resolve this user in the last 2 minutes. A known follow status is always re-checked live.

try {
    $result = $apiInstance->getInstagramFollowStatus($account_id, $user_id, $refresh);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getInstagramFollowStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Instagram account ID | |
| **user_id** | **string**| Instagram-scoped user id (IGSID) from a webhook payload | |
| **refresh** | **bool**| Re-query Meta even when it could not resolve this user in the last 2 minutes. A known follow status is always re-checked live. | [optional] |

### Return type

[**\Zernio\Model\GetInstagramFollowStatus200Response**](../Model/GetInstagramFollowStatus200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPaddleSettings()`

```php
getPaddleSettings($account_id): \Zernio\Model\GetPaddleSettings200Response
```

Get Paddle sales settings

Read whether a connected Paddle account's sales go to the ad platforms, and since when.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getPaddleSettings($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getPaddleSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetPaddleSettings200Response**](../Model/GetPaddleSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getSalesforceSettings()`

```php
getSalesforceSettings($account_id): \Zernio\Model\GetSalesforceSettings200Response
```

Get Salesforce account settings

Read a connected Salesforce org and what Zernio syncs to it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getSalesforceSettings($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getSalesforceSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetSalesforceSettings200Response**](../Model/GetSalesforceSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getSlackSettings()`

```php
getSlackSettings($account_id): \Zernio\Model\GetSlackSettings200Response
```

Get Slack account settings

Returns the connected Slack channel details and the default message identity (name and avatar shown as the author on every post, with Slack's APP badge). The identity applies to messages only; the app's own Slack profile is global and cannot be changed per workspace.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getSlackSettings($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getSlackSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetSlackSettings200Response**](../Model/GetSlackSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getStoreSettings()`

```php
getStoreSettings($account_id): \Zernio\Model\GetStoreSettings200Response
```

Get Shopify or WooCommerce store settings

Read whether a connected Shopify store's or WordPress (WooCommerce) site's orders go to the ad platforms.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getStoreSettings($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getStoreSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetStoreSettings200Response**](../Model/GetStoreSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getStripeSettings()`

```php
getStripeSettings($account_id): \Zernio\Model\GetStripeSettings200Response
```

Get Stripe account settings

Read a connected Stripe account and whether its sales go to the ad platforms.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getStripeSettings($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getStripeSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetStripeSettings200Response**](../Model/GetStripeSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTikTokCreatorInfo()`

```php
getTikTokCreatorInfo($account_id, $media_type): \Zernio\Model\GetTikTokCreatorInfo200Response
```

Get TikTok creator info

Returns TikTok creator details, available privacy levels, posting limits, and commercial content options for a specific TikTok account. Only works with TikTok accounts.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The TikTok account ID
$media_type = 'video'; // string | The media type to get creator info for (affects available interaction settings)

try {
    $result = $apiInstance->getTikTokCreatorInfo($account_id, $media_type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getTikTokCreatorInfo: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The TikTok account ID | |
| **media_type** | **string**| The media type to get creator info for (affects available interaction settings) | [optional] [default to &#39;video&#39;] |

### Return type

[**\Zernio\Model\GetTikTokCreatorInfo200Response**](../Model/GetTikTokCreatorInfo200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getWhopSettings()`

```php
getWhopSettings($account_id): \Zernio\Model\GetPaddleSettings200Response
```

Get Whop sales settings

Read whether a connected Whop account's sales go to the ad platforms, and since when. The account is the Whop connection (platform `whopads`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->getWhopSettings($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->getWhopSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\GetPaddleSettings200Response**](../Model/GetPaddleSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `grantBusinessPartner()`

```php
grantBusinessPartner($account_id, $grant_business_partner_request): \Zernio\Model\GrantBusinessPartner200Response
```

Share the Page with a partner business

Grants a partner business portfolio tasks on the Facebook Page behind this account.  With `ADVERTISE`, the partner can run ads for the Page from ad accounts in its own portfolio. This is how an integrator advertises for an end user without touching the end user's ad accounts.  ### Responses  - `422`: the Page is outside any business portfolio. Meta only lets a user token share a Page that a portfolio owns, so claim it into one at business.facebook.com first. - `200` with `alreadyShared: true` and the tasks the partner currently holds: the portfolio already has access. Meta refuses a second grant instead of replacing its tasks.  To change a partner's tasks, revoke and grant again.  ### After the grant  The partner assigns its own people to the Page with `POST /v1/ads/page-users`; Meta does not assign partner admins automatically.  The Instagram professional account linked to the Page is returned in `page` so the partner can reference it. Meta exposes no API to share Instagram accounts; that is done in Business Settings.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id of the Facebook or Instagram account.
$grant_business_partner_request = {"businessId":"1234567890123","permittedTasks":["ADVERTISE","ANALYZE"]}; // \Zernio\Model\GrantBusinessPartnerRequest

try {
    $result = $apiInstance->grantBusinessPartner($account_id, $grant_business_partner_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->grantBusinessPartner: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id of the Facebook or Instagram account. | |
| **grant_business_partner_request** | [**\Zernio\Model\GrantBusinessPartnerRequest**](../Model/GrantBusinessPartnerRequest.md)|  | |

### Return type

[**\Zernio\Model\GrantBusinessPartner200Response**](../Model/GrantBusinessPartner200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAccounts()`

```php
listAccounts($profile_id, $platform, $status, $search, $category, $sort, $order, $include_over_limit, $exclude_hidden, $platforms, $ad_account_rows, $include_creator_accounts, $include_sandbox, $include_status_counts, $page, $limit, $cursor, $profile_ids, $per_profile): \Zernio\Model\AccountsListResponse
```

List accounts

Returns connected accounts. Only includes accounts within the plan limit by default. Follower data requires analytics access.  ### Pagination  Server-side pagination is optional. When omitted, the dashboard gets every account, while an API key or OAuth app gets at most 500: the first cursor page, ordered by account id.  When that cap cuts the list, the response carries `warning` and `pagination.nextCursor`, plus the `X-Result-Truncated: true` and `X-Result-Limit: 500` headers. Pass `nextCursor` back as `cursor` (with `limit`) to list the rest.  - Cursor paging: send `limit` alone for the first page, then pass `pagination.nextCursor` back as `cursor` until it is null. Pages are ordered by account id, so accounts added or removed between calls never shift a page. Cannot be combined with `page`, `sort` or `perProfile`. - Offset paging: send `page` and `limit` together. Out-of-range page/limit values are rejected with 400 rather than silently clamped.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Filter accounts by profile ID. Must be a valid ObjectId.
$platform = 'platform_example'; // string | Filter accounts by platform (e.g. \"instagram\", \"twitter\").
$status = 'status_example'; // string | Filter accounts by connection status. `connected` returns healthy accounts; `disconnected` returns accounts that need reconnection (per the same reconnection check surfaced in the dashboard). Omit to return accounts in any status. When combined with page/limit, pagination totals reflect the filtered result set.
$search = 'search_example'; // string | Case-insensitive match on the account username, display name or platform user id. A 24-character hexadecimal value is read as an account id and matches only that exact account. Combine with page/limit to paginate the matches.
$category = 'category_example'; // string | Only accounts of this kind. ads = ad accounts (Meta, Google, LinkedIn, Pinterest, TikTok, X, OpenAI, Reddit, Microsoft), communication = WhatsApp, Telegram, Discord, Slack, iMessage, LINE and WeChat, blogs = Shopify and WordPress, crm = HubSpot and Salesforce, analytics = Google Analytics, Search Console, Stripe, Tag Manager and Axon, social = every other platform.
$sort = 'sort_example'; // string | Sort an offset-paginated listing (page and limit) by account name, platform, profile name, status (accounts needing a reconnect first when ascending) or connection date. Ties keep the default order: platform, then newest first.
$order = 'asc'; // string | Direction for `sort`.
$include_over_limit = false; // bool | When true, includes accounts from over-limit profiles.
$exclude_hidden = false; // bool | When true, leaves out accounts the dashboard does not show as connections:  - posting accounts with `enabled: false` (ads accounts are always kept, whatever their `enabled` value); - the internal `sms` and `phone` accounts behind each phone number.  Applied before pagination, so page totals and `statusCounts` count only the remaining accounts. Sandbox accounts added by `includeSandbox` are appended after this filter. Accepts `true` or `false` in any letter case; any other value returns 400.
$platforms = 'platforms_example'; // string | Comma-separated platforms (up to 50) to list together, the several-platform form of `platform`. Applied before pagination.
$ad_account_rows = false; // bool | When true, lists every ads account row, one per ad account. By default an API key or OAuth app sees each ads login once per profile and platform, as the single ads connection it had before rows per ad account: its oldest row.  Only changes the result once ads are connected as one row per ad account; until then the two shapes are the same. Applied before pagination. Accepts `true` or `false` in any letter case; any other value returns 400.
$include_creator_accounts = false; // bool | When true, also lists the accounts creators connected to your creator campaigns. They sit on creator profiles, which `GET /v1/profiles` does not list, and are left out by default.  Asking for one creator profile by `profileId` lists its accounts either way. Applied before pagination. Accepts `true` or `false` in any letter case; any other value returns 400.
$include_sandbox = false; // bool | When true, appends the shared WhatsApp sandbox account and the iMessage sandbox account to the list when they are active, honouring `platform` but no other filter.  Ignored on a paginated request (page, limit or cursor) and together with `perProfile`. Accepts `true` or `false` in any letter case; any other value returns 400.
$include_status_counts = false; // bool | When true, the response carries `statusCounts`: how many accounts match every other filter of the request (with `status` lifted) in total and how many of those need a reconnection. Accepts `true` or `false` in any letter case; any other value returns 400.
$page = 56; // int | Page number (1-based) for offset paging. Requires limit; omit page, limit and cursor for an unpaged listing (at most 500 accounts for an API key or OAuth app).
$limit = 56; // int | Page size. With page, an offset page; alone or with cursor, a cursor page.
$cursor = 'cursor_example'; // string | Opaque cursor from a previous response's `pagination.nextCursor`; returns the next page of `limit` accounts (500 when limit is omitted). A cursor we cannot parse returns 400. Cannot be combined with page.
$profile_ids = 'profile_ids_example'; // string | Comma-separated profile IDs (up to 50) to preview, together with perProfile. The response then also carries `profileTotals`.
$per_profile = 56; // int | Return a preview of each profile in profileIds: the newest account of every platform it has, topped up to at least N. Requires profileIds; cannot be combined with page, limit or cursor.

try {
    $result = $apiInstance->listAccounts($profile_id, $platform, $status, $search, $category, $sort, $order, $include_over_limit, $exclude_hidden, $platforms, $ad_account_rows, $include_creator_accounts, $include_sandbox, $include_status_counts, $page, $limit, $cursor, $profile_ids, $per_profile);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->listAccounts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Filter accounts by profile ID. Must be a valid ObjectId. | [optional] |
| **platform** | **string**| Filter accounts by platform (e.g. \&quot;instagram\&quot;, \&quot;twitter\&quot;). | [optional] |
| **status** | **string**| Filter accounts by connection status. &#x60;connected&#x60; returns healthy accounts; &#x60;disconnected&#x60; returns accounts that need reconnection (per the same reconnection check surfaced in the dashboard). Omit to return accounts in any status. When combined with page/limit, pagination totals reflect the filtered result set. | [optional] |
| **search** | **string**| Case-insensitive match on the account username, display name or platform user id. A 24-character hexadecimal value is read as an account id and matches only that exact account. Combine with page/limit to paginate the matches. | [optional] |
| **category** | **string**| Only accounts of this kind. ads &#x3D; ad accounts (Meta, Google, LinkedIn, Pinterest, TikTok, X, OpenAI, Reddit, Microsoft), communication &#x3D; WhatsApp, Telegram, Discord, Slack, iMessage, LINE and WeChat, blogs &#x3D; Shopify and WordPress, crm &#x3D; HubSpot and Salesforce, analytics &#x3D; Google Analytics, Search Console, Stripe, Tag Manager and Axon, social &#x3D; every other platform. | [optional] |
| **sort** | **string**| Sort an offset-paginated listing (page and limit) by account name, platform, profile name, status (accounts needing a reconnect first when ascending) or connection date. Ties keep the default order: platform, then newest first. | [optional] |
| **order** | **string**| Direction for &#x60;sort&#x60;. | [optional] [default to &#39;asc&#39;] |
| **include_over_limit** | **bool**| When true, includes accounts from over-limit profiles. | [optional] [default to false] |
| **exclude_hidden** | **bool**| When true, leaves out accounts the dashboard does not show as connections:  - posting accounts with &#x60;enabled: false&#x60; (ads accounts are always kept, whatever their &#x60;enabled&#x60; value); - the internal &#x60;sms&#x60; and &#x60;phone&#x60; accounts behind each phone number.  Applied before pagination, so page totals and &#x60;statusCounts&#x60; count only the remaining accounts. Sandbox accounts added by &#x60;includeSandbox&#x60; are appended after this filter. Accepts &#x60;true&#x60; or &#x60;false&#x60; in any letter case; any other value returns 400. | [optional] [default to false] |
| **platforms** | **string**| Comma-separated platforms (up to 50) to list together, the several-platform form of &#x60;platform&#x60;. Applied before pagination. | [optional] |
| **ad_account_rows** | **bool**| When true, lists every ads account row, one per ad account. By default an API key or OAuth app sees each ads login once per profile and platform, as the single ads connection it had before rows per ad account: its oldest row.  Only changes the result once ads are connected as one row per ad account; until then the two shapes are the same. Applied before pagination. Accepts &#x60;true&#x60; or &#x60;false&#x60; in any letter case; any other value returns 400. | [optional] [default to false] |
| **include_creator_accounts** | **bool**| When true, also lists the accounts creators connected to your creator campaigns. They sit on creator profiles, which &#x60;GET /v1/profiles&#x60; does not list, and are left out by default.  Asking for one creator profile by &#x60;profileId&#x60; lists its accounts either way. Applied before pagination. Accepts &#x60;true&#x60; or &#x60;false&#x60; in any letter case; any other value returns 400. | [optional] [default to false] |
| **include_sandbox** | **bool**| When true, appends the shared WhatsApp sandbox account and the iMessage sandbox account to the list when they are active, honouring &#x60;platform&#x60; but no other filter.  Ignored on a paginated request (page, limit or cursor) and together with &#x60;perProfile&#x60;. Accepts &#x60;true&#x60; or &#x60;false&#x60; in any letter case; any other value returns 400. | [optional] [default to false] |
| **include_status_counts** | **bool**| When true, the response carries &#x60;statusCounts&#x60;: how many accounts match every other filter of the request (with &#x60;status&#x60; lifted) in total and how many of those need a reconnection. Accepts &#x60;true&#x60; or &#x60;false&#x60; in any letter case; any other value returns 400. | [optional] [default to false] |
| **page** | **int**| Page number (1-based) for offset paging. Requires limit; omit page, limit and cursor for an unpaged listing (at most 500 accounts for an API key or OAuth app). | [optional] |
| **limit** | **int**| Page size. With page, an offset page; alone or with cursor, a cursor page. | [optional] |
| **cursor** | **string**| Opaque cursor from a previous response&#39;s &#x60;pagination.nextCursor&#x60;; returns the next page of &#x60;limit&#x60; accounts (500 when limit is omitted). A cursor we cannot parse returns 400. Cannot be combined with page. | [optional] |
| **profile_ids** | **string**| Comma-separated profile IDs (up to 50) to preview, together with perProfile. The response then also carries &#x60;profileTotals&#x60;. | [optional] |
| **per_profile** | **int**| Return a preview of each profile in profileIds: the newest account of every platform it has, topped up to at least N. Requires profileIds; cannot be combined with page, limit or cursor. | [optional] |

### Return type

[**\Zernio\Model\AccountsListResponse**](../Model/AccountsListResponse.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listBusinessPartners()`

```php
listBusinessPartners($account_id): \Zernio\Model\ListBusinessPartners200Response
```

List partner businesses of the Page

The business portfolios (Meta Business Managers) that may act on the Facebook Page behind this account, plus the Page's owning portfolio and linked Instagram professional account. Works on Facebook accounts and on Instagram accounts connected through Facebook Login.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id of the Facebook or Instagram account.

try {
    $result = $apiInstance->listBusinessPartners($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->listBusinessPartners: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id of the Facebook or Instagram account. | |

### Return type

[**\Zernio\Model\ListBusinessPartners200Response**](../Model/ListBusinessPartners200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listGohighlevelAudienceSyncs()`

```php
listGohighlevelAudienceSyncs($account_id): \Zernio\Model\GohighlevelAudienceSyncOverview
```

List LeadConnector tag audience syncs

List the tags of a connected LeadConnector sub-account that Zernio keeps as customer list audiences on Meta and Reddit ad accounts, the ad accounts a tag can sync to (`targetChoices`), and the sub-account's tags. Pass a `targetChoices` entry to `startGohighlevelAudienceSync` to start a sync.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The LeadConnector account id from `listAccounts`.

try {
    $result = $apiInstance->listGohighlevelAudienceSyncs($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->listGohighlevelAudienceSyncs: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The LeadConnector account id from &#x60;listAccounts&#x60;. | |

### Return type

[**\Zernio\Model\GohighlevelAudienceSyncOverview**](../Model/GohighlevelAudienceSyncOverview.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listHubSpotContactProperties()`

```php
listHubSpotContactProperties($account_id): \Zernio\Model\ListHubSpotContactProperties200Response
```

List HubSpot contact properties

The connected portal's visible contact properties, with the values of those that have a fixed list. Use it to pick the property and values of `qualifiedLeads`. Cached for 10 minutes.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string

try {
    $result = $apiInstance->listHubSpotContactProperties($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->listHubSpotContactProperties: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |

### Return type

[**\Zernio\Model\ListHubSpotContactProperties200Response**](../Model/ListHubSpotContactProperties200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTikTokCommercialMusic()`

```php
listTikTokCommercialMusic($account_id, $country_code): \Zernio\Model\ListTikTokCommercialMusic200Response
```

List trending commercial music

Returns the 100 currently trending tracks of TikTok's Commercial Music Library for a TikTok account connected through the TikTok for Business app.  The list is not paged; countryCode selects the country chart.  ### Using a track in a post  Send a track's clip.id as tiktokSettings.musicSoundInfo.musicSoundId when creating a post. Fall back to id only when the track has no clip.  Both publish, but with the full-track id TikTok has shown viewers \"This song is not available in your country\" on the sound page (observed from Germany, 2026-10-06). The clip id gave a working sound page for the same track.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The TikTok account ID
$country_code = 'country_code_example'; // string | Two-letter ISO 3166-1 country code of the chart to read (for example ES). Defaults to TikTok's global chart.

try {
    $result = $apiInstance->listTikTokCommercialMusic($account_id, $country_code);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->listTikTokCommercialMusic: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The TikTok account ID | |
| **country_code** | **string**| Two-letter ISO 3166-1 country code of the chart to read (for example ES). Defaults to TikTok&#39;s global chart. | [optional] |

### Return type

[**\Zernio\Model\ListTikTokCommercialMusic200Response**](../Model/ListTikTokCommercialMusic200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `moveAccountToProfile()`

```php
moveAccountToProfile($account_id, $move_account_to_profile_request): \Zernio\Model\MoveAccountToProfile200Response
```

Move account to another profile

Moves a connected account to a different profile of the same team (in the active workspace, when the request has one). The target profile can be any profile of that team, not only one created by the account's owner.  For API keys restricted to specific profiles, BOTH the source account's current profile AND the target profile must be in the key's allowed set. Calls with a target profile outside the key's scope return 403.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$move_account_to_profile_request = {"profileId":"65f1a2b3c4d5e6f7a8b9c0d1"}; // \Zernio\Model\MoveAccountToProfileRequest

try {
    $result = $apiInstance->moveAccountToProfile($account_id, $move_account_to_profile_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->moveAccountToProfile: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **move_account_to_profile_request** | [**\Zernio\Model\MoveAccountToProfileRequest**](../Model/MoveAccountToProfileRequest.md)|  | |

### Return type

[**\Zernio\Model\MoveAccountToProfile200Response**](../Model/MoveAccountToProfile200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `revokeBusinessPartner()`

```php
revokeBusinessPartner($account_id, $business_id): \Zernio\Model\RevokeBusinessPartner200Response
```

Revoke a partner business from the Page

Removes every task the partner business portfolio held on the Page.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Zernio SocialAccount id of the Facebook or Instagram account.
$business_id = 'business_id_example'; // string | Meta business portfolio id of the partner (numeric string).

try {
    $result = $apiInstance->revokeBusinessPartner($account_id, $business_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->revokeBusinessPartner: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Zernio SocialAccount id of the Facebook or Instagram account. | |
| **business_id** | **string**| Meta business portfolio id of the partner (numeric string). | |

### Return type

[**\Zernio\Model\RevokeBusinessPartner200Response**](../Model/RevokeBusinessPartner200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `searchTikTokLocations()`

```php
searchTikTokLocations($account_id, $query): \Zernio\Model\SearchTikTokLocations200Response
```

Search TikTok location tags

Searches the location tags a TikTok account connected through the TikTok for Business app can attach to a video post.  Send a result's id and name as tiktokSettings.locationId and locationName when creating a post.  TikTok answers the 20 closest matches and fills the list with fuzzy matches when nothing matches, so an unrelated result does not mean the place is missing.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The TikTok account ID
$query = 'query_example'; // string | Place name to search, for example a city, a venue or an address

try {
    $result = $apiInstance->searchTikTokLocations($account_id, $query);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->searchTikTokLocations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The TikTok account ID | |
| **query** | **string**| Place name to search, for example a city, a venue or an address | |

### Return type

[**\Zernio\Model\SearchTikTokLocations200Response**](../Model/SearchTikTokLocations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendGohighlevelPastWonDeals()`

```php
sendGohighlevelPastWonDeals($account_id): \Zernio\Model\SendGohighlevelPastWonDeals200Response
```

Send past LeadConnector won deals as conversions

Send the opportunities a connected LeadConnector sub-account won in the last 90 days through the conversion relay. Each is stored as a Purchase conversion and forwarded to the profile's ad platforms when `reportToAds` is on.  Each call sends up to 50 and skips deals Zernio already holds, so calling again goes on with the rest. `remaining` says how many are left. A deal that fails is picked again on the next call, so stop when a call sends none.  Returns `relay_off` when the conversion relay is off (`updateGohighlevelSettings`). Needs a read-write key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The LeadConnector account id from `listAccounts`.

try {
    $result = $apiInstance->sendGohighlevelPastWonDeals($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->sendGohighlevelPastWonDeals: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The LeadConnector account id from &#x60;listAccounts&#x60;. | |

### Return type

[**\Zernio\Model\SendGohighlevelPastWonDeals200Response**](../Model/SendGohighlevelPastWonDeals200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `startGohighlevelAudienceSync()`

```php
startGohighlevelAudienceSync($account_id, $start_gohighlevel_audience_sync_request): \Zernio\Model\StartGohighlevelAudienceSync201Response
```

Sync a LeadConnector tag to ad audiences

Keep every LeadConnector contact with a tag as a customer list audience on one or more Meta or Reddit ad accounts of the profile. Take `targets` from `targetChoices` of `listGohighlevelAudienceSyncs`.  Zernio creates one audience per ad account and fills it within a few minutes. A contact joins or leaves as soon as the tag is added to or removed from it, and every 6 hours Zernio re-reads the tag. Emails and phones are hashed before upload.  A tag syncs once per sub-account; stop it to change its ad accounts. Needs a read-write key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The LeadConnector account id from `listAccounts`.
$start_gohighlevel_audience_sync_request = {"tag":"hot lead","targets":[{"accountId":"6650a1b2c3d4e5f6a7b8c9d0","adAccountId":"act_123456789"}]}; // \Zernio\Model\StartGohighlevelAudienceSyncRequest

try {
    $result = $apiInstance->startGohighlevelAudienceSync($account_id, $start_gohighlevel_audience_sync_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->startGohighlevelAudienceSync: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The LeadConnector account id from &#x60;listAccounts&#x60;. | |
| **start_gohighlevel_audience_sync_request** | [**\Zernio\Model\StartGohighlevelAudienceSyncRequest**](../Model/StartGohighlevelAudienceSyncRequest.md)|  | |

### Return type

[**\Zernio\Model\StartGohighlevelAudienceSync201Response**](../Model/StartGohighlevelAudienceSync201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `stopGohighlevelAudienceSync()`

```php
stopGohighlevelAudienceSync($account_id, $sync_id): \Zernio\Model\DeleteAccountGroup200Response
```

Stop a LeadConnector tag audience sync

Stop keeping a tag in sync. Its audiences stay on the ad accounts with their current members, so running ads keep their targeting; delete an audience with `deleteAdAudience`. Needs a read-write key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The LeadConnector account id from `listAccounts`.
$sync_id = 'sync_id_example'; // string | The sync id from `listGohighlevelAudienceSyncs`.

try {
    $result = $apiInstance->stopGohighlevelAudienceSync($account_id, $sync_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->stopGohighlevelAudienceSync: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The LeadConnector account id from &#x60;listAccounts&#x60;. | |
| **sync_id** | **string**| The sync id from &#x60;listGohighlevelAudienceSyncs&#x60;. | |

### Return type

[**\Zernio\Model\DeleteAccountGroup200Response**](../Model/DeleteAccountGroup200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateAccount()`

```php
updateAccount($account_id, $update_account_request): \Zernio\Model\UpdateAccount200Response
```

Update account

Updates a connected account's display name or username override.  ### X capabilities  For X accounts on usage-based billing, also accepts an `xCapabilities` object to toggle background API operations that incur X API pass-through costs.  - Both fields are opt-in (default `false`). - When off, no analytics syncs or DM polling are performed for that account, and no API call is metered for those operations. - Publishing and deleting posts are always available regardless of these toggles. - Setting `xCapabilities` on a non-X account returns 400.  ### Meta ads sync  For Facebook accounts, also accepts `metaAdsSyncEnabled` to sync the Meta ads of the ad accounts the account reaches without a Meta Ads connection. See the field for what turning it on and off does.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_account_request = {"displayName":"Acme Corporation Official","xCapabilities":{"analytics":true,"inbox":false}}; // \Zernio\Model\UpdateAccountRequest

try {
    $result = $apiInstance->updateAccount($account_id, $update_account_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->updateAccount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_account_request** | [**\Zernio\Model\UpdateAccountRequest**](../Model/UpdateAccountRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateAccount200Response**](../Model/UpdateAccount200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateBlueskySettings()`

```php
updateBlueskySettings($account_id, $update_bluesky_settings_request)
```

Update Bluesky account settings

Set or clear the account's default post languages. 1-3 BCP-47 codes (e.g. \"pt\", \"en-US\"), the same validation as per-post langs; explicit null clears the default. Per-post platformSpecificData.langs always overrides this default. Applies to posts published after the change; already-published posts cannot be retagged (Bluesky has no post edit).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_bluesky_settings_request = new \Zernio\Model\UpdateBlueskySettingsRequest(); // \Zernio\Model\UpdateBlueskySettingsRequest

try {
    $apiInstance->updateBlueskySettings($account_id, $update_bluesky_settings_request);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->updateBlueskySettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_bluesky_settings_request** | [**\Zernio\Model\UpdateBlueskySettingsRequest**](../Model/UpdateBlueskySettingsRequest.md)|  | |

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

## `updateChargebeeSettings()`

```php
updateChargebeeSettings($account_id, $update_chargebee_settings_request): \Zernio\Model\UpdatePaddleSettings200Response
```

Update Chargebee sales settings

Turn sending a Chargebee account's sales to the ad platforms on or off. Sales are always stored and counted in campaign results; this only decides whether they are also forwarded.  Turning it on sends only sales paid from then on: one-off sales as `Purchase` and a subscription's first payment as `Subscribe`. Renewals and refunds are never sent.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_chargebee_settings_request = new \Zernio\Model\UpdateChargebeeSettingsRequest(); // \Zernio\Model\UpdateChargebeeSettingsRequest

try {
    $result = $apiInstance->updateChargebeeSettings($account_id, $update_chargebee_settings_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->updateChargebeeSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_chargebee_settings_request** | [**\Zernio\Model\UpdateChargebeeSettingsRequest**](../Model/UpdateChargebeeSettingsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdatePaddleSettings200Response**](../Model/UpdatePaddleSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateGohighlevelSettings()`

```php
updateGohighlevelSettings($account_id, $update_gohighlevel_settings_request): \Zernio\Model\UpdateGohighlevelSettings200Response
```

Update LeadConnector account settings

Turn the conversion relay, the write-back to LeadConnector contacts, forwarding to the profile's ad platforms, contact sync, conversation logging, delivery marks or the ad lead sync on or off for a connected LeadConnector sub-account. Send at least one field; omitted fields keep their value. Settings survive reconnecting the same sub-account.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_gohighlevel_settings_request = new \Zernio\Model\UpdateGohighlevelSettingsRequest(); // \Zernio\Model\UpdateGohighlevelSettingsRequest

try {
    $result = $apiInstance->updateGohighlevelSettings($account_id, $update_gohighlevel_settings_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->updateGohighlevelSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_gohighlevel_settings_request** | [**\Zernio\Model\UpdateGohighlevelSettingsRequest**](../Model/UpdateGohighlevelSettingsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateGohighlevelSettings200Response**](../Model/UpdateGohighlevelSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateHubSpotSettings()`

```php
updateHubSpotSettings($account_id, $update_hub_spot_settings_request): \Zernio\Model\UpdateHubSpotSettings200Response
```

Update HubSpot account settings

Turn contact sync, message logging, delivery status, deal reporting or qualified leads on or off for a connected HubSpot portal, or set defaults for the contact properties the portal requires. Send at least one field; omitted fields keep their value. Settings survive reconnecting the same portal.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_hub_spot_settings_request = new \Zernio\Model\UpdateHubSpotSettingsRequest(); // \Zernio\Model\UpdateHubSpotSettingsRequest

try {
    $result = $apiInstance->updateHubSpotSettings($account_id, $update_hub_spot_settings_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->updateHubSpotSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_hub_spot_settings_request** | [**\Zernio\Model\UpdateHubSpotSettingsRequest**](../Model/UpdateHubSpotSettingsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateHubSpotSettings200Response**](../Model/UpdateHubSpotSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updatePaddleSettings()`

```php
updatePaddleSettings($account_id, $update_paddle_settings_request): \Zernio\Model\UpdatePaddleSettings200Response
```

Update Paddle sales settings

Turn sending a Paddle account's sales to the ad platforms on or off. Sales are always stored and counted in campaign results; this only decides whether they are also forwarded.  Turning it on sends only sales paid from then on: one-off sales as `Purchase` and a subscription's first payment as `Subscribe`. Renewals and refunds are never sent.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_paddle_settings_request = new \Zernio\Model\UpdatePaddleSettingsRequest(); // \Zernio\Model\UpdatePaddleSettingsRequest

try {
    $result = $apiInstance->updatePaddleSettings($account_id, $update_paddle_settings_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->updatePaddleSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_paddle_settings_request** | [**\Zernio\Model\UpdatePaddleSettingsRequest**](../Model/UpdatePaddleSettingsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdatePaddleSettings200Response**](../Model/UpdatePaddleSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateSalesforceSettings()`

```php
updateSalesforceSettings($account_id, $update_salesforce_settings_request): \Zernio\Model\UpdateSalesforceSettings200Response
```

Update Salesforce account settings

Turn person creation, conversation logging, delivery marks or closed-won Opportunities (in ad results, to ad platforms) on or off for a connected Salesforce org, or choose whether new people become Leads or Contacts. Send at least one field; omitted fields keep their value. Settings survive reconnecting the same org.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_salesforce_settings_request = new \Zernio\Model\UpdateSalesforceSettingsRequest(); // \Zernio\Model\UpdateSalesforceSettingsRequest

try {
    $result = $apiInstance->updateSalesforceSettings($account_id, $update_salesforce_settings_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->updateSalesforceSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_salesforce_settings_request** | [**\Zernio\Model\UpdateSalesforceSettingsRequest**](../Model/UpdateSalesforceSettingsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateSalesforceSettings200Response**](../Model/UpdateSalesforceSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateSlackSettings()`

```php
updateSlackSettings($account_id, $update_slack_settings_request)
```

Update Slack account settings

Set or clear the default message identity for this channel. Empty string clears a field; per-post platformSpecificData.username/iconUrl still override these defaults.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_slack_settings_request = new \Zernio\Model\UpdateSlackSettingsRequest(); // \Zernio\Model\UpdateSlackSettingsRequest

try {
    $apiInstance->updateSlackSettings($account_id, $update_slack_settings_request);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->updateSlackSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_slack_settings_request** | [**\Zernio\Model\UpdateSlackSettingsRequest**](../Model/UpdateSlackSettingsRequest.md)|  | |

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

## `updateStoreSettings()`

```php
updateStoreSettings($account_id, $update_store_settings_request): \Zernio\Model\UpdateStoreSettings200Response
```

Update Shopify or WooCommerce store settings

Turn sending a store's paid orders to the ad platforms on or off. Orders are always stored and counted in campaign results; this only decides whether they are also forwarded. Meta and TikTok get them only from a forwarding rule whose sources list the store (`shopify` or `woocommerce`).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_store_settings_request = new \Zernio\Model\UpdateStoreSettingsRequest(); // \Zernio\Model\UpdateStoreSettingsRequest

try {
    $result = $apiInstance->updateStoreSettings($account_id, $update_store_settings_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->updateStoreSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_store_settings_request** | [**\Zernio\Model\UpdateStoreSettingsRequest**](../Model/UpdateStoreSettingsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateStoreSettings200Response**](../Model/UpdateStoreSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateStripeSettings()`

```php
updateStripeSettings($account_id, $update_stripe_settings_request): \Zernio\Model\UpdateStripeSettings200Response
```

Update Stripe account settings

Turn sending Stripe sales to the ad platforms on or off for a connected Stripe account. Sales are always stored and counted in campaign results; this only decides whether they are also forwarded.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_stripe_settings_request = new \Zernio\Model\UpdateStripeSettingsRequest(); // \Zernio\Model\UpdateStripeSettingsRequest

try {
    $result = $apiInstance->updateStripeSettings($account_id, $update_stripe_settings_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->updateStripeSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_stripe_settings_request** | [**\Zernio\Model\UpdateStripeSettingsRequest**](../Model/UpdateStripeSettingsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateStripeSettings200Response**](../Model/UpdateStripeSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateWhopSettings()`

```php
updateWhopSettings($account_id, $update_whop_settings_request): \Zernio\Model\UpdatePaddleSettings200Response
```

Update Whop sales settings

Turn sending a Whop account's sales to the ad platforms on or off. Sales are always stored and counted in campaign results; this only decides whether they are also forwarded.  Turning it on sends only sales paid from then on: one-off sales as `Purchase` and a subscription's first payment as `Subscribe`. Renewals and refunds are never sent.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string
$update_whop_settings_request = new \Zernio\Model\UpdateWhopSettingsRequest(); // \Zernio\Model\UpdateWhopSettingsRequest

try {
    $result = $apiInstance->updateWhopSettings($account_id, $update_whop_settings_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->updateWhopSettings: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**|  | |
| **update_whop_settings_request** | [**\Zernio\Model\UpdateWhopSettingsRequest**](../Model/UpdateWhopSettingsRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdatePaddleSettings200Response**](../Model/UpdatePaddleSettings200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `verifyGohighlevelFunnelTracking()`

```php
verifyGohighlevelFunnelTracking($account_id, $verify_gohighlevel_funnel_tracking_request): \Zernio\Model\GohighlevelFunnelTracking
```

Check the Zernio tag on a LeadConnector funnel page

Load a live funnel or website page and report whether it carries the sub-account's Zernio tag. A page that does adds its domain to the tag's domains, so visits there are tied to the contacts who fill its forms.  Returns the same funnel tracking state as `getGohighlevelFunnelTracking`, with `verified` set. Needs a read-write key.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | The LeadConnector account id from `listAccounts`.
$verify_gohighlevel_funnel_tracking_request = {"url":"https://offer.yourdomain.com/optin"}; // \Zernio\Model\VerifyGohighlevelFunnelTrackingRequest

try {
    $result = $apiInstance->verifyGohighlevelFunnelTracking($account_id, $verify_gohighlevel_funnel_tracking_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsApi->verifyGohighlevelFunnelTracking: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| The LeadConnector account id from &#x60;listAccounts&#x60;. | |
| **verify_gohighlevel_funnel_tracking_request** | [**\Zernio\Model\VerifyGohighlevelFunnelTrackingRequest**](../Model/VerifyGohighlevelFunnelTrackingRequest.md)|  | |

### Return type

[**\Zernio\Model\GohighlevelFunnelTracking**](../Model/GohighlevelFunnelTracking.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
