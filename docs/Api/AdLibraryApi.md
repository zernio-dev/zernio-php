# Zernio\AdLibraryApi



All URIs are relative to https://zernio.com/api, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**searchAdLibrary()**](AdLibraryApi.md#searchAdLibrary) | **GET** /v1/ads/library | Search the public Ad Library |


## `searchAdLibrary()`

```php
searchAdLibrary($platform, $account_id, $q, $page_ids, $advertiser, $countries, $ad_type, $status, $platforms, $media_type, $languages, $since, $until, $search_type, $fields, $include_media, $limit, $after): \Zernio\Model\SearchAdLibrary200Response
```

Search the public Ad Library

Searches Meta's or LinkedIn's public Ad Library to see what ads other advertisers run, for competitor and market research.  ### Which library is searched  - Meta's Ad Library (`GET /ads_archive`) is searched with Zernio's own developer access, so `platform=meta` needs no connected account at all. - LinkedIn's Ad Library (`GET /rest/adLibrary`) runs on a connected `linkedin` / `linkedinads` account, passed as `accountId`. - Passing a Meta account as `accountId` also selects Meta.  Rows are returned in the platform's raw shape under `data`. `paging.after` is an opaque cursor on both (`null` when exhausted).  **Meta coverage.** Political and social-issue ads are searchable worldwide. Every other ad is in the archive only if it was delivered to the EU or UK within the last year, so a US-only commercial advertiser is invisible.  Spend, impressions and demographics are political-only fields and are left out of the default projection; request them via `fields`.  **Meta rate limit.** Meta searches are capped at 40 requests per hour per team, because all customers share Zernio's Meta quota. Meta can also throttle that shared quota. Either way you get a `429` with `Retry-After`: wait that long before retrying.  **LinkedIn coverage.** Ads served after June 1 2023, worldwide, kept for a year after their last impression. EU-delivered ads carry impression ranges and the disclosed targeting facets.  LinkedIn pages are capped at 25 ads (`limit` > 25 is a 400), and `after` is the next offset. Meta takes up to 100, or 25 with `includeMedia`.  ### Which params apply  - Both: `q`, `countries`, `limit`, `after` - Meta-only: `pageIds`, `adType`, `status`, `platforms`, `mediaType`, `languages`, `searchType`, `fields`, `includeMedia`, `since`, `until` - LinkedIn-only: `advertiser`  Passing a param the account's platform does not support is a 400 naming the param.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Zernio\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Zernio\Api\AdLibraryApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$platform = 'platform_example'; // string | Which archive to search. `meta` needs no accountId. Required unless accountId is given.
$account_id = 'account_id_example'; // string | Zernio SocialAccount id. Required for LinkedIn (linkedin / linkedinads: its token searches). Optional for Meta, where any facebook / instagram / metaads account only selects the platform.
$q = 'q_example'; // string | Keyword search. Meta does not translate it, so write it in the ads' language. Required unless pageIds (Meta) or advertiser (LinkedIn) is given.
$page_ids = 'page_ids_example'; // string | Meta only. Comma-separated Facebook Page ids (max 10) whose ads to list.
$advertiser = 'advertiser_example'; // string | LinkedIn only. Advertiser (Page) name to search.
$countries = 'countries_example'; // string | Comma-separated ISO 3166-1 alpha-2 codes the ads reached. Meta defaults to ALL (an explicit ALL is Meta-only); LinkedIn searches every market when omitted.
$ad_type = 'ALL'; // string | Meta only.
$status = 'ACTIVE'; // string | Meta only. ACTIVE = eligible for delivery right now.
$platforms = 'platforms_example'; // string | Meta only. Comma-separated publisher platforms: FACEBOOK, INSTAGRAM, AUDIENCE_NETWORK, MESSENGER, WHATSAPP, OCULUS, THREADS, STREAMING_SERVICES.
$media_type = 'media_type_example'; // string | Meta only.
$languages = 'languages_example'; // string | Meta only. Comma-separated ISO 639-1 codes of the ad text.
$since = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Meta only. Earliest delivery date (YYYY-MM-DD). LinkedIn's archive does not filter by date, so it is a 400 there: filter on details.adStatistics.firstImpressionAt / latestImpressionAt instead (EU-delivered ads only).
$until = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Meta only. Latest delivery date (YYYY-MM-DD); a 400 on LinkedIn, see since.
$search_type = 'KEYWORD_UNORDERED'; // string | Meta only. Whether q matches words in any order or as an exact phrase (comma-separate phrases to match all of them). It applies only with q: a search by pageIds alone ignores it.
$fields = id,page_name,ad_delivery_start_time,ad_creative_bodies; // string | Meta only. Comma-separated Graph field override. Supports nested {} projections and Graph field modifiers, so a nested edge can be paged explicitly: without a .limit() modifier the expansion runs at the Meta default page size and the tail is dropped silently.
$include_media = false; // bool | Meta only. When `true`, each row also carries `media`: the ad's rendered creative (images, videos, carousel cards) as direct file URLs, so you don't have to open `ad_snapshot_url` yourself.  It also carries `destination_urls`: where the ad sends people (landing page, WhatsApp, app store), unwrapped from Facebook's redirect, in the order the ad shows them. Meta's archive does not return these itself.  - Meta CDN links are signed and expire: download what you need before each item's `expires_at`. - `media` and `destination_urls` are `null` when Meta would not render the snapshot for that ad. `media` is `[]` for a text-only ad, `destination_urls` is `[]` for an ad with no outbound link (lead forms, messages). - Every ad is rendered in a browser, so responses take several seconds longer, and `limit` is capped at 25 (`limit` > 25 is a 400). - With a `fields` override that leaves out `ad_snapshot_url`, rows carry it anyway: the media is rendered from it.
$limit = 25; // int | Rows per page, up to 100 on Meta. LinkedIn and `includeMedia=true` accept at most 25 (400 above that).
$after = 'after_example'; // string | paging.after of the previous page.

