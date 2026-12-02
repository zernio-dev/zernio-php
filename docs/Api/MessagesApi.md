# Zernio\MessagesApi

Unified inbox API for managing conversations and direct messages across all connected accounts. All endpoints aggregate data from multiple accounts in a single API call. Requires Inbox addon.

All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**acceptConversationRequest()**](MessagesApi.md#acceptConversationRequest) | **POST** /v1/inbox/conversations/{conversationId}/accept | Accept a message request |
| [**addConversationLabel()**](MessagesApi.md#addConversationLabel) | **POST** /v1/inbox/conversations/{conversationId}/labels | Add a label to a conversation |
| [**addMessageReaction()**](MessagesApi.md#addMessageReaction) | **POST** /v1/inbox/conversations/{conversationId}/messages/{messageId}/reactions | Add reaction |
| [**createInboxConversation()**](MessagesApi.md#createInboxConversation) | **POST** /v1/inbox/conversations | Create conversation |
| [**createInboxLabel()**](MessagesApi.md#createInboxLabel) | **POST** /v1/inbox/labels | Create a conversation label |
| [**deleteInboxConversation()**](MessagesApi.md#deleteInboxConversation) | **DELETE** /v1/inbox/conversations/{conversationId} | Delete conversation |
| [**deleteInboxLabel()**](MessagesApi.md#deleteInboxLabel) | **DELETE** /v1/inbox/labels/{labelId} | Delete a conversation label |
| [**deleteInboxMessage()**](MessagesApi.md#deleteInboxMessage) | **DELETE** /v1/inbox/conversations/{conversationId}/messages/{messageId} | Delete message |
| [**editInboxMessage()**](MessagesApi.md#editInboxMessage) | **PATCH** /v1/inbox/conversations/{conversationId}/messages/{messageId} | Edit message |
| [**getInboxConversation()**](MessagesApi.md#getInboxConversation) | **GET** /v1/inbox/conversations/{conversationId} | Get conversation |
| [**getInboxConversationMessages()**](MessagesApi.md#getInboxConversationMessages) | **GET** /v1/inbox/conversations/{conversationId}/messages | List messages |
| [**getInboxUnreadCount()**](MessagesApi.md#getInboxUnreadCount) | **GET** /v1/inbox/unread-count | Count unread conversations |
| [**getMessageAttachment()**](MessagesApi.md#getMessageAttachment) | **GET** /v1/inbox/conversations/{conversationId}/messages/{messageId}/attachments/{index} | Resolve message attachment |
| [**getMessengerContact()**](MessagesApi.md#getMessengerContact) | **GET** /v1/inbox/conversations/{conversationId}/messenger-contact | Get a Messenger contact&#39;s language, time zone and gender |
| [**listConversationLabels()**](MessagesApi.md#listConversationLabels) | **GET** /v1/inbox/conversations/{conversationId}/labels | List the labels on a conversation |
| [**listInboxConversations()**](MessagesApi.md#listInboxConversations) | **GET** /v1/inbox/conversations | List conversations |
| [**listInboxLabels()**](MessagesApi.md#listInboxLabels) | **GET** /v1/inbox/labels | List the Page&#39;s conversation labels |
| [**markConversationRead()**](MessagesApi.md#markConversationRead) | **POST** /v1/inbox/conversations/{conversationId}/read | Mark a conversation as read |
| [**removeConversationLabel()**](MessagesApi.md#removeConversationLabel) | **DELETE** /v1/inbox/conversations/{conversationId}/labels/{labelId} | Remove a label from a conversation |
| [**removeMessageReaction()**](MessagesApi.md#removeMessageReaction) | **DELETE** /v1/inbox/conversations/{conversationId}/messages/{messageId}/reactions | Remove reaction |
| [**searchInboxConversations()**](MessagesApi.md#searchInboxConversations) | **GET** /v1/inbox/conversations/search | Search conversations |
| [**sendInboxMessage()**](MessagesApi.md#sendInboxMessage) | **POST** /v1/inbox/conversations/{conversationId}/messages | Send message |
| [**sendTypingIndicator()**](MessagesApi.md#sendTypingIndicator) | **POST** /v1/inbox/conversations/{conversationId}/typing | Send typing indicator |
| [**setConversationThreadControl()**](MessagesApi.md#setConversationThreadControl) | **POST** /v1/inbox/conversations/{conversationId}/thread-control | Change who answers a conversation (handover) |
| [**updateInboxConversation()**](MessagesApi.md#updateInboxConversation) | **PUT** /v1/inbox/conversations/{conversationId} | Update conversation status |
| [**uploadMediaDirect()**](MessagesApi.md#uploadMediaDirect) | **POST** /v1/media/upload-direct | Upload media file |


## `acceptConversationRequest()`

```php
acceptConversationRequest($conversation_id, $accept_conversation_request_request): \Zernio\Model\AcceptConversationRequest200Response
```

Accept a message request

Accept a Facebook or Instagram Message Request by replying to it.  Facebook Page requests are listed with `GET /v1/inbox/conversations?folder=requests`; Instagram answers PLATFORM_LIMITATION there.  Meta has no separate accept call: the first reply is what moves the thread into the inbox. So this sends `message` through the same path, checks and webhooks as `POST /v1/inbox/conversations/{conversationId}/messages`, and answers the same way.  Supports the `Idempotency-Key` header.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | The `id` of the request item from the requests folder.
$accept_conversation_request_request = {"accountId":"64e1f0a9e2b5af0012ab34cd","message":"Thanks for reaching out! How can we help?"}; // \Zernio\Model\AcceptConversationRequestRequest

try {
    $result = $apiInstance->acceptConversationRequest($conversation_id, $accept_conversation_request_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->acceptConversationRequest: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| The &#x60;id&#x60; of the request item from the requests folder. | |
| **accept_conversation_request_request** | [**\Zernio\Model\AcceptConversationRequestRequest**](../Model/AcceptConversationRequestRequest.md)|  | |

### Return type

[**\Zernio\Model\AcceptConversationRequest200Response**](../Model/AcceptConversationRequest200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `addConversationLabel()`

```php
addConversationLabel($conversation_id, $add_conversation_label_request): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Add a label to a conversation

Facebook Messenger only. Applies one of the Page's custom labels to the person in this conversation (Graph `POST /{label-id}/label?user={psid}`). The id must be one of the Page's custom labels, otherwise 404 `resource_not_found`. Other platforms answer 400 `platform_not_supported`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | Conversation ID (Zernio id or Meta platform conversation id)
$add_conversation_label_request = {"accountId":"64e1f0a9e2b5af0012ab34cd","labelId":"1712444532121303"}; // \Zernio\Model\AddConversationLabelRequest

try {
    $result = $apiInstance->addConversationLabel($conversation_id, $add_conversation_label_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->addConversationLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| Conversation ID (Zernio id or Meta platform conversation id) | |
| **add_conversation_label_request** | [**\Zernio\Model\AddConversationLabelRequest**](../Model/AddConversationLabelRequest.md)|  | |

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

## `addMessageReaction()`

```php
addMessageReaction($conversation_id, $message_id, $add_message_reaction_request): \Zernio\Model\AddMessageReaction200Response
```

Add reaction

Add an emoji reaction to a message.  ### Platform support  - Telegram: supports a subset of Unicode emoji reactions - WhatsApp: supports any standard emoji (one reaction per message per sender) - Instagram and Facebook Messenger: any standard emoji, subject to Meta's 24h messaging window - Slack: the emoji must have a Slack name (e.g. `:thumbsup:`); unnamed characters return 400 - iMessage: the six Apple tapbacks (❤️ 👍 👎 😂 ‼️ ❓) render natively; any other emoji is sent as a custom emoji tapback (iOS 18+ recipients) - All others: returns 400 (not supported)

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | The conversation ID
$message_id = 'message_id_example'; // string | The platform message ID (as returned by GET /messages) or the Zernio message ID (as returned by the reaction webhook)
$add_message_reaction_request = new \Zernio\Model\AddMessageReactionRequest(); // \Zernio\Model\AddMessageReactionRequest

try {
    $result = $apiInstance->addMessageReaction($conversation_id, $message_id, $add_message_reaction_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->addMessageReaction: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| The conversation ID | |
| **message_id** | **string**| The platform message ID (as returned by GET /messages) or the Zernio message ID (as returned by the reaction webhook) | |
| **add_message_reaction_request** | [**\Zernio\Model\AddMessageReactionRequest**](../Model/AddMessageReactionRequest.md)|  | |

### Return type

[**\Zernio\Model\AddMessageReaction200Response**](../Model/AddMessageReaction200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createInboxConversation()`

```php
createInboxConversation($create_inbox_conversation_request): \Zernio\Model\CreateInboxConversation201Response
```

Create conversation

Start a direct message conversation with a user. If a conversation with that recipient already exists, the message is added to the existing thread.  Supported platforms: X, Bluesky, Reddit, WhatsApp, SMS, Slack, iMessage, and email (Google, Microsoft and IMAP accounts). Other platforms return PLATFORM_NOT_SUPPORTED.  ### Email (Google, Microsoft, IMAP)  Pass the recipient address as participantId with `subject`, `message` and optionally `cc`. The mail is sent from the mailbox and mirrored into the inbox. The response names the inbox conversation it opened (the provider thread id, usable with the other inbox endpoints).  - 412 `account_scope_missing`: the account was connected without the `email` area - 409: the account is disconnected - 402 `payment_required`: Gmail accounts need a card on file  Sends count toward the mailbox's daily cap and never toward managed messages.  ### iMessage  Pass the recipient as participantId: a phone number in international format (+15551234567) or an iMessage email. Senders ordered through Zernio can message contacts who never wrote to them.  #### Opening message rules  The first message to such a contact must be plain text from an identifiable person or business opening a conversation.  A cold introduction, including a sales one, is fine (\"Hi Mark, this is John from Pratt Media. I help local roofers get more leads. Would you be open to a quick chat?\").  It may not contain links, email addresses, phone numbers, prices or attachments (the provider's own rule for opening messages). One that does returns 400 with code `invalid_content` and a message saying what was flagged, and nothing is sent.  #### New contact limits  Each sender may open at most one new conversation every 15 minutes. A new sender warms up, allowing this many new conversations per 24 hours:  - Days 1-2 after activation: 2 - Days 3-4: 5 - Days 5-7: 10 - Days 8-14: 20 - Days 15-21: 30 - After that: 50  Beyond that the request returns 429 with code `new_contact_limit` and a time to retry. The warm-up counts from when a sender ordered through Zernio went live. Senders registered from your own provider account are not warmed up by Zernio.  #### Follow-ups before the contact replies  Until the contact replies, the thread accepts the opening and at most two follow-ups, at least 24 hours apart.  - A follow-up sooner returns 429 `new_contact_limit` with the time to retry. - A fourth message returns 409 `recipient_must_message_first`.  The provider treats every message to a contact who has not replied as a new conversation.  Follow-ups therefore follow the same content rule and count toward the 15-minute spacing and the daily warm-up like an opening. Once the contact has written, the thread behaves like any other and is not limited.  #### Sender safety  Recipients can report a first message as junk, and reports can get a sender blocked permanently, so keep the reply rate high (above roughly 30%).  - A sender registered with your own provider account may lack the add-on for new contacts. Its sends to them return 409 `recipient_must_message_first`, and an opt-in link is the way in. - A contact who opted out returns 409 `recipient_opted_out`.  ### Slack  Pass a workspace member id as participantId (list them with GET /v1/accounts/{accountId}/slack-members). Zernio opens the DM channel with that member and sends the message. The thread then behaves like any other Slack conversation in the inbox. The member must belong to the connected workspace.  ### WhatsApp  This is the endpoint for sending an approved template message to a phone number. Put the recipient phone in participantId and provide:  - templateName - templateLanguage - templateParams: variable values for the text header, body and dynamic URL buttons, in that order  A template is required because WhatsApp does not permit freeform messages to open a conversation. A missing template returns TEMPLATE_REQUIRED.  #### Template lookup  Before sending, Zernio must resolve an exact APPROVED template definition matching both templateName and templateLanguage. If Meta rejects that lookup, or the exact approved definition is absent, Zernio sends no message and returns the canonical platform error instead.  Lookup errors use code `platform_api_error`, type `platform_error`, and platform `whatsapp`. Sanitized Meta code, message, and `error_data.details` are returned in `platformError`. `details` identifies `phase: template_lookup`, the query-free endpoint, upstream status, and only safe provider usage or retry headers.  #### Template headers, buttons and cards  - Templates with media headers (image, video, document) are handled automatically: Zernio fills the header at send time with the approved template's sample asset. - To send a DIFFERENT asset per message (e.g. a distinct invoice PDF for each recipient), pass headerMedia with a public link (or a Meta media id); it overrides the sample for that send. - A template whose approved header format is LOCATION has no header asset to reconstruct: Meta only accepts the location at send time. Pass headerLocation (latitude and longitude required) whenever such a template is sent. headerMedia and headerLocation cannot both be supplied. - A button that carries its own value at send time (a copy-code button holding a Pix payment code or a coupon, a flow token) is sent with templateButtonParams, addressed by the button's index. templateParams covers text variables and dynamic URL buttons only. - CAROUSEL templates take per-card overrides via templateCards, each addressed by the card's card_index. Card body variables restart at {{1}} per card and cannot be expressed in the flat templateParams order. - Template fields are accepted on the JSON body only, not on multipart requests.  #### Existing threads and the 24-hour window  For a number you already have a thread with, this sends the template into that thread. That makes it the way to re-engage a contact after the 24-hour customer-service window has closed. Once the recipient replies (opening the 24h window), send freeform messages with the send-message endpoint (POST /v1/inbox/conversations/{conversationId}/messages).  #### Meta Direct Send  WhatsApp Business Accounts eligible for Meta Direct Send can instead open a conversation with a business-initiated utility text message and no template. Pass category: 'utility' together with message (and no templateName). See the category field below.  ### X  #### DM eligibility  Before sending, the endpoint checks if the recipient accepts DMs from your account (via the receives_your_dm field). If not, a 422 error with code DM_NOT_ALLOWED is returned. Skip this check with skipDmCheck: true if you have already verified eligibility.  #### API tier requirement  DM write endpoints require X API Pro tier ($5,000/month) or Enterprise access. This applies to BYOK (Bring Your Own Key) users who provide their own X API credentials.  #### Rate limits (X only)  X's DM API enforces, shared across all DM endpoints:  - 200 requests per 15 minutes per connected X account - 1,000 per 24 hours per connected X account - 15,000 per 24 hours per X developer app  These limits do NOT apply to other platforms. WhatsApp sends are governed by Meta's per-number messaging tiers (unique business-initiated conversations per 24 hours) and per-number throughput instead.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_inbox_conversation_request = new \Zernio\Model\CreateInboxConversationRequest(); // \Zernio\Model\CreateInboxConversationRequest

try {
    $result = $apiInstance->createInboxConversation($create_inbox_conversation_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->createInboxConversation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_inbox_conversation_request** | [**\Zernio\Model\CreateInboxConversationRequest**](../Model/CreateInboxConversationRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateInboxConversation201Response**](../Model/CreateInboxConversation201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`, `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createInboxLabel()`

```php
createInboxLabel($create_inbox_label_request): \Zernio\Model\CreateInboxLabel201Response
```

Create a conversation label

Facebook Messenger only. Creates a custom label on the Page (Graph `POST /{page-id}/custom_labels`). Other platforms answer 400 `platform_not_supported`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$create_inbox_label_request = {"accountId":"64e1f0a9e2b5af0012ab34cd","name":"VIP"}; // \Zernio\Model\CreateInboxLabelRequest

try {
    $result = $apiInstance->createInboxLabel($create_inbox_label_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->createInboxLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **create_inbox_label_request** | [**\Zernio\Model\CreateInboxLabelRequest**](../Model/CreateInboxLabelRequest.md)|  | |

### Return type

[**\Zernio\Model\CreateInboxLabel201Response**](../Model/CreateInboxLabel201Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteInboxConversation()`

```php
deleteInboxConversation($conversation_id, $account_id): \Zernio\Model\DeleteInboxConversation200Response
```

Delete conversation

Permanently deletes Zernio's stored copy of one conversation and every message in it, in one transaction, and unlinks the contact channel that pointed at it.  ### What is kept  - Nothing is deleted on the platform (the thread stays in WhatsApp, Messenger or Instagram). - The contact record is kept: call DELETE /v1/contacts/{contactId} to erase the person's name and number as well.  Inbound media copies Zernio stored are removed on a best-effort basis.  ### Re-imports  A platform re-sync can import the thread again:  - WhatsApp coexistence numbers receive their messaging history from Meta repeatedly. - A Facebook or Instagram account whose DM history walk has not finished imports it on that walk.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | Opaque conversation identifier, accepted verbatim from the list endpoint or from the conversationId on inbox webhooks. Format not to be assumed.
$account_id = 'account_id_example'; // string | Account ID

try {
    $result = $apiInstance->deleteInboxConversation($conversation_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->deleteInboxConversation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| Opaque conversation identifier, accepted verbatim from the list endpoint or from the conversationId on inbox webhooks. Format not to be assumed. | |
| **account_id** | **string**| Account ID | |

### Return type

[**\Zernio\Model\DeleteInboxConversation200Response**](../Model/DeleteInboxConversation200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteInboxLabel()`

```php
deleteInboxLabel($label_id, $account_id): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Delete a conversation label

Facebook Messenger only. Deletes a custom label from the Page (Graph `DELETE /{label-id}`), which also removes it from every conversation. The id must be one of the Page's custom labels, otherwise 404 `resource_not_found`. Other platforms answer 400 `platform_not_supported`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$label_id = 'label_id_example'; // string | Meta label id
$account_id = 'account_id_example'; // string | Facebook social account ID

try {
    $result = $apiInstance->deleteInboxLabel($label_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->deleteInboxLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **label_id** | **string**| Meta label id | |
| **account_id** | **string**| Facebook social account ID | |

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

## `deleteInboxMessage()`

```php
deleteInboxMessage($conversation_id, $message_id, $account_id): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Delete message

Delete a message from a conversation. Platform support varies:  - Telegram: full delete (bot's own messages anytime, others if admin) - X: full delete (own DM events only) - Bluesky: delete for self only (recipient still sees it) - Reddit: delete from sender's view only - iMessage: unsend (the bubble disappears for the recipient) within 2 minutes of sending (Apple's limit; 409 `unsend_window_expired` after that). Own outbound messages only. - Facebook, Instagram, WhatsApp: not supported (returns 400)

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | The conversation ID
$message_id = 'message_id_example'; // string | The platform message ID to delete
$account_id = 'account_id_example'; // string | Account ID

try {
    $result = $apiInstance->deleteInboxMessage($conversation_id, $message_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->deleteInboxMessage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| The conversation ID | |
| **message_id** | **string**| The platform message ID to delete | |
| **account_id** | **string**| Account ID | |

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

## `editInboxMessage()`

```php
editInboxMessage($conversation_id, $message_id, $edit_inbox_message_request): \Zernio\Model\EditInboxMessage200Response
```

Edit message

Edit a previously sent message. Platform support: - Telegram: text and/or reply markup, any time - 'iMessage: text only, within 15 minutes of sending (Apple''s limit; 409 `edit_window_expired` after that). Group messages included. The stored message keeps its edit history.' - All others: returns 400

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | The conversation ID
$message_id = 'message_id_example'; // string | The platform message ID to edit (iMessage also accepts the Zernio message id)
$edit_inbox_message_request = new \Zernio\Model\EditInboxMessageRequest(); // \Zernio\Model\EditInboxMessageRequest

try {
    $result = $apiInstance->editInboxMessage($conversation_id, $message_id, $edit_inbox_message_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->editInboxMessage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| The conversation ID | |
| **message_id** | **string**| The platform message ID to edit (iMessage also accepts the Zernio message id) | |
| **edit_inbox_message_request** | [**\Zernio\Model\EditInboxMessageRequest**](../Model/EditInboxMessageRequest.md)|  | |

### Return type

[**\Zernio\Model\EditInboxMessage200Response**](../Model/EditInboxMessage200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInboxConversation()`

```php
getInboxConversation($conversation_id, $account_id): \Zernio\Model\GetInboxConversation200Response
```

Get conversation

Retrieve details and metadata for a specific conversation. Requires accountId query parameter.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | Opaque conversation identifier, accepted verbatim from the list endpoint or from the conversationId on inbox webhooks. Format not to be assumed.
$account_id = 'account_id_example'; // string | The account ID

try {
    $result = $apiInstance->getInboxConversation($conversation_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->getInboxConversation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| Opaque conversation identifier, accepted verbatim from the list endpoint or from the conversationId on inbox webhooks. Format not to be assumed. | |
| **account_id** | **string**| The account ID | |

### Return type

[**\Zernio\Model\GetInboxConversation200Response**](../Model/GetInboxConversation200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInboxConversationMessages()`

```php
getInboxConversationMessages($conversation_id, $account_id, $limit, $cursor, $sort_order): \Zernio\Model\GetInboxConversationMessages200Response
```

List messages

Fetch messages for a specific conversation, with cursor-based pagination and ordering control.  ### Pagination  Pass `pagination.nextCursor` from a prior response back as the `cursor` query param to fetch the next page. The cursor is opaque; do not parse or construct it client-side.  ### Sort order  Defaults to `asc` (oldest first, chat style). For the \"show me the latest messages\" pattern, pass `?sortOrder=desc&limit=N`.  - X, Instagram, Telegram, WhatsApp and Reddit honor the requested order from the local message store. - Facebook and Bluesky upstream APIs only return newest-first and have no order parameter. Sort order is best-effort and only reverses items within a single page (pages still walk newest→oldest).  The response field `sortOrderApplied` tells you what was actually applied.  ### Platform limits  - **Reddit**: threads are paginated client-side because Reddit's API has no per-thread cursor. Very long threads may be upstream-truncated by Reddit's inbox/sent windows (~100 most-recent items each); this is a Reddit platform limitation. - **Instagram and Facebook**: conversations include history from before the account was connected, replayed from Meta. See below. - **X**: X's encrypted \"X Chat\" messages are not accessible via the API. Conversations where the other participant uses encrypted X Chat may only show your outgoing messages. See the list conversations endpoint for more details.  The Meta replay covers the 500 most recent messages per conversation: a longer thread keeps its newest 500 and older messages are not retrievable. Messages that arrived after the account was connected are unaffected. Replayed messages are stored as already read and emit no webhooks.  ### Read state  This endpoint is read-only and does NOT mark messages as read or send read receipts. To mark a conversation read (and send WhatsApp blue ticks on eligible accounts), call `POST /v1/inbox/conversations/{conversationId}/read`.  ### Staying in sync  Do not poll every conversation on a timer. Subscribe to the `message.received` webhook, and reconcile with `GET /v1/inbox/conversations?updatedSince=...`, which returns only the conversations that changed. Then fetch the newest messages of those conversations here with `sortOrder=desc&limit=N`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | Opaque conversation identifier, accepted verbatim from the list endpoint or from the conversationId on inbox webhooks. Format not to be assumed.
$account_id = 'account_id_example'; // string | Account ID. Optional: the account is taken from the conversation. Pass it when the conversation id is an Instagram thread id, or when the call answers 400 `missing_required_field` because the id matches conversations on more than one of your accounts.
$limit = 100; // int | Number of messages to return per page. Default 100, max 100.
$cursor = 'cursor_example'; // string | Opaque pagination cursor. Pass `pagination.nextCursor` from a prior response verbatim: a cursor we cannot parse returns 400 rather than silently restarting from the first page.
$sort_order = 'asc'; // string | Order of returned messages. Default `asc` (oldest first, chat style). X, Instagram, Telegram, WhatsApp and Reddit honor this order across cursor pages. For Facebook and Bluesky, only intra-page ordering is affected. Pages always walk newest→oldest. See `sortOrderApplied` in the response.

try {
    $result = $apiInstance->getInboxConversationMessages($conversation_id, $account_id, $limit, $cursor, $sort_order);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->getInboxConversationMessages: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| Opaque conversation identifier, accepted verbatim from the list endpoint or from the conversationId on inbox webhooks. Format not to be assumed. | |
| **account_id** | **string**| Account ID. Optional: the account is taken from the conversation. Pass it when the conversation id is an Instagram thread id, or when the call answers 400 &#x60;missing_required_field&#x60; because the id matches conversations on more than one of your accounts. | [optional] |
| **limit** | **int**| Number of messages to return per page. Default 100, max 100. | [optional] [default to 100] |
| **cursor** | **string**| Opaque pagination cursor. Pass &#x60;pagination.nextCursor&#x60; from a prior response verbatim: a cursor we cannot parse returns 400 rather than silently restarting from the first page. | [optional] |
| **sort_order** | **string**| Order of returned messages. Default &#x60;asc&#x60; (oldest first, chat style). X, Instagram, Telegram, WhatsApp and Reddit honor this order across cursor pages. For Facebook and Bluesky, only intra-page ordering is affected. Pages always walk newest→oldest. See &#x60;sortOrderApplied&#x60; in the response. | [optional] [default to &#39;asc&#39;] |

### Return type

[**\Zernio\Model\GetInboxConversationMessages200Response**](../Model/GetInboxConversationMessages200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getInboxUnreadCount()`

```php
getInboxUnreadCount($profile_id, $platform, $account_id, $status): \Zernio\Model\GetInboxUnreadCount200Response
```

Count unread conversations

Count the conversations holding at least one unread incoming message, across the connected messaging accounts. Use it for an unread badge instead of paging GET /v1/inbox/conversations?unread=true, which lists the same conversations.  Read state is kept by Zernio, not by the platform. An incoming message stays unread until its conversation is marked read, in one of two ways:  - POST /v1/inbox/conversations/{conversationId}/read. - On Telegram, Slack, SMS, RCS, iMessage, email and TikTok, reading its messages with GET /v1/inbox/conversations/{conversationId}/messages.  Messages you send never count, and replayed Meta history is stored as already read.  - The count stops at 1000. `capped: true` means there are at least that many. - Read from a replica, so it can trail a conversation you just marked read by about a second. - On Bluesky and Reddit, a listed thread whose messages Zernio has not pulled yet has no local read state and is not counted. - In the shared WhatsApp and iMessage sandboxes, only your own test conversations count.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Count only accounts in this profile
$platform = 'platform_example'; // string | Count only accounts on this platform
$account_id = 'account_id_example'; // string | Count only this account
$status = 'status_example'; // string | Count only conversations with this status. Both are counted when omitted, as GET /v1/inbox/conversations lists both.

try {
    $result = $apiInstance->getInboxUnreadCount($profile_id, $platform, $account_id, $status);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->getInboxUnreadCount: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Count only accounts in this profile | [optional] |
| **platform** | **string**| Count only accounts on this platform | [optional] |
| **account_id** | **string**| Count only this account | [optional] |
| **status** | **string**| Count only conversations with this status. Both are counted when omitted, as GET /v1/inbox/conversations lists both. | [optional] |

### Return type

[**\Zernio\Model\GetInboxUnreadCount200Response**](../Model/GetInboxUnreadCount200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMessageAttachment()`

```php
getMessageAttachment($conversation_id, $message_id, $index, $account_id, $format): \Zernio\Model\GetMessageAttachment200Response
```

Resolve message attachment

Resolve one attachment on a message to a media url that works right now.  ### Why it exists  Instagram and Facebook sign DM media urls per request and expire them. So the `url` on a message is a snapshot: it works when you read the message and stops working later.  This endpoint checks the stored url and, when it has gone stale, re-mints the message's media from Meta and persists it before answering.  The message id never expires, so this URL is the one to store. It is returned ready-made on each attachment as `refreshUrl` when you read a message over REST.  ### Building the URL from a webhook  **Webhook payloads do not carry `refreshUrl`**, so a webhook-driven integration builds this URL itself. Every piece is in the event:  - `message.conversationId` - `message.platformMessageId` - the attachment's zero-based position - `account.accountId`  **`accountId` is a required query parameter**. Omitting it returns `400` `missing_required_field`, which is the same requirement `GET /v1/whatsapp/media/{mediaId}` has.  ### Response format  - By default it responds `302` to the live media url, so it can be used directly as an `<img src>` on a browser session. - API-key integrators should pass `?format=json` and read `url` off the body, since a browser cannot attach an Authorization header to an image request.  ### Other platforms  Only Instagram and Facebook media can be re-minted. On other platforms the stored url is returned as-is when it still resolves, and `404` otherwise.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | The conversation ID (Zernio id or platform conversation id)
$message_id = 'message_id_example'; // string | The message id as returned by the list-messages endpoint (the platform message id)
$index = 56; // int | Zero-based position of the attachment in the message's attachments array
$account_id = 'account_id_example'; // string | Account ID. Required: without it the request returns 400 missing_required_field.
$format = 'redirect'; // string | `redirect` (default) answers 302 to the media; `json` returns the url in the body

try {
    $result = $apiInstance->getMessageAttachment($conversation_id, $message_id, $index, $account_id, $format);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->getMessageAttachment: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| The conversation ID (Zernio id or platform conversation id) | |
| **message_id** | **string**| The message id as returned by the list-messages endpoint (the platform message id) | |
| **index** | **int**| Zero-based position of the attachment in the message&#39;s attachments array | |
| **account_id** | **string**| Account ID. Required: without it the request returns 400 missing_required_field. | |
| **format** | **string**| &#x60;redirect&#x60; (default) answers 302 to the media; &#x60;json&#x60; returns the url in the body | [optional] [default to &#39;redirect&#39;] |

### Return type

[**\Zernio\Model\GetMessageAttachment200Response**](../Model/GetMessageAttachment200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getMessengerContact()`

```php
getMessengerContact($conversation_id, $account_id): \Zernio\Model\GetMessengerContact200Response
```

Get a Messenger contact's language, time zone and gender

Reads the language, time zone and gender of the person in a Facebook Messenger conversation, live from Meta with the Page token.  Available on Facebook Page conversations only. Instagram and every other platform answer 400 `platform_not_supported`.  Meta shares each field only when the person made it available, so any field can be `null`. A null field is not an error.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | The conversation ID
$account_id = 'account_id_example'; // string | The Facebook social account ID

try {
    $result = $apiInstance->getMessengerContact($conversation_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->getMessengerContact: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| The conversation ID | |
| **account_id** | **string**| The Facebook social account ID | |

### Return type

[**\Zernio\Model\GetMessengerContact200Response**](../Model/GetMessengerContact200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listConversationLabels()`

```php
listConversationLabels($conversation_id, $account_id): \Zernio\Model\ListInboxLabels200Response
```

List the labels on a conversation

Facebook Messenger only. Lists the Page's custom labels applied to the person in this conversation (Graph `/{psid}/custom_labels`). Other platforms answer 400 `platform_not_supported`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | Conversation ID (Zernio id or Meta platform conversation id)
$account_id = 'account_id_example'; // string | Facebook social account ID

try {
    $result = $apiInstance->listConversationLabels($conversation_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->listConversationLabels: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| Conversation ID (Zernio id or Meta platform conversation id) | |
| **account_id** | **string**| Facebook social account ID | |

### Return type

[**\Zernio\Model\ListInboxLabels200Response**](../Model/ListInboxLabels200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listInboxConversations()`

```php
listInboxConversations($profile_id, $platform, $updated_since, $status, $folder, $sort_order, $limit, $cursor, $account_id, $tags, $unread): \Zernio\Model\ListInboxConversations200Response
```

List conversations

Fetch conversations (DMs) from all connected messaging accounts in a single API call. Supports filtering by profile and platform. Results are aggregated and deduplicated.  Supported platforms: Facebook, Instagram, X, Bluesky, Reddit, Telegram, WhatsApp, iMessage, SMS, LINE and WeChat.  ### X limitation  X has replaced traditional DMs with encrypted \"X Chat\" for many accounts. Messages sent or received through encrypted X Chat are not accessible via X's API (the /2/dm_events endpoint only returns legacy unencrypted DMs).  This means some X conversations may show only outgoing messages or appear empty. This is an X platform limitation that affects all third-party applications. See X's docs on encrypted messaging for more details.  ### Instagram and Facebook pre-connect history  When one of these accounts is connected, Zernio replays the DM history the account already holds on Meta, so conversations that began before the account was connected appear here. Up to 500 conversations per account are replayed.  - The replay runs in the background and can finish after a listing you have already taken. - Replayed conversations keep their original lastMessageAt, so they sort into date order rather than appearing at the top. - If you mirror this endpoint into your own store, re-run the sweep rather than relying on a single pass at connect time. - Replayed history emits no webhooks and is stored as already read, so it never affects unread counts. - Threads that Meta refuses to serve are skipped. - An account whose Instagram \"connected tools\" message access is turned off is not replayed at all.  ### Incremental sync (recommended over polling the full list)  Subscribe to the `message.received` webhook for real-time delivery, and use `updatedSince` to reconcile instead of re-reading every conversation:  1. Call with `updatedSince` set to the last time you synced. Only conversations written at or after it are returned (a new message, a status change, participant details), oldest change first, each with its `updatedAt`. 2. While `pagination.hasMore` is true, call again with the same `updatedSince` plus `cursor` set to `pagination.nextCursor`. 3. On the last page, store `sync.nextUpdatedSince` and pass it as `updatedSince` next time.  `sync.nextUpdatedSince` trails the read by one minute, so a conversation can be returned again on the next call. Upsert by `id` and refresh the latest messages of every returned conversation (`GET /v1/inbox/conversations/{conversationId}/messages?sortOrder=desc&limit=N`). Nothing is missed at page or call boundaries, including conversations written at the same instant.  With `updatedSince`, `sortOrder` is ignored. Conversations are read only from Zernio's store, never live from a platform, and `folder=requests` cannot be combined with it. When `meta.accountsFailed` is above zero, re-run the same window for each failed account with `accountId`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$profile_id = 'profile_id_example'; // string | Filter by profile ID
$platform = 'platform_example'; // string | Filter by platform
$updated_since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | ISO 8601 date-time with a timezone (e.g. `2026-11-19T10:00:00Z`). Turns the list into a change feed: only conversations written at or after this instant, ordered by `updatedAt` ascending. Feed `sync.nextUpdatedSince` from the last page back here. See Incremental sync above.
$status = 'status_example'; // string | Filter by conversation status
$folder = 'inbox'; // string | `requests` lists Facebook Page Message Requests (threads from people the account has not accepted) live from Meta, each item with `folder: requests`.  Meta has no accept call: replying moves a thread to the inbox, which is what POST /v1/inbox/conversations/{conversationId}/accept does.  - When Meta will not list the folder for the one account asked (`accountId`), the call answers 400 PLATFORM_LIMITATION. Across several accounts, the refusal is reported per account in meta.failedAccounts. - Instagram accounts (Instagram Login and Facebook Login) answer PLATFORM_LIMITATION, because Meta does not separate the folder on Instagram. Only Facebook Pages are served.  One page of up to `limit` threads. `pagination.hasMore` is true when threads past `limit` were cut (narrow with `accountId`). `pagination.nextCursor` is always null and a `cursor` answers 400.
$sort_order = 'desc'; // string | Sort order by updated time
$limit = 50; // int | Maximum number of conversations to return; values above 100 are served as 100.
$cursor = 'cursor_example'; // string | Pagination cursor for next page
$account_id = 'account_id_example'; // string | Filter by specific account ID
$tags = 'tags_example'; // string | Comma-separated contact tags. Returns only conversations whose contact has any of them. Cannot be combined with folder=requests.
$unread = True; // bool | `true` returns only conversations holding at least one unread incoming message.  Read state is kept by Zernio, not by the platform. An incoming message stays unread until its conversation is marked read, in one of two ways:  - POST /v1/inbox/conversations/{conversationId}/read. - On Telegram, Slack, SMS, RCS, iMessage, email and TikTok, reading its messages with GET /v1/inbox/conversations/{conversationId}/messages.  Messages you send never count, and replayed Meta history is stored as already read.  - On Bluesky and Reddit, a listed thread whose messages Zernio has not pulled yet (it pulls them when the thread is opened or when background polling reaches it) has no local read state and is not returned. - Cannot be combined with `folder=requests` or `updatedSince`.  To render a badge without paging, use GET /v1/inbox/unread-count.

try {
    $result = $apiInstance->listInboxConversations($profile_id, $platform, $updated_since, $status, $folder, $sort_order, $limit, $cursor, $account_id, $tags, $unread);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->listInboxConversations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **profile_id** | **string**| Filter by profile ID | [optional] |
| **platform** | **string**| Filter by platform | [optional] |
| **updated_since** | **\DateTime**| ISO 8601 date-time with a timezone (e.g. &#x60;2026-11-19T10:00:00Z&#x60;). Turns the list into a change feed: only conversations written at or after this instant, ordered by &#x60;updatedAt&#x60; ascending. Feed &#x60;sync.nextUpdatedSince&#x60; from the last page back here. See Incremental sync above. | [optional] |
| **status** | **string**| Filter by conversation status | [optional] |
| **folder** | **string**| &#x60;requests&#x60; lists Facebook Page Message Requests (threads from people the account has not accepted) live from Meta, each item with &#x60;folder: requests&#x60;.  Meta has no accept call: replying moves a thread to the inbox, which is what POST /v1/inbox/conversations/{conversationId}/accept does.  - When Meta will not list the folder for the one account asked (&#x60;accountId&#x60;), the call answers 400 PLATFORM_LIMITATION. Across several accounts, the refusal is reported per account in meta.failedAccounts. - Instagram accounts (Instagram Login and Facebook Login) answer PLATFORM_LIMITATION, because Meta does not separate the folder on Instagram. Only Facebook Pages are served.  One page of up to &#x60;limit&#x60; threads. &#x60;pagination.hasMore&#x60; is true when threads past &#x60;limit&#x60; were cut (narrow with &#x60;accountId&#x60;). &#x60;pagination.nextCursor&#x60; is always null and a &#x60;cursor&#x60; answers 400. | [optional] [default to &#39;inbox&#39;] |
| **sort_order** | **string**| Sort order by updated time | [optional] [default to &#39;desc&#39;] |
| **limit** | **int**| Maximum number of conversations to return; values above 100 are served as 100. | [optional] [default to 50] |
| **cursor** | **string**| Pagination cursor for next page | [optional] |
| **account_id** | **string**| Filter by specific account ID | [optional] |
| **tags** | **string**| Comma-separated contact tags. Returns only conversations whose contact has any of them. Cannot be combined with folder&#x3D;requests. | [optional] |
| **unread** | **bool**| &#x60;true&#x60; returns only conversations holding at least one unread incoming message.  Read state is kept by Zernio, not by the platform. An incoming message stays unread until its conversation is marked read, in one of two ways:  - POST /v1/inbox/conversations/{conversationId}/read. - On Telegram, Slack, SMS, RCS, iMessage, email and TikTok, reading its messages with GET /v1/inbox/conversations/{conversationId}/messages.  Messages you send never count, and replayed Meta history is stored as already read.  - On Bluesky and Reddit, a listed thread whose messages Zernio has not pulled yet (it pulls them when the thread is opened or when background polling reaches it) has no local read state and is not returned. - Cannot be combined with &#x60;folder&#x3D;requests&#x60; or &#x60;updatedSince&#x60;.  To render a badge without paging, use GET /v1/inbox/unread-count. | [optional] |

### Return type

[**\Zernio\Model\ListInboxConversations200Response**](../Model/ListInboxConversations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listInboxLabels()`

```php
listInboxLabels($account_id): \Zernio\Model\ListInboxLabels200Response
```

List the Page's conversation labels

Facebook Messenger only. Lists the custom labels defined on the Page (Graph `/{page-id}/custom_labels`). Other platforms answer 400 `platform_not_supported`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$account_id = 'account_id_example'; // string | Facebook social account ID

try {
    $result = $apiInstance->listInboxLabels($account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->listInboxLabels: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **account_id** | **string**| Facebook social account ID | |

### Return type

[**\Zernio\Model\ListInboxLabels200Response**](../Model/ListInboxLabels200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `markConversationRead()`

```php
markConversationRead($conversation_id, $send_typing_indicator_request): \Zernio\Model\MarkConversationRead200Response
```

Mark a conversation as read

Marks all unread incoming messages in the conversation as read.  For WhatsApp, this also sends read receipts (blue ticks) to the contact, EXCEPT on coexistence accounts (where the WhatsApp Business app on the customer's phone owns read state and we never override it).  For iMessage, this also marks the conversation read with the contact (1:1 conversations only). Best-effort.  For Instagram (Instagram Login and Facebook Login) and Facebook Messenger, this also sends a `mark_seen` read receipt to the contact, so they see the conversation as seen. Best-effort: a Meta failure never fails the request.  This is the explicit, human-driven counterpart to `GET .../messages`, which is side-effect-free and does NOT mark anything read. Call this when a user actually views the conversation.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | The conversation ID
$send_typing_indicator_request = new \Zernio\Model\SendTypingIndicatorRequest(); // \Zernio\Model\SendTypingIndicatorRequest

try {
    $result = $apiInstance->markConversationRead($conversation_id, $send_typing_indicator_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->markConversationRead: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| The conversation ID | |
| **send_typing_indicator_request** | [**\Zernio\Model\SendTypingIndicatorRequest**](../Model/SendTypingIndicatorRequest.md)|  | |

### Return type

[**\Zernio\Model\MarkConversationRead200Response**](../Model/MarkConversationRead200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `removeConversationLabel()`

```php
removeConversationLabel($conversation_id, $label_id, $account_id): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Remove a label from a conversation

Facebook Messenger only. Removes one of the Page's custom labels from the person in this conversation (Graph `DELETE /{label-id}/label?user={psid}`). The label itself stays on the Page. The id must be one of the Page's custom labels, otherwise 404 `resource_not_found`. Other platforms answer 400 `platform_not_supported`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | Conversation ID (Zernio id or Meta platform conversation id)
$label_id = 'label_id_example'; // string | Meta label id
$account_id = 'account_id_example'; // string | Facebook social account ID

try {
    $result = $apiInstance->removeConversationLabel($conversation_id, $label_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->removeConversationLabel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| Conversation ID (Zernio id or Meta platform conversation id) | |
| **label_id** | **string**| Meta label id | |
| **account_id** | **string**| Facebook social account ID | |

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

## `removeMessageReaction()`

```php
removeMessageReaction($conversation_id, $message_id, $account_id): \Zernio\Model\RemoveMessageReaction200Response
```

Remove reaction

Remove a reaction from a message.  ### Platform support  - Telegram: send empty reaction array to clear - WhatsApp: send empty emoji to remove - Instagram and Facebook Messenger: sends Meta's `unreact` action; the emoji does not need to be repeated - Slack: removes the reaction we previously sent on that message - iMessage: retracts your existing tapback or emoji reaction on the message (400 when you have none) - All others: returns 400 (not supported)

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | The conversation ID
$message_id = 'message_id_example'; // string | The platform message ID (as returned by GET /messages) or the Zernio message ID (as returned by the reaction webhook)
$account_id = 'account_id_example'; // string | Account ID

try {
    $result = $apiInstance->removeMessageReaction($conversation_id, $message_id, $account_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->removeMessageReaction: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| The conversation ID | |
| **message_id** | **string**| The platform message ID (as returned by GET /messages) or the Zernio message ID (as returned by the reaction webhook) | |
| **account_id** | **string**| Account ID | |

### Return type

[**\Zernio\Model\RemoveMessageReaction200Response**](../Model/RemoveMessageReaction200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `searchInboxConversations()`

```php
searchInboxConversations($query, $direction, $profile_id, $platform, $account_id, $limit, $cursor): \Zernio\Model\SearchInboxConversations200Response
```

Search conversations

Search your conversations two ways at once, and get back the matching conversations, most-recent match first.  ### Message text  Matches words inside message bodies. Case-insensitive and accent-insensitive, exact tokens only (no substrings, no stemming). Each hit carries up to 3 most-recent matching messages.  With direction=outgoing you can collect examples of how you write to customers, for example to teach an AI agent your tone of voice.  ### Contact identity  Matches the participant's name, username, or phone number as a case-insensitive substring. These hits have matchCount 0 and an empty matches array.  A conversation that matches both ways is returned once, carrying its message matches.  ### Searchable platforms  Only platforms whose messages are stored by Zernio are searchable: WhatsApp, SMS, Telegram, Facebook, Instagram, X and Reddit.  Bluesky conversations are fetched live from the platform and cannot be searched; those accounts are listed in meta.accountsSkipped.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$query = 'query_example'; // string | Text to search for, in message content and in the contact's name, username, or phone number
$direction = 'direction_example'; // string | Only match messages sent to you (incoming) or by you (outgoing). Contact-identity matching is not applied when this is set.
$profile_id = 'profile_id_example'; // string | Filter by profile ID
$platform = 'platform_example'; // string | Filter by platform (searchable platforms only)
$account_id = 'account_id_example'; // string | Filter by specific account ID
$limit = 20; // int | Maximum number of conversations to return
$cursor = 'cursor_example'; // string | Opaque pagination cursor. Pass back pagination.nextCursor verbatim; do not construct one.

try {
    $result = $apiInstance->searchInboxConversations($query, $direction, $profile_id, $platform, $account_id, $limit, $cursor);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->searchInboxConversations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **query** | **string**| Text to search for, in message content and in the contact&#39;s name, username, or phone number | |
| **direction** | **string**| Only match messages sent to you (incoming) or by you (outgoing). Contact-identity matching is not applied when this is set. | [optional] |
| **profile_id** | **string**| Filter by profile ID | [optional] |
| **platform** | **string**| Filter by platform (searchable platforms only) | [optional] |
| **account_id** | **string**| Filter by specific account ID | [optional] |
| **limit** | **int**| Maximum number of conversations to return | [optional] [default to 20] |
| **cursor** | **string**| Opaque pagination cursor. Pass back pagination.nextCursor verbatim; do not construct one. | [optional] |

### Return type

[**\Zernio\Model\SearchInboxConversations200Response**](../Model/SearchInboxConversations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendInboxMessage()`

```php
sendInboxMessage($conversation_id, $send_inbox_message_request, $idempotency_key): \Zernio\Model\SendInboxMessage200Response
```

Send message

Send a message in a conversation. Supports text, attachments, quick replies, buttons, templates, and message tags. Attachment and interactive message support varies by platform.  ### Email threads (Google / Microsoft accounts)  The text is sent as a reply to the latest mail of the thread, in either direction, with its recipients and a \"Re:\" subject. `cc` adds recipients. `message` is required.  - 400: attachments and `replyTo` are rejected here (use POST /v1/email/messages/{messageId}/reply for a reply with attachments) - 412 `account_scope_missing`: the account was connected without the `email` area - 409: the account is disconnected - 402: a Gmail account without a card on file  Mail sends count toward the mailbox's daily cap, never toward managed messages.  ### WhatsApp per-recipient rate limit  WhatsApp caps how many messages you may send to the same recipient in a short window. It rejects the excess with error code `131056` (\"Too many messages sent to this recipient\").  Pace sends to a single recipient at roughly 10 per minute; bursts above that return a `400` with code `131056`. Sends to other recipients are unaffected, so parallelise across recipients rather than flooding one.  ### iMessage pacing  Messages to contacts who have not written to the sender in the last 24 hours must be at least 2 minutes apart per sender.  A send inside that window returns `429` with code `new_contact_limit` and the time to retry. Replies to contacts who wrote within the last day are not paced.  A thread opened with `POST /v1/inbox/conversations` takes at most two follow-ups before the contact replies, at least 24 hours apart:  - `429 new_contact_limit`: a follow-up sent sooner - `409 recipient_must_message_first`: a fourth message  Each such follow-up counts as a new conversation:  - No links, emails, phone numbers, prices or attachments (`400 invalid_content`). - It uses the sender's 15-minute spacing and daily warm-up (`429 new_contact_limit`).  Text must be shorter than 10,000 characters.  ### LINE replies  A reply sent within about a minute of the customer's message uses LINE's free reply token. Later replies go out as push messages, which count toward the LINE Official Account's monthly message quota (set and billed by LINE).  ### WeChat 48-hour window  WeChat only accepts replies within 48 hours of the customer's last message, and up to 5 messages in that window. Outside it the send is rejected; the window opens again when the customer writes.  ### WhatsApp template messages  To send an approved template into this conversation (required when the 24-hour customer-service window is closed), use the `template` field with a single element carrying the template reference: `{ \"elements\": [{ \"name\": ..., \"language\": ..., \"components\": [...] }] }`. See the `template` field below for the exact shape.  To send a template to a phone number you have no conversation with yet, use the create-conversation endpoint (POST /v1/inbox/conversations) instead.  #### Template lookup  Zernio resolves the exact APPROVED template name and language before any WhatsApp template send. A failed lookup or missing exact definition sends no message and returns code `platform_api_error`, type `platform_error`, and platform `whatsapp`.  Sanitized Meta code, message, and `error_data.details` are returned in `platformError`. `details` identifies `phase: template_lookup`, the query-free endpoint, upstream status, and only safe provider usage or retry headers.  ### WhatsApp interactive messages  Rich interactive messages (list, CTA URL, Flow, location request) are available via the `interactive` field. Tap events are delivered through the `message.received` webhook with WhatsApp-specific `metadata` fields (`interactiveType`, `interactiveId`, `flowResponseJson`, `flowResponseData`).  ### Idempotency  Send an `Idempotency-Key` header to make retries safe (e.g. after a client-side timeout where delivery is unknown). Works for JSON and multipart (file upload) requests alike. Keys are retained for 24 hours.  - Same key + same body: replays the original response (with `Idempotent-Replayed: true`) instead of sending the message a second time. - Same key + different body: returns 422. - A key still in flight: returns 409.  Only successful (2xx) responses are stored for replay. If the request throws or returns a non-2xx status, the key is released so the same key can be retried once the problem is fixed. The header therefore protects the \"request succeeded but the response was lost\" case.  Exception: a WhatsApp, Facebook or Instagram send that Meta answers with a server error (5xx, e.g. WhatsApp code 131000) is stored and replayed as its `502`, since the message may have been delivered. Send it again with a new key only if a duplicate is acceptable.  For an ambiguous failure (a 5xx or a network timeout), reconcile before retrying. A failure after the platform already accepted the message also releases the key, so a blind retry could send it twice.  List the conversation's messages first. Treat an empty result as inconclusive rather than as proof nothing was sent, since a send that failed while being recorded leaves no trace on our side.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | Opaque conversation identifier, accepted verbatim from the list endpoint or from the conversationId on inbox webhooks. Format not to be assumed.
$send_inbox_message_request = {"accountId":"6a7adc04d0fe733d1a1bed76","message":"Reply yes to continue.","attachmentUrl":"https://cdn.example.com/property.jpg","attachmentType":"image","buttons":[{"type":"postback","title":"Yes","payload":"btn_0"},{"type":"postback","title":"No","payload":"btn_1"}]}; // \Zernio\Model\SendInboxMessageRequest
$idempotency_key = 'idempotency_key_example'; // string | Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago.

try {
    $result = $apiInstance->sendInboxMessage($conversation_id, $send_inbox_message_request, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->sendInboxMessage: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| Opaque conversation identifier, accepted verbatim from the list endpoint or from the conversationId on inbox webhooks. Format not to be assumed. | |
| **send_inbox_message_request** | [**\Zernio\Model\SendInboxMessageRequest**](../Model/SendInboxMessageRequest.md)|  | |
| **idempotency_key** | **string**| Optional client-generated unique key (e.g. a UUID) that makes retries safe.  - Same key + same body: replays the original response. - Same key + different body: 422. - Key still processing: 409.  A request cut off mid-handler (e.g. by a function timeout) can leave its key in progress, answering 409 until the key expires after 24 hours.  On the Ads create, boost and duplicate endpoints, a same-body retry runs again once the cut-off request started more than 15 minutes ago. | [optional] |

### Return type

[**\Zernio\Model\SendInboxMessage200Response**](../Model/SendInboxMessage200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`, `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `sendTypingIndicator()`

```php
sendTypingIndicator($conversation_id, $send_typing_indicator_request): \Zernio\Model\UpdateYoutubeDefaultPlaylist200Response
```

Send typing indicator

Show a typing indicator in a conversation.  ### Platform support  - Facebook Messenger: shows \"Page is typing...\" for 20 seconds. - Instagram: shows \"typing...\" to the recipient (works for both Instagram Login and Facebook Login accounts). The recipient must be signed in to Instagram to see it. - Telegram: shows \"Bot is typing...\" for 5 seconds. - WhatsApp: shows \"typing...\" for up to 25 seconds. Requires a recent inbound message in the conversation (Meta references the inbound message id) and also marks that message as read as a side-effect. - iMessage: shows a typing bubble for ~15 seconds (1:1 conversations only; requires a recent two-way exchange). - All others: returns 200 but no-op (platform doesn't support it).  ### Response  Typing indicators are best-effort. The endpoint always returns 200 even if the platform call fails.  `success` reports whether a typing indicator was actually sent to the platform (`false` on unsupported platforms or when the platform call failed).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | The conversation ID
$send_typing_indicator_request = new \Zernio\Model\SendTypingIndicatorRequest(); // \Zernio\Model\SendTypingIndicatorRequest

try {
    $result = $apiInstance->sendTypingIndicator($conversation_id, $send_typing_indicator_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->sendTypingIndicator: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| The conversation ID | |
| **send_typing_indicator_request** | [**\Zernio\Model\SendTypingIndicatorRequest**](../Model/SendTypingIndicatorRequest.md)|  | |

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

## `setConversationThreadControl()`

```php
setConversationThreadControl($conversation_id, $set_conversation_thread_control_request): \Zernio\Model\SetConversationThreadControl200Response
```

Change who answers a conversation (handover)

Changes who answers a conversation: Meta Business Agent handover on WhatsApp, Meta's conversation routing on Facebook and Instagram. On Instagram, Conversation Routing replaced the Handover Protocol in October 2025 and kept the thread-control calls below.  **WhatsApp**, on numbers with Meta Business Agent enabled:  - `release`: hand the conversation back to the agent so it resumes answering. You must currently hold control (sending any message takes it implicitly). - `take`: take control before sending anything, so the agent stops replying while an operator reads the thread. Meta accepts this only from the business configured as the number's escalation partner; other apps take control by sending a message. - `pass`: transfer control to the number's configured escalation partner, or to the agent with `target: ai_agent`. Meta's Cloud API currently rejects it (\"Pass action is not supported\", verified 2026-09-08); use `release` to hand a thread back to the agent.  **Facebook and Instagram** (conversation routing between the apps on the account, such as Page Inbox or the Instagram Inbox):  - `pass` with `targetAppId`: give the thread to another app (`pass_thread_control`). Page Inbox is 263902037430900, the Instagram Inbox is 1217981644879628. - `take`: take the thread back (`take_thread_control`), only on accounts connected through a Facebook Page. Instagram Login answers 400 `platform_not_supported`. - `take` preconditions: a default app set in the account's conversation routing settings, and Zernio allowed to take control of conversations (Page settings > Page setup > Advanced messaging). Otherwise Meta answers code 27 (400 `platform_api_error`). - `request`: ask the current owner to pass the thread (`request_thread_control`); nothing changes until it does. Not available on Instagram Login connections (400 `platform_not_supported`). - `release`: make the thread idle (`release_thread_control`); the account's default app answers next.  A send refused with `not_thread_owner` on a Facebook Login connection already tries `take` once and resends.  ### While another app owns the thread  While another app owns a Facebook or Instagram thread, inbound messages arrive with `metadata.standby: true` and a send answers 409 `not_thread_owner`.  The conversation's `threadControl` follows the result. This call does not fire `conversation.control_changed`; that event fires only when Meta tells Zernio another app passed a thread to it or took one from it.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | The conversation ID
$set_conversation_thread_control_request = {"accountId":"64e1f0a9e2b5af0012ab34cd","action":"pass","targetAppId":"263902037430900","metadata":"Customer asked for a human"}; // \Zernio\Model\SetConversationThreadControlRequest

try {
    $result = $apiInstance->setConversationThreadControl($conversation_id, $set_conversation_thread_control_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->setConversationThreadControl: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| The conversation ID | |
| **set_conversation_thread_control_request** | [**\Zernio\Model\SetConversationThreadControlRequest**](../Model/SetConversationThreadControlRequest.md)|  | |

### Return type

[**\Zernio\Model\SetConversationThreadControl200Response**](../Model/SetConversationThreadControl200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateInboxConversation()`

```php
updateInboxConversation($conversation_id, $update_inbox_conversation_request): \Zernio\Model\UpdateInboxConversation200Response
```

Update conversation status

Archive or activate a conversation. Requires accountId in request body.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$conversation_id = 'conversation_id_example'; // string | Opaque conversation identifier, accepted verbatim from the list endpoint or from the conversationId on inbox webhooks. Format not to be assumed.
$update_inbox_conversation_request = new \Zernio\Model\UpdateInboxConversationRequest(); // \Zernio\Model\UpdateInboxConversationRequest

try {
    $result = $apiInstance->updateInboxConversation($conversation_id, $update_inbox_conversation_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->updateInboxConversation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **conversation_id** | **string**| Opaque conversation identifier, accepted verbatim from the list endpoint or from the conversationId on inbox webhooks. Format not to be assumed. | |
| **update_inbox_conversation_request** | [**\Zernio\Model\UpdateInboxConversationRequest**](../Model/UpdateInboxConversationRequest.md)|  | |

### Return type

[**\Zernio\Model\UpdateInboxConversation200Response**](../Model/UpdateInboxConversation200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `uploadMediaDirect()`

```php
uploadMediaDirect($file, $content_type): \Zernio\Model\UploadMediaDirect200Response
```

Upload media file

Upload a media file using API key authentication and get back a publicly accessible URL. The URL can be used as attachmentUrl when sending inbox messages.  Files are stored in temporary storage and auto-delete after 7 days.  ### Size limit  The effective maximum is about 4.5 MB. The multipart body goes through the hosting platform's request body limit, which answers 413 before the endpoint's own 25 MB check is reached.  For larger files use POST /v1/media/presign and upload straight to storage.  ### Compared with /v1/media/upload  /v1/media/upload uses upload tokens for end-user flows. This endpoint takes your API key in the Authorization header, for programmatic use.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\MessagesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$file = '/path/to/file.txt'; // \SplFileObject | The file to upload (about 4.5 MB at most in practice; use POST /v1/media/presign for larger files)
$content_type = 'content_type_example'; // string | Override MIME type (e.g. \\\"image/jpeg\\\"). Auto-detected from file if not provided.

try {
    $result = $apiInstance->uploadMediaDirect($file, $content_type);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MessagesApi->uploadMediaDirect: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **file** | **\SplFileObject****\SplFileObject**| The file to upload (about 4.5 MB at most in practice; use POST /v1/media/presign for larger files) | |
| **content_type** | **string**| Override MIME type (e.g. \\\&quot;image/jpeg\\\&quot;). Auto-detected from file if not provided. | [optional] |

### Return type

[**\Zernio\Model\UploadMediaDirect200Response**](../Model/UploadMediaDirect200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `multipart/form-data`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