try {
    $result = $apiInstance->searchAdLibrary($platform, $account_id, $q, $page_ids, $advertiser, $countries, $ad_type, $status, $platforms, $media_type, $languages, $since, $until, $search_type, $fields, $include_media, $limit, $after);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AdLibraryApi->searchAdLibrary: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **platform** | **string**| Which archive to search. &#x60;meta&#x60; needs no accountId. Required unless accountId is given. | [optional] |
| **account_id** | **string**| Zernio SocialAccount id. Required for LinkedIn (linkedin / linkedinads: its token searches). Optional for Meta, where any facebook / instagram / metaads account only selects the platform. | [optional] |
| **q** | **string**| Keyword search. Meta does not translate it, so write it in the ads&#39; language. Required unless pageIds (Meta) or advertiser (LinkedIn) is given. | [optional] |
| **page_ids** | **string**| Meta only. Comma-separated Facebook Page ids (max 10) whose ads to list. | [optional] |
| **advertiser** | **string**| LinkedIn only. Advertiser (Page) name to search. | [optional] |
| **countries** | **string**| Comma-separated ISO 3166-1 alpha-2 codes the ads reached. Meta defaults to ALL (an explicit ALL is Meta-only); LinkedIn searches every market when omitted. | [optional] |
| **ad_type** | **string**| Meta only. | [optional] [default to &#39;ALL&#39;] |
| **status** | **string**| Meta only. ACTIVE &#x3D; eligible for delivery right now. | [optional] [default to &#39;ACTIVE&#39;] |
| **platforms** | **string**| Meta only. Comma-separated publisher platforms: FACEBOOK, INSTAGRAM, AUDIENCE_NETWORK, MESSENGER, WHATSAPP, OCULUS, THREADS, STREAMING_SERVICES. | [optional] |
| **media_type** | **string**| Meta only. | [optional] |
| **languages** | **string**| Meta only. Comma-separated ISO 639-1 codes of the ad text. | [optional] |
| **since** | **\DateTime**| Meta only. Earliest delivery date (YYYY-MM-DD). LinkedIn&#39;s archive does not filter by date, so it is a 400 there: filter on details.adStatistics.firstImpressionAt / latestImpressionAt instead (EU-delivered ads only). | [optional] |
| **until** | **\DateTime**| Meta only. Latest delivery date (YYYY-MM-DD); a 400 on LinkedIn, see since. | [optional] |
| **search_type** | **string**| Meta only. Whether q matches words in any order or as an exact phrase (comma-separate phrases to match all of them). It applies only with q: a search by pageIds alone ignores it. | [optional] [default to &#39;KEYWORD_UNORDERED&#39;] |
| **fields** | **string**| Meta only. Comma-separated Graph field override. Supports nested {} projections and Graph field modifiers, so a nested edge can be paged explicitly: without a .limit() modifier the expansion runs at the Meta default page size and the tail is dropped silently. | [optional] |
| **include_media** | **bool**| Meta only. When &#x60;true&#x60;, each row also carries &#x60;media&#x60;: the ad&#39;s rendered creative (images, videos, carousel cards) as direct file URLs, so you don&#39;t have to open &#x60;ad_snapshot_url&#x60; yourself.  It also carries &#x60;destination_urls&#x60;: where the ad sends people (landing page, WhatsApp, app store), unwrapped from Facebook&#39;s redirect, in the order the ad shows them. Meta&#39;s archive does not return these itself.  - Meta CDN links are signed and expire: download what you need before each item&#39;s &#x60;expires_at&#x60;. - &#x60;media&#x60; and &#x60;destination_urls&#x60; are &#x60;null&#x60; when Meta would not render the snapshot for that ad. &#x60;media&#x60; is &#x60;[]&#x60; for a text-only ad, &#x60;destination_urls&#x60; is &#x60;[]&#x60; for an ad with no outbound link (lead forms, messages). - Every ad is rendered in a browser, so responses take several seconds longer, and &#x60;limit&#x60; is capped at 25 (&#x60;limit&#x60; &gt; 25 is a 400). - With a &#x60;fields&#x60; override that leaves out &#x60;ad_snapshot_url&#x60;, rows carry it anyway: the media is rendered from it. | [optional] [default to false] |
| **limit** | **int**| Rows per page, up to 100 on Meta. LinkedIn and &#x60;includeMedia&#x3D;true&#x60; accept at most 25 (400 above that). | [optional] [default to 25] |
| **after** | **string**| paging.after of the previous page. | [optional] |

### Return type

[**\Zernio\Model\SearchAdLibrary200Response**](../Model/SearchAdLibrary200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
